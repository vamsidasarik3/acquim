<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_oauth_model extends CI_Model
{
    private $table = 'customer_oauth';

    public function find_by_provider_user($provider, $provider_user_id)
    {
        return $this->db->get_where($this->table, array(
            'provider'         => strtolower(trim((string)$provider)),
            'provider_user_id' => trim((string)$provider_user_id),
        ))->row_array();
    }

    public function find_by_customer($customer_id)
    {
        return $this->db->get_where($this->table, array(
            'customer_id' => (int)$customer_id,
        ))->result_array();
    }

    public function link_provider($customer_id, $provider, $provider_user_id, $provider_email, $email_verified = 0)
    {
        $provider = strtolower(trim((string)$provider));
        $provider_user_id = trim((string)$provider_user_id);

        $existing = $this->find_by_provider_user($provider, $provider_user_id);
        if (!empty($existing)) {
            if ((int)$existing['customer_id'] === (int)$customer_id) {
                $this->db->where('id', (int)$existing['id'])->update($this->table, array(
                    'provider_email' => strtolower(trim((string)$provider_email)),
                    'email_verified' => $email_verified ? 1 : 0,
                ));
                return TRUE;
            }
            return FALSE; // Already linked to another customer account
        }

        return (bool)$this->db->insert($this->table, array(
            'customer_id'      => (int)$customer_id,
            'provider'         => $provider,
            'provider_user_id' => $provider_user_id,
            'provider_email'   => strtolower(trim((string)$provider_email)),
            'email_verified'   => $email_verified ? 1 : 0,
        ));
    }
}
