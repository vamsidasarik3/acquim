<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| AcquiMerge SMTP Email Configuration (Environment-Driven)
|--------------------------------------------------------------------------
| Configure credentials via server/Apache/env variables. Never commit
| plaintext SMTP passwords to source control.
|
| Supported environment variables:
|   SMTP_HOST       (e.g. smtp.gmail.com, mail.acquimer.com)
|   SMTP_PORT       (e.g. 587 or 465)
|   SMTP_CRYPTO     (tls or ssl)
|   SMTP_USER       (e.g. support@acquimer.com)
|   SMTP_PASS       (SMTP password / app password)
|   SMTP_FROM_EMAIL (defaults to support@acquimer.com)
|   SMTP_FROM_NAME  (defaults to AcquiMerge)
*/

$smtp_host = getenv('SMTP_HOST') ?: '';
$smtp_user = getenv('SMTP_USER') ?: '';
$smtp_pass = getenv('SMTP_PASS') ?: '';

$config['protocol']     = ($smtp_host !== '' && $smtp_user !== '') ? 'smtp' : 'mail';
$config['smtp_host']    = $smtp_host;
$config['smtp_port']    = (int)(getenv('SMTP_PORT') ?: 587);
$config['smtp_crypto']  = getenv('SMTP_CRYPTO') ?: 'tls';
$config['smtp_user']    = $smtp_user;
$config['smtp_pass']    = $smtp_pass;
$config['smtp_timeout'] = 10;
$config['mailtype']     = 'html';
$config['charset']      = 'utf-8';
$config['newline']      = "\r\n";
$config['crlf']         = "\r\n";
$config['wordwrap']     = TRUE;

$config['from_email']   = getenv('SMTP_FROM_EMAIL') ?: 'support@acquimer.com';
$config['from_name']    = getenv('SMTP_FROM_NAME') ?: 'AcquiMerge';
