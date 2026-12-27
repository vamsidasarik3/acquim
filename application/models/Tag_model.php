<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reusable Proposal Tags Model (Frontend / Seller)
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

    public function get_active_tags($search = '')
    {
        $this->db->select('t.id, t.name, t.slug, t.description, t.status');
        $this->db->from('tags t');
        $this->db->where('t.status', 1);
        $search = trim((string)$search);
        if ($search !== '') {
            $this->db->group_start();
            $this->db->like('t.name', $search);
            $this->db->or_like('t.slug', $search);
            $this->db->group_end();
        }
        $this->db->order_by('t.name', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Returns all active tags ordered by live proposal count (most popular first).
     * Uses a single GROUP BY query (no N+1).
     */
    public function get_active_tags_with_counts()
    {
        if (!$this->db->table_exists('tags') || !$this->db->table_exists('proposal_tags')) {
            return array();
        }
        $sql = "
            SELECT t.id, t.name, t.slug, t.description,
                   COUNT(DISTINCT CASE WHEN o.payment = 1 AND o.status IN (1, 4) THEN o.id ELSE NULL END) AS listing_count
            FROM `tags` t
            LEFT JOIN `proposal_tags` pt ON pt.tag_id = t.id
            LEFT JOIN `oppounity` o ON o.id = pt.proposal_id
            WHERE t.status = 1
            GROUP BY t.id
            ORDER BY listing_count DESC, t.name ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    /**
     * Batch-loads assigned active tags for multiple proposals in one query (no N+1).
     *
     * @return array<int, array<int, array{id:int,name:string,slug:string}>>
     */
    public function get_tags_for_proposals(array $proposal_ids)
    {
        $clean = array();
        foreach ($proposal_ids as $pid) {
            $pid = (int)$pid;
            if ($pid > 0) $clean[$pid] = $pid;
        }
        $clean = array_values($clean);
        if (empty($clean) || !$this->db->table_exists('tags') || !$this->db->table_exists('proposal_tags')) {
            return array();
        }

        $rows = $this->db
            ->select('pt.proposal_id, t.id, t.name, t.slug')
            ->from('proposal_tags pt')
            ->join('tags t', 't.id = pt.tag_id', 'inner')
            ->where('t.status', 1)
            ->where_in('pt.proposal_id', $clean)
            ->order_by('t.name', 'ASC')
            ->get()
            ->result_array();

        $map = array();
        foreach ($rows as $r) {
            $pid = (int)$r['proposal_id'];
            if (!isset($map[$pid])) $map[$pid] = array();
            $map[$pid][] = array(
                'id'   => (int)$r['id'],
                'name' => $r['name'],
                'slug' => $r['slug'],
            );
        }
        return $map;
    }

    /**
     * Resolves tag filter params (IDs or slugs, comma-separated or array)
     * into validated active tag IDs and slugs.
     *
     * @return array{ids:int[], slugs:string[]}
     */
    public function resolve_filter_tags($raw_tags)
    {
        if (!$this->db->table_exists('tags')) {
            return array('ids' => array(), 'slugs' => array());
        }
        $tokens = array();
        if (is_array($raw_tags)) {
            foreach ($raw_tags as $rt) {
                foreach (explode(',', (string)$rt) as $part) {
                    $p = strtolower(trim($part));
                    if ($p !== '') $tokens[$p] = $p;
                }
            }
        } elseif ($raw_tags !== null && trim((string)$raw_tags) !== '') {
            foreach (explode(',', (string)$raw_tags) as $part) {
                $p = strtolower(trim($part));
                if ($p !== '') $tokens[$p] = $p;
            }
        }
        $tokens = array_values($tokens);
        if (empty($tokens)) {
            return array('ids' => array(), 'slugs' => array());
        }

        $num_ids = array();
        $slugs = array();
        foreach ($tokens as $tok) {
            if (ctype_digit($tok) && (int)$tok > 0) {
                $num_ids[] = (int)$tok;
            } else {
                $slugs[] = $tok;
            }
        }

        $this->db->select('id, slug');
        $this->db->from('tags');
        $this->db->where('status', 1);
        $this->db->group_start();
        if (!empty($num_ids)) {
            $this->db->where_in('id', $num_ids);
        }
        if (!empty($slugs)) {
            if (!empty($num_ids)) {
                $this->db->or_where_in('LOWER(slug)', $slugs);
            } else {
                $this->db->where_in('LOWER(slug)', $slugs);
            }
        }
        $this->db->group_end();
        $rows = $this->db->get()->result_array();

        $out_ids = array();
        $out_slugs = array();
        foreach ($rows as $r) {
            $id = (int)$r['id'];
            $out_ids[$id] = $id;
            $out_slugs[$r['slug']] = $r['slug'];
        }
        return array(
            'ids'   => array_values($out_ids),
            'slugs' => array_values($out_slugs),
        );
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

    /**
     * Validates submitted tag IDs before persisting.
     * Inactive tags cannot be NEWLY assigned; already-assigned inactive tags
     * may be retained or removed during editing.
     *
     * @return array{ok:bool, tag_ids:int[], error:string}
     */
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
                    'ok' => false,
                    'tag_ids' => array(),
                    'error' => 'Inactive tag "' . $by_id[$tid]['name'] . '" cannot be newly assigned.'
                );
            }
        }

        return array('ok' => true, 'tag_ids' => $clean, 'error' => '');
    }

    /**
     * Syncs proposal_tags pivot rows inside the caller's DB transaction.
     */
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
