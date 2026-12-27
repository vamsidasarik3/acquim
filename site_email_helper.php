<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Centralized SMTP Email Settings, Encryption, Sending & Testing Helper.
 * Shared across main site (`application/`) and admin (`acquimer_admin/`).
 */
if (!function_exists('acquimer_email_defaults')) {
    function acquimer_email_defaults()
    {
        return array(
            'enabled'       => 1,
            'smtp_host'     => 'mail.acquimer.com',
            'smtp_port'     => 465,
            'smtp_crypto'   => 'ssl',
            'smtp_user'     => 'vamsi@acquimer.com',
            'smtp_pass_enc' => '',
            'from_name'           => 'AcquiMerge',
            'from_email'          => 'vamsi@acquimer.com',
            'admin_notify_emails' => '',
        );
    }
}

if (!function_exists('acquimer_email_crypto_key')) {
    function acquimer_email_crypto_key()
    {
        $raw = '';
        if (function_exists('config_item')) {
            $raw = (string)config_item('encryption_key');
        }
        if ($raw === '') {
            $raw = (string)(getenv('APP_KEY') ?: 'acquimerge_smtp_fallback_key_2026_' . __DIR__);
        }
        return hash('sha256', $raw . '|acquimer_smtp_v1', true);
    }
}

if (!function_exists('acquimer_encrypt_smtp_password')) {
    function acquimer_encrypt_smtp_password($plain)
    {
        $plain = (string)$plain;
        if ($plain === '') {
            return '';
        }
        $key = acquimer_email_crypto_key();
        $iv  = random_bytes(16);
        $cipher = openssl_encrypt($plain, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        if ($cipher === false) {
            return '';
        }
        $hmac = hash_hmac('sha256', $iv . $cipher, $key, true);
        return base64_encode($iv . $hmac . $cipher);
    }
}

if (!function_exists('acquimer_decrypt_smtp_password')) {
    function acquimer_decrypt_smtp_password($encoded)
    {
        $encoded = trim((string)$encoded);
        if ($encoded === '') {
            return '';
        }
        $raw = base64_decode($encoded, true);
        if ($raw === false || strlen($raw) <= 48) {
            return '';
        }
        $key    = acquimer_email_crypto_key();
        $iv     = substr($raw, 0, 16);
        $hmac   = substr($raw, 16, 32);
        $cipher = substr($raw, 48);
        $calc   = hash_hmac('sha256', $iv . $cipher, $key, true);
        if (!hash_equals($hmac, $calc)) {
            return '';
        }
        $plain = openssl_decrypt($cipher, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return $plain !== false ? $plain : '';
    }
}

if (!function_exists('acquimer_get_email_settings')) {
    function acquimer_get_email_settings($db, $include_decrypted_password = false)
    {
        $settings = acquimer_email_defaults();
        if (is_object($db) && $db->table_exists('site_content')) {
            $row = $db
                ->select('content_json')
                ->from('site_content')
                ->where('page_key', 'settings')
                ->where('section_key', 'email')
                ->get()
                ->row_array();
            if (!empty($row['content_json'])) {
                $dec = json_decode((string)$row['content_json'], true);
                if (is_array($dec)) {
                    $settings = array_merge($settings, $dec);
                }
            }
        }
        $settings['has_password'] = !empty($settings['smtp_pass_enc']);
        if ($include_decrypted_password) {
            $settings['smtp_pass'] = acquimer_decrypt_smtp_password($settings['smtp_pass_enc'] ?? '');
        }
        return $settings;
    }
}

if (!function_exists('acquimer_send_email')) {
    function acquimer_send_email($ci, $to, $subject, $html_message)
    {
        if (!is_object($ci)) {
            return array('ok' => false, 'error' => 'Invalid application context.');
        }

        $s = acquimer_get_email_settings($ci->db ?? null, true);

        $email_cfg = array(
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n",
            'wordwrap'     => TRUE,
            'smtp_timeout' => 12,
        );

        if (!empty($s['enabled']) && !empty($s['smtp_host']) && !empty($s['smtp_user'])) {
            $email_cfg['protocol']  = 'smtp';
            $email_cfg['smtp_host'] = trim((string)$s['smtp_host']);
            $email_cfg['smtp_port'] = (int)($s['smtp_port'] ?: 465);
            $email_cfg['smtp_user'] = trim((string)$s['smtp_user']);
            $email_cfg['smtp_pass'] = (string)($s['smtp_pass'] ?? '');
            $crypto = strtolower(trim((string)($s['smtp_crypto'] ?? 'ssl')));
            $email_cfg['smtp_crypto'] = in_array($crypto, array('ssl', 'tls'), true) ? $crypto : '';
        } else {
            // Fallback to environment-driven config/email.php when centralized SMTP is disabled
            $ci->config->load('email', TRUE);
            $file_cfg = $ci->config->item('email');
            if (is_array($file_cfg)) {
                $email_cfg = array_merge($email_cfg, $file_cfg);
            } else {
                $email_cfg['protocol'] = 'mail';
            }
        }

        $from_email = !empty($s['from_email']) ? trim((string)$s['from_email']) : (!empty($email_cfg['from_email']) ? $email_cfg['from_email'] : 'vamsi@acquimer.com');
        $from_name  = !empty($s['from_name']) ? trim((string)$s['from_name']) : (!empty($email_cfg['from_name']) ? $email_cfg['from_name'] : 'AcquiMerge');

        $ci->load->library('email');
        $ci->email->clear(TRUE);
        $ci->email->initialize($email_cfg);
        $ci->email->from($from_email, $from_name);
        $ci->email->to($to);
        $ci->email->subject($subject);
        $ci->email->message($html_message);

        $sent = @$ci->email->send();
        if (!$sent) {
            log_message('error', 'AcquiMerge email send failed. Subject="' . $subject . '" Host="' . ($email_cfg['smtp_host'] ?? 'mail') . '" Port="' . ($email_cfg['smtp_port'] ?? '') . '"');
            return array('ok' => false, 'error' => 'Failed to send email via configured mail server. Check SMTP host, port, encryption, username, and password.');
        }

        return array('ok' => true, 'error' => '');
    }
}

if (!function_exists('acquimer_test_smtp_connection')) {
    function acquimer_test_smtp_connection($settings)
    {
        $host   = trim((string)($settings['smtp_host'] ?? ''));
        $port   = (int)($settings['smtp_port'] ?? 465);
        $crypto = strtolower(trim((string)($settings['smtp_crypto'] ?? 'ssl')));
        $user   = trim((string)($settings['smtp_user'] ?? ''));
        $pass   = (string)($settings['smtp_pass'] ?? '');

        if ($host === '' || $port <= 0) {
            return array('ok' => false, 'msg' => 'SMTP Host and Port are required.');
        }

        $target = ($crypto === 'ssl' ? 'ssl://' : '') . $host;
        $errno  = 0;
        $errstr = '';
        $ctx = stream_context_create(array(
            'ssl' => array(
                'verify_peer'      => true,
                'verify_peer_name' => true,
            )
        ));

        $fp = @stream_socket_client($target . ':' . $port, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) {
            log_message('error', "SMTP connection test failed ({$host}:{$port}): {$errno} {$errstr}");
            return array('ok' => false, 'msg' => "Could not connect to {$host}:{$port} ({$errstr}).");
        }

        stream_set_timeout($fp, 8);
        $read = function () use ($fp) {
            $out = '';
            while ($line = @fgets($fp, 515)) {
                $out .= $line;
                if (isset($line[3]) && $line[3] === ' ') break;
            }
            return $out;
        };

        $banner = $read();
        if (strpos($banner, '220') !== 0) {
            fclose($fp);
            return array('ok' => false, 'msg' => 'SMTP server did not send a valid 220 greeting.');
        }

        fwrite($fp, "EHLO acquimer.com\r\n");
        $ehlo = $read();
        if (strpos($ehlo, '250') !== 0) {
            fclose($fp);
            return array('ok' => false, 'msg' => 'SMTP EHLO handshake failed.');
        }

        if ($crypto === 'tls') {
            fwrite($fp, "STARTTLS\r\n");
            $tls = $read();
            if (strpos($tls, '220') !== 0 || !@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($fp);
                return array('ok' => false, 'msg' => 'STARTTLS negotiation failed.');
            }
            fwrite($fp, "EHLO acquimer.com\r\n");
            $read();
        }

        if ($user !== '' && $pass !== '') {
            fwrite($fp, "AUTH LOGIN\r\n");
            $auth1 = $read();
            if (strpos($auth1, '334') !== 0) {
                fclose($fp);
                return array('ok' => false, 'msg' => 'SMTP server rejected AUTH LOGIN.');
            }
            fwrite($fp, base64_encode($user) . "\r\n");
            $auth2 = $read();
            if (strpos($auth2, '334') !== 0) {
                fclose($fp);
                return array('ok' => false, 'msg' => 'SMTP username was rejected.');
            }
            fwrite($fp, base64_encode($pass) . "\r\n");
            $auth3 = $read();
            if (strpos($auth3, '235') !== 0) {
                fclose($fp);
                return array('ok' => false, 'msg' => 'SMTP authentication failed. Please verify username and password.');
            }
        }

        fwrite($fp, "QUIT\r\n");
        fclose($fp);

        $auth_note = ($user !== '' && $pass !== '') ? ' and authenticated' : ' (no password provided to test auth)';
        return array('ok' => true, 'msg' => "Connected{$auth_note} to {$host}:{$port} (" . strtoupper($crypto ?: 'none') . ').');
    }
}

if (!function_exists('acquimer_get_admin_notification_recipients')) {
    /**
     * Resolves Admin notification recipient email(s) from centralized settings
     * (never hardcoded in controllers):
     *   1. settings/email -> admin_notify_emails (comma-separated list)
     *   2. contact/form   -> enquiry_email
     *   3. settings/email -> from_email / smtp_user
     */
    function acquimer_get_admin_notification_recipients($db)
    {
        $s = acquimer_get_email_settings($db, false);
        $raw = trim((string)($s['admin_notify_emails'] ?? ''));
        $emails = array();

        if ($raw !== '') {
            foreach (explode(',', $raw) as $part) {
                $e = strtolower(trim($part));
                if ($e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL)) {
                    $emails[$e] = $e;
                }
            }
        }

        if (empty($emails) && is_object($db) && $db->table_exists('site_content')) {
            $crow = $db
                ->select('content_json')
                ->from('site_content')
                ->where('page_key', 'contact')
                ->where('section_key', 'form')
                ->get()
                ->row_array();
            if (!empty($crow['content_json'])) {
                $cdec = json_decode((string)$crow['content_json'], true);
                if (!empty($cdec['enquiry_email'])) {
                    foreach (explode(',', (string)$cdec['enquiry_email']) as $part) {
                        $e = strtolower(trim($part));
                        if ($e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL)) {
                            $emails[$e] = $e;
                        }
                    }
                }
            }
        }

        if (empty($emails)) {
            $fallback = strtolower(trim((string)($s['from_email'] ?: ($s['smtp_user'] ?? ''))));
            if ($fallback !== '' && filter_var($fallback, FILTER_VALIDATE_EMAIL)) {
                $emails[$fallback] = $fallback;
            }
        }

        return array_values($emails);
    }
}

