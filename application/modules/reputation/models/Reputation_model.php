<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reputation_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ================================================================
    // REPUTATION LOGS — EXISTING CRUD (enhanced V2)
    // ================================================================

    /**
     * Get all reputation logs with optional type filter
     * @param string|null $type
     * @return array
     */
    public function get_logs($type = null)
    {
        if ($type) {
            $this->db->where('log_type', $type);
        }
        $this->db->order_by('log_date', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->where('user_id', $this->get_user_id())->get('reputation_logs')->result();
    }

    /**
     * Get summary metrics for Reputation Pillar (enhanced V2)
     * @return array
     */
    public function get_summary()
    {
        $all = $this->db->where('user_id', $this->get_user_id())->get('reputation_logs')->result();

        $total_logs          = count($all);
        $total_hours         = 0;
        $community_count     = 0;
        $instagram_count     = 0;
        $total_beneficiaries = 0;
        $total_likes         = 0;
        $total_reach         = 0;

        foreach ($all as $row) {
            $total_hours += (float) $row->duration_hours;
            if ($row->log_type === 'community_service') {
                $community_count++;
                $total_beneficiaries += (int) ($row->beneficiaries_count ?? 0);
            } elseif ($row->log_type === 'instagram_content') {
                $instagram_count++;
                $total_likes += (int) ($row->likes_count ?? 0);
                $total_reach += (int) ($row->reach_count ?? 0);
            }
        }

        $total_certs = (int) $this->db->count_all('reputation_certificates');

        return [
            'total_logs'          => $total_logs,
            'total_hours'         => round($total_hours, 1),
            'community_count'     => $community_count,
            'instagram_count'     => $instagram_count,
            'total_beneficiaries' => $total_beneficiaries,
            'total_likes'         => $total_likes,
            'total_reach'         => $total_reach,
            'total_certs'         => $total_certs,
        ];
    }

    /**
     * Add a reputation log entry (enhanced V2)
     * @param array $data
     * @return bool
     */
    public function add_log($data)
    {
        if (empty($data['duration_hours'])) {
            $data['duration_hours'] = 1.0;
        }

        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('reputation_logs', $data);
        if ($result) {
            $this->log_action("Reputation Log created: '{$data['title']}' ({$data['log_type']}, {$data['duration_hours']} jam)");
        }
        return $result;
    }

    /**
     * Update an existing reputation log entry (enhanced V2)
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_log($id, $data)
    {
        $this->db->where('id', $id);
        $result = $this->db->update('reputation_logs', $data);
        if ($result) {
            $this->log_action("Reputation Log [ID {$id}] updated: '{$data['title']}'");
        }
        return $result;
    }

    /**
     * Delete a reputation log entry
     * @param int $id
     * @return bool
     */
    public function delete_log($id)
    {
        $row = $this->db->get_where('reputation_logs', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->delete('reputation_logs');
        if ($result) {
            $this->log_action("Reputation log deleted [ID {$id}]: " . ($row->title ?? 'Log'));
        }
        return $result;
    }

    // ================================================================
    // INSTAGRAM ANALYTICS (V2)
    // ================================================================

    /**
     * Get Instagram content analytics (likes, reach, engagement, top post, monthly trend)
     * @return array
     */
    public function get_instagram_analytics()
    {
        $posts = $this->db->where('log_type', 'instagram_content')
                          ->order_by('log_date', 'DESC')
                          ->get('reputation_logs')
                          ->result();

        $total_posts = count($posts);
        $total_likes = 0;
        $total_reach = 0;
        $total_hours = 0;
        $top_post    = null;
        $max_likes   = -1;

        foreach ($posts as $p) {
            $likes = (int) ($p->likes_count ?? 0);
            $reach = (int) ($p->reach_count ?? 0);
            $hours = (float) $p->duration_hours;

            $total_likes += $likes;
            $total_reach += $reach;
            $total_hours += $hours;

            if ($likes > $max_likes) {
                $max_likes = $likes;
                $top_post  = $p;
            }
        }

        $avg_likes = $total_posts > 0 ? round($total_likes / $total_posts, 1) : 0;
        $avg_reach = $total_posts > 0 ? round($total_reach / $total_posts, 1) : 0;

        // Monthly trend (last 6 months)
        $monthly_labels = [];
        $monthly_posts  = [];
        $monthly_likes  = [];
        $monthly_reach  = [];

        for ($i = 5; $i >= 0; $i--) {
            $m_start = date('Y-m-01', strtotime("-{$i} months"));
            $m_end   = date('Y-m-t', strtotime("-{$i} months"));
            $label   = date('M Y', strtotime("-{$i} months"));

            $monthly_labels[] = $label;

            $res = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(likes_count), 0) as lks, COALESCE(SUM(reach_count), 0) as rch')
                            ->where('log_type', 'instagram_content')
                            ->where('log_date >=', $m_start)
                            ->where('log_date <=', $m_end)
                            ->get('reputation_logs')
                            ->row();

            $monthly_posts[] = (int) ($res->cnt ?? 0);
            $monthly_likes[] = (int) ($res->lks ?? 0);
            $monthly_reach[] = (int) ($res->rch ?? 0);
        }

        return [
            'total_posts'    => $total_posts,
            'total_likes'    => $total_likes,
            'total_reach'    => $total_reach,
            'total_hours'    => round($total_hours, 1),
            'avg_likes'      => $avg_likes,
            'avg_reach'      => $avg_reach,
            'top_post'       => $top_post,
            'monthly_trend'  => [
                'labels' => $monthly_labels,
                'posts'  => $monthly_posts,
                'likes'  => $monthly_likes,
                'reach'  => $monthly_reach,
            ],
        ];
    }

    // ================================================================
    // COMMUNITY SERVICE ANALYTICS (V2)
    // ================================================================

    /**
     * Get Community Service analytics (events, hours, beneficiaries/impact, role breakdown)
     * @return array
     */
    public function get_community_analytics()
    {
        $services = $this->db->where('log_type', 'community_service')
                             ->order_by('log_date', 'DESC')
                             ->get('reputation_logs')
                             ->result();

        $total_events        = count($services);
        $total_hours         = 0;
        $total_beneficiaries = 0;

        $role_counts = [
            'Pemateri' => 0,
            'Panitia'  => 0,
            'Relawan'  => 0,
            'Lainnya'  => 0,
        ];

        foreach ($services as $s) {
            $hours = (float) $s->duration_hours;
            $ben   = (int) ($s->beneficiaries_count ?? 0);

            $total_hours         += $hours;
            $total_beneficiaries += $ben;

            $role = trim($s->role ?? '');
            if (empty($role)) {
                $role_counts['Lainnya']++;
            } elseif (stripos($role, 'Pemateri') !== false || stripos($role, 'Speaker') !== false) {
                $role_counts['Pemateri']++;
            } elseif (stripos($role, 'Panitia') !== false || stripos($role, 'Organizer') !== false) {
                $role_counts['Panitia']++;
            } elseif (stripos($role, 'Relawan') !== false || stripos($role, 'Volunteer') !== false) {
                $role_counts['Relawan']++;
            } else {
                $role_counts['Lainnya']++;
            }
        }

        // Monthly trend (last 6 months)
        $monthly_labels        = [];
        $monthly_events        = [];
        $monthly_beneficiaries = [];

        for ($i = 5; $i >= 0; $i--) {
            $m_start = date('Y-m-01', strtotime("-{$i} months"));
            $m_end   = date('Y-m-t', strtotime("-{$i} months"));
            $label   = date('M Y', strtotime("-{$i} months"));

            $monthly_labels[] = $label;

            $res = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(beneficiaries_count), 0) as ben')
                            ->where('log_type', 'community_service')
                            ->where('log_date >=', $m_start)
                            ->where('log_date <=', $m_end)
                            ->get('reputation_logs')
                            ->row();

            $monthly_events[]        = (int) ($res->cnt ?? 0);
            $monthly_beneficiaries[] = (int) ($res->ben ?? 0);
        }

        return [
            'total_events'        => $total_events,
            'total_hours'         => round($total_hours, 1),
            'total_beneficiaries' => $total_beneficiaries,
            'role_counts'         => $role_counts,
            'monthly_trend'       => [
                'labels'        => $monthly_labels,
                'events'        => $monthly_events,
                'beneficiaries' => $monthly_beneficiaries,
            ],
        ];
    }

    // ================================================================
    // CERTIFICATE TRACKING (V2)
    // ================================================================

    /**
     * Get reputation certificates with optional category filter
     * @param string|null $category
     * @return array
     */
    public function get_certificates($category = null)
    {
        if ($category && in_array($category, ['speaker', 'volunteer', 'organizer', 'award', 'community'], true)) {
            $this->db->where('category', $category);
        }
        $this->db->order_by('issue_date', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->where('user_id', $this->get_user_id())->get('reputation_certificates')->result();
    }

    /**
     * Get single certificate by ID
     * @param int $id
     * @return object|null
     */
    public function get_certificate($id)
    {
        return $this->db->get_where('reputation_certificates', array_merge(['user_id' => $this->get_user_id()], (array)['id' => (int) $id]))->row();
    }

    /**
     * Add a reputation certificate
     * @param array $data
     * @return bool
     */
    public function add_certificate($data)
    {
        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('reputation_certificates', $data);
        if ($result) {
            $this->log_action("Reputation Certificate created: '{$data['title']}' ({$data['category']})");
        }
        return $result;
    }

    /**
     * Update an existing reputation certificate
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_certificate($id, $data)
    {
        $this->db->where('id', (int) $id);
        $result = $this->db->update('reputation_certificates', $data);
        if ($result) {
            $title = $data['title'] ?? "ID {$id}";
            $this->log_action("Reputation Certificate [ID {$id}] updated: '{$title}'");
        }
        return $result;
    }

    /**
     * Delete a reputation certificate
     * @param int $id
     * @return bool
     */
    public function delete_certificate($id)
    {
        $row = $this->db->get_where('reputation_certificates', ['user_id' => $this->get_user_id(), 'id' => (int) $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', (int) $id);
        $result = $this->db->delete('reputation_certificates');

        if ($result) {
            $this->log_action("Reputation Certificate deleted [ID {$id}]: {$row->title}");
        }
        return $result;
    }

    /**
     * Get certificate summary metrics
     * @return array
     */
    public function get_certificate_summary()
    {
        $all = $this->db->where('user_id', $this->get_user_id())->get('reputation_certificates')->result();

        $total     = count($all);
        $speaker   = 0;
        $volunteer = 0;
        $organizer = 0;
        $award     = 0;
        $community = 0;

        foreach ($all as $c) {
            switch ($c->category) {
                case 'speaker':   $speaker++;   break;
                case 'volunteer': $volunteer++; break;
                case 'organizer': $organizer++; break;
                case 'award':     $award++;     break;
                case 'community': $community++; break;
            }
        }

        return [
            'total'     => $total,
            'speaker'   => $speaker,
            'volunteer' => $volunteer,
            'organizer' => $organizer,
            'award'     => $award,
            'community' => $community,
        ];
    }
}
