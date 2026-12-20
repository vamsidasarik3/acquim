<?php
require_once APPPATH . 'libraries/JWT/src/JWT.php';
require_once APPPATH . 'libraries/JWT/src/Key.php';
require_once APPPATH . 'libraries/JWT/src/ExpiredException.php';
require_once APPPATH . 'libraries/JWT/src/BeforeValidException.php';
require_once APPPATH . 'libraries/JWT/src/SignatureInvalidException.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWT_Handler {
    private $key;

    public function __construct() {
        $this->key = "your_secret_key"; // Change this to a strong secret key
    }

    public function generate_token($user_data) {
        $payload = [
            "iss" => "localhost",
            "aud" => "users",
            "iat" => time(),
            "exp" => time() + 3600, // Token expires in 1 hour
            "user" => $user_data
        ];
        return JWT::encode($payload, $this->key, 'HS256');
    }

    public function validate_token($token) {
        try {
            return JWT::decode($token, new Key($this->key, 'HS256'));
        } catch (Exception $e) {
            return false;
        }
    }
}