if (!function_exists('acquimer_build_admin_approval_email')) {
    function acquimer_build_admin_approval_email(array $user, $review_url)
    {
        $h = function ($v) {
            return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
        };
        $full_name = trim((string)($user['full_name'] ?? 'N/A'));
        $email     = trim((string)($user['email'] ?? 'N/A'));
        $mobile    = trim((string)($user['mobile_no'] ?? 'N/A'));
        $type      = ucfirst(strtolower(trim((string)($user['type'] ?? 'Unknown'))));
        $reg_at    = trim((string)($user['created_at'] ?? date('Y-m-d H:i:s')));
        $safe_url  = $h($review_url);

        return '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#F4F6F9;font-family:Inter,Arial,sans-serif;">'
            . '<div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">'
            . '<div style="background:#0A2035;padding:22px 28px;color:#FFFFFF;border-bottom:3px solid #D9A441;">'
            . '<h2 style="margin:0;font-size:20px;color:#D9A441;">AcquiMerge&reg; Admin Alert</h2>'
            . '<p style="margin:4px 0 0;font-size:13px;color:rgba(255,255,255,0.82);">New User Registration &mdash; Admin Approval Required</p>'
            . '</div>'
            . '<div style="padding:26px 28px;">'
            . '<p style="margin:0 0 16px;color:#1E293B;font-size:15px;line-height:1.55;">A new user has completed registration and verified their email OTP. Their account is currently <strong>Pending Approval</strong> and cannot log in until reviewed by an administrator.</p>'
            . '<table style="width:100%;border-collapse:collapse;margin:18px 0;font-size:14px;">'
            . '<tr><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#64748B;width:165px;">Full Name</td><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0A2035;font-weight:600;">' . $h($full_name) . '</td></tr>'
            . '<tr><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#64748B;">Email Address</td><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0A2035;">' . $h($email !== '' ? $email : 'N/A') . '</td></tr>'
            . '<tr><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#64748B;">Mobile Number</td><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0A2035;">' . $h($mobile !== '' ? $mobile : 'N/A') . '</td></tr>'
            . '<tr><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#64748B;">User Type / Role</td><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0A2035;font-weight:600;">' . $h($type) . '</td></tr>'
            . '<tr><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#64748B;">Registration Date</td><td style="padding:9px 12px;border-bottom:1px solid #E2E8F0;color:#0A2035;">' . $h($reg_at) . '</td></tr>'
            . '<tr><td style="padding:9px 12px;color:#64748B;">Approval Status</td><td style="padding:9px 12px;"><span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#FEF3C7;color:#92400E;font-size:12px;font-weight:600;">Pending Approval</span></td></tr>'
            . '</table>'
            . '<div style="text-align:center;margin:26px 0 8px;">'
            . '<a href="' . $safe_url . '" style="display:inline-block;background:#D9A441;color:#0A2035;text-decoration:none;font-weight:700;font-size:14px;padding:12px 24px;border-radius:8px;">Review User &amp; Approve</a>'
            . '</div>'
            . '<p style="margin:14px 0 0;color:#64748B;font-size:12px;text-align:center;">If the button does not open, visit: ' . $safe_url . '</p>'
            . '</div>'
            . '<div style="background:#F8FAFC;padding:14px 28px;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;">&copy; ' . date('Y') . ' AcquiMerge&reg;. Automated Admin Notification.</div>'
            . '</div></body></html>';
    }
}

