<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| AcquiMerge OAuth 2.0 / OpenID Connect Configuration
|--------------------------------------------------------------------------
| All credentials are loaded strictly from server environment variables.
| Never hardcode client secrets in source code.
|
| Google env vars:
|   GOOGLE_CLIENT_ID
|   GOOGLE_CLIENT_SECRET
|   GOOGLE_REDIRECT_URI (e.g. https://acquimer.com/Welcome/google_callback)
|
| LinkedIn env vars:
|   LINKEDIN_CLIENT_ID
|   LINKEDIN_CLIENT_SECRET
|   LINKEDIN_REDIRECT_URI (e.g. https://acquimer.com/Welcome/linkedin_callback)
*/

$ci =& get_instance();
$default_base = rtrim($ci->config->item('base_url'), '/') . '/';

$config['oauth'] = array(
    'google' => array(
        'client_id'     => getenv('GOOGLE_CLIENT_ID') ?: '',
        'client_secret' => getenv('GOOGLE_CLIENT_SECRET') ?: '',
        'redirect_uri'  => getenv('GOOGLE_REDIRECT_URI') ?: ($default_base . 'Welcome/google_callback'),
        'auth_url'      => 'https://accounts.google.com/o/oauth2/v2/auth',
        'token_url'     => 'https://oauth2.googleapis.com/token',
        'jwks_url'      => 'https://www.googleapis.com/oauth2/v3/certs',
        'userinfo_url'  => 'https://openidconnect.googleapis.com/v1/userinfo',
        'issuers'       => array('https://accounts.google.com', 'accounts.google.com'),
        'default_alg'   => 'RS256',
        'scopes'        => array('openid', 'email', 'profile'),
        'use_pkce'      => TRUE,
    ),
    'linkedin' => array(
        'client_id'     => getenv('LINKEDIN_CLIENT_ID') ?: '',
        'client_secret' => getenv('LINKEDIN_CLIENT_SECRET') ?: '',
        'redirect_uri'  => getenv('LINKEDIN_REDIRECT_URI') ?: ($default_base . 'Welcome/linkedin_callback'),
        'auth_url'      => 'https://www.linkedin.com/oauth/v2/authorization',
        'token_url'     => 'https://www.linkedin.com/oauth/v2/accessToken',
        'jwks_url'      => 'https://www.linkedin.com/oauth/openid/jwks',
        'userinfo_url'  => 'https://api.linkedin.com/v2/userinfo',
        'issuers'       => array('https://www.linkedin.com/oauth', 'https://www.linkedin.com'),
        'default_alg'   => 'RS256',
        'scopes'        => array('openid', 'profile', 'email'),
        'use_pkce'      => FALSE,
    ),
);
