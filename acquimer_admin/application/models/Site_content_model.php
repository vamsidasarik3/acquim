<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Site_content_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $defaults_file = dirname(rtrim(FCPATH, '/\\')) . '/site_content_defaults.php';
        if (is_file($defaults_file)) {
            require_once $defaults_file;
        }
    }

    public function get_home_sections()
    {
        $defaults = function_exists('am_sc_home_defaults') ? am_sc_home_defaults() : array();
        $stored   = $this->get_page_sections('home');
        return function_exists('am_sc_merge_sections')
            ? am_sc_merge_sections($defaults, $stored)
            : $defaults;
    }

    public function get_contact_sections()
    {
        $defaults = function_exists('am_sc_contact_defaults') ? am_sc_contact_defaults() : array();
        $stored   = $this->get_page_sections('contact');
        return function_exists('am_sc_merge_sections')
            ? am_sc_merge_sections($defaults, $stored)
            : $defaults;
    }

    public function get_page_sections($page_key)
    {
        $rows = $this->db
            ->select('section_key, content_json')
            ->from('site_content')
            ->where('page_key', (string)$page_key)
            ->get()
            ->result_array();

        $out = array();
        foreach ($rows as $row) {
            $decoded = json_decode((string)$row['content_json'], true);
            if (is_array($decoded)) {
                $out[$row['section_key']] = $decoded;
            }
        }
        return $out;
    }

    public function save_section($page_key, $section_key, $payload, $admin_id = null)
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            return false;
        }
        $sql = "
            INSERT INTO `site_content` (`page_key`, `section_key`, `content_json`, `updated_by`)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
              `content_json` = VALUES(`content_json`),
              `updated_by`   = VALUES(`updated_by`),
              `updated_at`   = CURRENT_TIMESTAMP
        ";
        return (bool)$this->db->query($sql, array(
            (string)$page_key,
            (string)$section_key,
            $json,
            $admin_id !== null ? (int)$admin_id : null
        ));
    }

    public function upload_cms_image($field_name, $prefix = 'home_cms')
    {
        if (empty($_FILES[$field_name]) || empty($_FILES[$field_name]['name'])) {
            return array('ok' => true, 'filename' => '');
        }

        $file = $_FILES[$field_name];
        if (!empty($file['error']) && (int)$file['error'] !== UPLOAD_ERR_OK) {
            if ((int)$file['error'] === UPLOAD_ERR_NO_FILE) {
                return array('ok' => true, 'filename' => '');
            }
            return array('ok' => false, 'error' => 'Image upload failed. Please try again.');
        }

        if ((int)$file['size'] <= 0) {
            return array('ok' => false, 'error' => 'Uploaded image file is empty.');
        }

        if ((int)$file['size'] > 3 * 1024 * 1024) {
            return array('ok' => false, 'error' => 'Image must be 3 MB or smaller.');
        }

        $allowed_exts = array('jpg', 'jpeg', 'png', 'webp', 'gif');
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_exts, true)) {
            return array('ok' => false, 'error' => 'Invalid image format. Allowed: JPG, JPEG, PNG, WEBP, GIF.');
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            return array('ok' => false, 'error' => 'The uploaded file is not a valid image.');
        }

        $allowed_mimes = array('image/jpeg', 'image/png', 'image/webp', 'image/gif');
        if (empty($info['mime']) || !in_array(strtolower($info['mime']), $allowed_mimes, true)) {
            return array('ok' => false, 'error' => 'Unsupported image MIME type.');
        }

        $upload_dir = rtrim(FCPATH, '/\\') . '/upload/channels/';
        if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            return array('ok' => false, 'error' => 'Upload directory could not be created.');
        }

        $safe_prefix = preg_replace('/[^a-z0-9_]/i', '_', $prefix);
        $filename = $safe_prefix . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        $dest = $upload_dir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return array('ok' => false, 'error' => 'Failed to save uploaded image.');
        }

        return array('ok' => true, 'filename' => $filename);
    }

    public function remove_cms_image($filename)
    {
        $f = basename(trim((string)$filename));
        if ($f === '') {
            return;
        }
        $path = rtrim(FCPATH, '/\\') . '/upload/channels/' . $f;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
