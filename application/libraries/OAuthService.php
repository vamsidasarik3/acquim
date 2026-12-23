<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/vendor/autoload.php';

use GuzzleHttp\Client;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;

class OAuthService
{
    private $ci;
    private $providers;
    private $http;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->config->load('oauth', TRUE);
        $cfg = $this->ci->config->item('oauth', 'oauth');
        $this->providers = is_array($cfg) ? $cfg : array();
        $this->http = new Client(array(
            'timeout'         => 12,
            'connect_timeout' => 8,
            'verify'          => TRUE,
        ));
    }

    public function is_configured($provider)
    {
        $p = $this->get_provider_config($provider);
        return (!empty($p) && $p['client_id'] !== '' && $p['client_secret'] !== '' && $p['redirect_uri'] !== '');
    }

    private function get_provider_config($provider)
    {
        $key = strtolower(trim((string)$provider));
        return isset($this->providers[$key]) ? $this->providers[$key] : NULL;
    }

    private function session_key($provider)
    {
        return 'oauth_txn_' . strtolower($provider);
    }

    private function base64url_encode($bytes)
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }

    public function create_authorization_url($provider, $intent = 'login')
    {
        $provider = strtolower(trim((string)$provider));
        $intent = ($intent === 'signup') ? 'signup' : 'login';
        $cfg = $this->get_provider_config($provider);
        if (!$this->is_configured($provider)) {
            throw new RuntimeException(ucfirst($provider) . ' login is not configured on this server.');
        }

        $state = bin2hex(random_bytes(32));
        $nonce = bin2hex(random_bytes(32));

        $txn = array(
            'state'      => $state,
            'nonce'      => $nonce,
            'intent'     => $intent,
            'created_at' => time(),
        );

        $params = array(
            'response_type' => 'code',
            'client_id'     => $cfg['client_id'],
            'redirect_uri'  => $cfg['redirect_uri'],
            'scope'         => implode(' ', $cfg['scopes']),
            'state'         => $state,
            'nonce'         => $nonce,
        );

        if (!empty($cfg['use_pkce'])) {
            $verifier = $this->base64url_encode(random_bytes(32));
            $challenge = $this->base64url_encode(hash('sha256', $verifier, TRUE));
            $txn['code_verifier'] = $verifier;
            $params['code_challenge'] = $challenge;
            $params['code_challenge_method'] = 'S256';
        }

        if ($provider === 'google') {
            $params['prompt'] = 'select_account';
        }

        $this->ci->session->set_userdata($this->session_key($provider), $txn);
        return $cfg['auth_url'] . '?' . http_build_query($params);
    }

    public function handle_callback($provider, $get_params)
    {
        $provider = strtolower(trim((string)$provider));
        $cfg = $this->get_provider_config($provider);
        if (!$this->is_configured($provider)) {
            throw new RuntimeException(ucfirst($provider) . ' login is not configured on this server.');
        }

        // One-time state consumption (prevents replay attacks)
        $txn_key = $this->session_key($provider);
        $txn = $this->ci->session->userdata($txn_key);
        $this->ci->session->unset_userdata($txn_key);

        if (!empty($get_params['error'])) {
            if ($get_params['error'] === 'access_denied' || $get_params['error'] === 'user_cancelled_login' || $get_params['error'] === 'user_cancelled_authorize') {
                throw new RuntimeException(ucfirst($provider) . ' authentication was cancelled.');
            }
            throw new RuntimeException(ucfirst($provider) . ' authentication failed. Please try again.');
        }

        $code  = isset($get_params['code']) ? (string)$get_params['code'] : '';
        $state = isset($get_params['state']) ? (string)$get_params['state'] : '';

        if ($code === '' || $state === '' || empty($txn['state']) || empty($txn['nonce'])) {
            $reasons = array();
            if ($code === '') $reasons[] = 'missing_code';
            if ($state === '') $reasons[] = 'missing_state';
            if (empty($txn['state'])) $reasons[] = 'missing_session_state';
            if (empty($txn['nonce'])) $reasons[] = 'missing_session_nonce';
            $req_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'unknown';
            log_message('error', 'OAuth callback invalid for ' . $provider . ' on host=' . $req_host . ': ' . implode(',', $reasons));
            throw new RuntimeException('Invalid OAuth callback response. Please try again.');
        }

        if ((time() - (int)$txn['created_at']) > 600) {
            throw new RuntimeException('OAuth session expired. Please try again.');
        }

        if (!hash_equals((string)$txn['state'], $state)) {
            throw new RuntimeException('Invalid OAuth state. Request rejected for security.');
        }

        // Exchange authorization code server-side over HTTPS
        $form_params = array(
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => $cfg['redirect_uri'],
            'client_id'     => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
        );
        if (!empty($txn['code_verifier'])) {
            $form_params['code_verifier'] = $txn['code_verifier'];
        }

        try {
            $token_resp = $this->http->post($cfg['token_url'], array(
                'form_params' => $form_params,
                'headers'     => array('Accept' => 'application/json'),
            ));
            $token_data = json_decode((string)$token_resp->getBody(), TRUE);
        } catch (\Throwable $e) {
            log_message('error', 'OAuth token exchange failed for provider: ' . $provider);
            throw new RuntimeException(ucfirst($provider) . ' is temporarily unavailable. Please try again.');
        }

        if (empty($token_data['id_token'])) {
            log_message('error', 'OAuth missing id_token for provider: ' . $provider);
            throw new RuntimeException('Invalid provider response (missing ID token).');
        }

        // Fetch trusted provider JWKS and validate ID token signature & claims
        $claims = $this->verify_id_token($provider, $cfg, (string)$token_data['id_token'], (string)$txn['nonce']);

        $sub = isset($claims['sub']) ? trim((string)$claims['sub']) : '';
        $email = isset($claims['email']) ? strtolower(trim((string)$claims['email'])) : '';

        // Fetch userinfo fallback only if name or email missing
        if (($email === '' || empty($claims['name'])) && !empty($token_data['access_token']) && !empty($cfg['userinfo_url'])) {
            try {
                $ui_resp = $this->http->get($cfg['userinfo_url'], array(
                    'headers' => array(
                        'Authorization' => 'Bearer ' . $token_data['access_token'],
                        'Accept'        => 'application/json',
                    ),
                ));
                $ui = json_decode((string)$ui_resp->getBody(), TRUE);
                if (is_array($ui)) {
                    if ($email === '' && !empty($ui['email'])) $email = strtolower(trim((string)$ui['email']));
                    if (empty($claims['name']) && !empty($ui['name'])) $claims['name'] = trim((string)$ui['name']);
                    if (empty($claims['given_name']) && !empty($ui['given_name'])) $claims['given_name'] = trim((string)$ui['given_name']);
                    if (empty($claims['family_name']) && !empty($ui['family_name'])) $claims['family_name'] = trim((string)$ui['family_name']);
                    if (empty($claims['picture']) && !empty($ui['picture'])) $claims['picture'] = trim((string)$ui['picture']);
                }
            } catch (\Throwable $e) {
                log_message('error', 'OAuth userinfo lookup failed for provider: ' . $provider);
            }
        }

        if ($sub === '') {
            throw new RuntimeException('Unable to retrieve account identifier from ' . ucfirst($provider) . '.');
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('A valid email address was not provided by ' . ucfirst($provider) . '.');
        }

        // Strict email verification handling:
        // LinkedIn OIDC email verification is NOT assumed true unless explicitly claimed true.
        $email_verified = (isset($claims['email_verified']) && ($claims['email_verified'] === TRUE || $claims['email_verified'] === 'true'));

        $full_name = '';
        if (!empty($claims['name'])) {
            $full_name = trim((string)$claims['name']);
        } else {
            $full_name = trim((isset($claims['given_name']) ? $claims['given_name'] : '') . ' ' . (isset($claims['family_name']) ? $claims['family_name'] : ''));
        }

        $intent = (!empty($txn['intent']) && $txn['intent'] === 'signup') ? 'signup' : 'login';

        return array(
            'provider'         => $provider,
            'intent'           => $intent,
            'provider_user_id' => $sub,
            'email'            => $email,
            'email_verified'   => $email_verified,
            'full_name'        => $full_name,
            'given_name'       => isset($claims['given_name']) ? trim((string)$claims['given_name']) : '',
            'family_name'      => isset($claims['family_name']) ? trim((string)$claims['family_name']) : '',
            'picture'          => isset($claims['picture']) ? trim((string)$claims['picture']) : '',
        );
    }

    public function verify_id_token($provider, $cfg, $id_token, $expected_nonce)
    {
        try {
            $jwks_resp = $this->http->get($cfg['jwks_url']);
            $jwks = json_decode((string)$jwks_resp->getBody(), TRUE);
            if (!is_array($jwks) || empty($jwks['keys'])) {
                throw new RuntimeException('Empty JWKS response');
            }

            $default_alg = !empty($cfg['default_alg']) ? (string)$cfg['default_alg'] : 'RS256';
            $keys = JWK::parseKeySet($jwks, $default_alg);
            JWT::$leeway = 60;
            $decoded = (array)JWT::decode($id_token, $keys);
        } catch (\Throwable $e) {
            log_message('error', 'OAuth ID token signature validation failed for provider ' . $provider . ': ' . $e->getMessage());
            throw new RuntimeException('Invalid identity token from ' . ucfirst($provider) . '.');
        }

        // Issuer check
        $iss = isset($decoded['iss']) ? (string)$decoded['iss'] : '';
        if (!in_array($iss, $cfg['issuers'], TRUE)) {
            throw new RuntimeException('Invalid token issuer from ' . ucfirst($provider) . '.');
        }

        // Audience check
        $aud = isset($decoded['aud']) ? $decoded['aud'] : '';
        $aud_ok = is_array($aud) ? in_array($cfg['client_id'], $aud, TRUE) : ((string)$aud === (string)$cfg['client_id']);
        if (!$aud_ok) {
            throw new RuntimeException('Invalid token audience from ' . ucfirst($provider) . '.');
        }

        // Expiry check (explicit defense-in-depth)
        if (empty($decoded['exp']) || (int)$decoded['exp'] < (time() - 60)) {
            throw new RuntimeException('Identity token from ' . ucfirst($provider) . ' has expired.');
        }

        // Nonce check
        $token_nonce = isset($decoded['nonce']) ? (string)$decoded['nonce'] : '';
        if ($provider === 'google' || $token_nonce !== '') {
            if ($token_nonce === '' || !hash_equals($expected_nonce, $token_nonce)) {
                throw new RuntimeException('Invalid OAuth nonce. Please try again.');
            }
        }

        return $decoded;
    }
}