if (!function_exists('acquimer_send_admin_approval_notification')) {
    /**
     * Sends Admin approval email after a new user finishes registration + OTP verification.
     * Deduplicated per user ID in-process; failures are logged and never throw.
     */
    function acquimer_send_admin_approval_notification($ci, array $user, $review_url)
    {
        static $sent_ids = array();
        $uid = (int)($user['id'] ?? 0);
        if ($uid > 0 && isset($sent_ids[$uid])) {
            return array('ok' => true, 'skipped' => true, 'sent' => 0, 'failed' => 0);
        }

        $recipients = acquimer_get_admin_notification_recipients($ci->db ?? null);
        if (empty($recipients)) {
            log_message('error', 'Admin approval notification skipped: no valid recipient email configured (user_id=' . $uid . ').');
            return array('ok' => false, 'skipped' => false, 'sent' => 0, 'failed' => 1);
        }

        $subject = 'New User Registration - Admin Approval Required';
        $html = acquimer_build_admin_approval_email($user, $review_url);

        $sent = 0;
        $failed = 0;
        foreach ($recipients as $to) {
            try {
                $res = acquimer_send_email($ci, $to, $subject, $html);
                if (!empty($res['ok'])) {
                    $sent++;
                } else {
                    $failed++;
                    log_message('error', 'Admin approval notification failed for recipient "' . $to . '" (user_id=' . $uid . '): ' . ($res['error'] ?? 'unknown'));
                }
            } catch (\Throwable $e) {
                $failed++;
                log_message('error', 'Admin approval notification exception for "' . $to . '" (user_id=' . $uid . '): ' . $e->getMessage());
            }
        }

        if ($uid > 0 && $sent > 0) {
            $sent_ids[$uid] = true;
        }
        return array('ok' => ($sent > 0), 'skipped' => false, 'sent' => $sent, 'failed' => $failed);
    }
}
