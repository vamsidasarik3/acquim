<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reusable Proposal Tags Model (Admin)
 */
class Tag_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function generate_slug($name)
    {
        $slug = strtolower(trim((string)$name));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim((string)$slug, '-');
        return $slug !== '' ? substr($slug, 0, 120) : 'tag-' . time();
    }

    public function get_all_tags($search = '', $status = null)
    {
        $this->db->select('t.id, t.name, t.slug, t.description, t.status, t.created_at, t.updated_at, COUNT(DISTINCT pt.proposal_id) AS proposal_count');
        $this->db->from('tags t');
        $this->db->join('proposal_tags pt', 'pt.tag_id = t.id', 'left');

        $search = trim((string)$search);
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('t.name', $search);
            $this->db->or_like('t.slug', $search);
            $this->db->or_like('t.description', $search);
            $this->db->group_end();
        }

        if ($status === '0' || $status === '1' || $status === 0 || $status === 1) {
            $this->db->where('t.status', (int)$status);
        }

        $this->db->group_by('t.id');
        $this->db->order_by('t.name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_active_tags($search = '')
    {
        return $this->get_all_tags($search, 1);
    }

    public function get_tag_by_id($id)
    {
        $tid = (int)$id;
        if ($tid <= 0) {
            return array();
        }
        $this->db->select('t.id, t.name, t.slug, t.description, t.status, t.created_at, t.updated_at, COUNT(DISTINCT pt.proposal_id) AS proposal_count');
        $this->db->from('tags t');
        $this->db->join('proposal_tags pt', 'pt.tag_id = t.id', 'left');
        $this->db->where('t.id', $tid);
        $this->db->group_by('t.id');
        $row = $this->db->get()->row_array();
        return !empty($row) ? $row : array();
    }

    public function get_proposal_count($tag_id)
    {
        $tid = (int)$tag_id;
        if ($tid <= 0) {
            return 0;
        }
        return (int)$this->db->where('tag_id', $tid)->count_all_results('proposal_tags');
    }

    public function get_proposal_tags($proposal_id)
    {
        $pid = (int)$proposal_id;
        if ($pid <= 0) {
            return array();
        }
        return $this->db
            ->select('t.id, t.name, t.slug, t.status')
            ->from('proposal_tags pt')
            ->join('tags t', 't.id = pt.tag_id', 'inner')
            ->where('pt.proposal_id', $pid)
            ->order_by('t.name', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_proposal_tag_ids($proposal_id)
    {
        $rows = $this->get_proposal_tags($proposal_id);
        $ids = array();
        foreach ($rows as $r) {
            $ids[] = (int)$r['id'];
        }
        return $ids;
    }

    public function get_selectable_tags_for_proposal($proposal_id = 0)
    {
        $active = $this->get_active_tags();
        $map = array();
        foreach ($active as $t) {
            $map[(int)$t['id']] = $t;
        }
        if ((int)$proposal_id > 0) {
            $assigned = $this->get_proposal_tags((int)$proposal_id);
            foreach ($assigned as $a) {
                $tid = (int)$a['id'];
                if (!isset($map[$tid])) {
                    $a['description'] = '';
                    $a['proposal_count'] = 0;
                    $map[$tid] = $a;
                }
            }
        }
        $list = array_values($map);
        usort($list, function ($a, $b) {
            return strcasecmp($a['name'], $b['name']);
        });
        return $list;
    }

    public function save_tag($name, $slug = '', $description = '', $status = 1, $id = 0)
    {
        $name = trim((string)$name);
        $description = trim((string)$description);
        $status = ((int)$status === 0) ? 0 : 1;
        $id = (int)$id;

        if ($name === '') {
            return array('ok' => false, 'msg' => 'Tag name is required.');
        }
        if (mb_strlen($name) > 100) {
            return array('ok' => false, 'msg' => 'Tag name must be 100 characters or fewer.');
        }

        $final_slug = trim((string)$slug) !== '' ? $this->generate_slug($slug) : $this->generate_slug($name);

        // Check duplicate name or slug
        $this->db->select('id, name, slug');
        $this->db->from('tags');
        $this->db->group_start();
        $this->db->where('LOWER(name) =', strtolower($name));
        $this->db->or_where('LOWER(slug) =', strtolower($final_slug));
        $this->db->group_end();
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        $dup = $this->db->get()->row_array();
        if (!empty($dup)) {
            if (strtolower($dup['name']) === strtolower($name)) {
                return array('ok' => false, 'msg' => 'A tag with this name already exists.');
            }
            return array('ok' => false, 'msg' => 'A tag with this slug already exists.');
        }

        $now = date('Y-m-d H:i:s');
        $payload = array(
            'name'        => $name,
            'slug'        => $final_slug,
            'description' => $description !== '' ? $description : null,
            'status'      => $status,
            'updated_at'  => $now,
        );

        if ($id > 0) {
            $this->db->where('id', $id)->update('tags', $payload);
            return array('ok' => true, 'id' => $id, 'msg' => 'Tag updated successfully.');
        }

        $payload['created_at'] = $now;
        $this->db->insert('tags', $payload);
        $new_id = (int)$this->db->insert_id();
        if ($new_id <= 0) {
            return array('ok' => false, 'msg' => 'Failed to create tag.');
        }
        return array('ok' => true, 'id' => $new_id, 'msg' => 'Tag created successfully.');
    }

    public function set_tag_status($id, $status)
    {
        $tid = (int)$id;
        if ($tid <= 0) {
            return array('ok' => false, 'msg' => 'Invalid tag ID.');
        }
        $exists = $this->get_tag_by_id($tid);
        if (empty($exists)) {
            return array('ok' => false, 'msg' => 'Tag not found.');
        }
        $new_status = ((int)$status === 1) ? 1 : 0;
        $this->db->where('id', $tid)->update('tags', array(
            'status'     => $new_status,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return array(
            'ok'     => true,
            'status' => $new_status,
            'msg'    => $new_status === 1 ? 'Tag activated successfully.' : 'Tag deactivated successfully.',
        );
    }

    public function delete_tag($id)
    {
        $tid = (int)$id;
        if ($tid <= 0) {
            return array('ok' => false, 'msg' => 'Invalid tag ID.');
        }
        $exists = $this->get_tag_by_id($tid);
        if (empty($exists)) {
            return array('ok' => false, 'msg' => 'Tag not found.');
        }
        $count = $this->get_proposal_count($tid);
        if ($count > 0) {
            return array(
                'ok'  => false,
                'msg' => "Cannot delete tag \"{$exists['name']}\": it is currently assigned to {$count} proposal(s). Deactivate it or remove it from those proposals first.",
            );
        }
        $this->db->where('id', $tid)->delete('tags');
        return array('ok' => true, 'msg' => 'Tag deleted successfully.');
    }

    public function validate_proposal_tag_ids($raw_tag_ids, $proposal_id = 0)
    {
        $clean = array();
        if (is_string($raw_tag_ids)) {
            $raw_tag_ids = trim($raw_tag_ids) !== '' ? explode(',', $raw_tag_ids) : array();
        }
        if (is_array($raw_tag_ids)) {
            foreach ($raw_tag_ids as $val) {
                $v = trim((string)$val);
                if ($v === '') continue;
                if (!ctype_digit($v) || (int)$v <= 0) {
                    return array('ok' => false, 'tag_ids' => array(), 'error' => 'Invalid tag selection detected.');
                }
                $tid = (int)$v;
                $clean[$tid] = $tid;
            }
        }
        $clean = array_values($clean);
        if (empty($clean)) {
            return array('ok' => true, 'tag_ids' => array(), 'error' => '');
        }

        $existing_ids = ((int)$proposal_id > 0) ? $this->get_proposal_tag_ids((int)$proposal_id) : array();
        $db_rows = $this->db
            ->select('id, name, status')
            ->from('tags')
            ->where_in('id', $clean)
            ->get()
            ->result_array();

        $by_id = array();
        foreach ($db_rows as $r) {
            $by_id[(int)$r['id']] = $r;
        }

        foreach ($clean as $tid) {
            if (!isset($by_id[$tid])) {
                return array('ok' => false, 'tag_ids' => array(), 'error' => 'One or more selected tags do not exist.');
            }
            $is_active = ((int)$by_id[$tid]['status'] === 1);
            $already_assigned = in_array($tid, $existing_ids, true);
            if (!$is_active && !$already_assigned) {
                return array(
                    'ok'      => false,
                    'tag_ids' => array(),
                    'error'   => 'Inactive tag "' . $by_id[$tid]['name'] . '" cannot be newly assigned.',
                );
            }
        }

        return array('ok' => true, 'tag_ids' => $clean, 'error' => '');
    }

    public function sync_proposal_tags($proposal_id, array $clean_tag_ids)
    {
        $pid = (int)$proposal_id;
        if ($pid <= 0) {
            return false;
        }

        $current = $this->get_proposal_tag_ids($pid);
        $to_remove = array_values(array_diff($current, $clean_tag_ids));
        $to_add = array_values(array_diff($clean_tag_ids, $current));

        if (!empty($to_remove)) {
            $this->db->where('proposal_id', $pid);
            $this->db->where_in('tag_id', $to_remove);
            $this->db->delete('proposal_tags');
        }

        if (!empty($to_add)) {
            $now = date('Y-m-d H:i:s');
            foreach ($to_add as $tid) {
                $this->db->query(
                    'INSERT IGNORE INTO `proposal_tags` (`proposal_id`, `tag_id`, `created_at`) VALUES (?, ?, ?)',
                    array($pid, (int)$tid, $now)
                );
            }
        }

        return true;
    }
}
