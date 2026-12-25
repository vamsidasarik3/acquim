<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model
{
    public function get_all_categories()
    {
        return $this->db
            ->from('category')
            ->order_by('category_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_all_categories_with_counts()
    {
        $sql = "
            SELECT
                c.*,
                (SELECT COUNT(*) FROM subcategory s WHERE TRIM(s.category_name) = CAST(c.id AS CHAR)) AS subcategory_count,
                (SELECT COUNT(*) FROM oppounity o WHERE o.category = c.id OR TRIM(CAST(o.category AS CHAR)) = CAST(c.id AS CHAR)) AS proposal_count,
                (SELECT COUNT(*) FROM business b WHERE b.category = c.id OR TRIM(CAST(b.category AS CHAR)) = CAST(c.id AS CHAR)) AS business_count
            FROM category c
            ORDER BY c.id ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_category($id)
    {
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }
        $row = $this->db
            ->from('category')
            ->where('id', $id)
            ->get()
            ->row_array();
        return !empty($row) ? $row : null;
    }

    public function category_exists($name, $exclude_id = 0)
    {
        $normalized = strtolower(trim((string)$name));
        if ($normalized === '') {
            return false;
        }
        $this->db->from('category');
        $this->db->where('LOWER(TRIM(category_name)) =', $normalized);
        if ((int)$exclude_id > 0) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results() > 0;
    }

    public function get_subcategories_by_category($category_id)
    {
        $category_id = (int)$category_id;
        if ($category_id <= 0) {
            return array();
        }
        return $this->db
            ->from('subcategory')
            ->where('TRIM(category_name) =', (string)$category_id)
            ->order_by('id', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_subcategory($id)
    {
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }
        $row = $this->db
            ->from('subcategory')
            ->where('id', $id)
            ->get()
            ->row_array();
        return !empty($row) ? $row : null;
    }

    public function subcategory_exists($category_id, $name, $exclude_id = 0)
    {
        $category_id = (int)$category_id;
        $normalized  = strtolower(trim((string)$name));
        if ($category_id <= 0 || $normalized === '') {
            return false;
        }
        $this->db->from('subcategory');
        $this->db->where('TRIM(category_name) =', (string)$category_id);
        $this->db->where('LOWER(TRIM(subcategory_name)) =', $normalized);
        if ((int)$exclude_id > 0) {
            $this->db->where('id !=', (int)$exclude_id);
        }
        return $this->db->count_all_results() > 0;
    }

    public function count_unassigned_subcategories()
    {
        $sql = "
            SELECT COUNT(*) AS cnt
            FROM subcategory s
            WHERE NOT EXISTS (
                SELECT 1 FROM category c WHERE CAST(c.id AS CHAR) = TRIM(s.category_name)
            )
        ";
        $row = $this->db->query($sql)->row_array();
        return !empty($row['cnt']) ? (int)$row['cnt'] : 0;
    }

    public function get_unassigned_subcategories()
    {
        $sql = "
            SELECT s.*
            FROM subcategory s
            WHERE NOT EXISTS (
                SELECT 1 FROM category c WHERE CAST(c.id AS CHAR) = TRIM(s.category_name)
            )
            ORDER BY CAST(s.category_name AS UNSIGNED) ASC, s.id ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_category_dependencies($category_id)
    {
        $category_id = (int)$category_id;
        $cat_str     = (string)$category_id;

        $sub_count = (int)$this->db
            ->from('subcategory')
            ->where('TRIM(category_name) =', $cat_str)
            ->count_all_results();

        $opp_count = (int)$this->db
            ->from('oppounity')
            ->where('TRIM(CAST(category AS CHAR)) =', $cat_str)
            ->count_all_results();

        $bus_count = (int)$this->db
            ->from('business')
            ->where('TRIM(CAST(category AS CHAR)) =', $cat_str)
            ->count_all_results();

        return array(
            'subcategories' => $sub_count,
            'proposals'     => $opp_count,
            'businesses'    => $bus_count,
            'total'         => $sub_count + $opp_count + $bus_count,
        );
    }
}
