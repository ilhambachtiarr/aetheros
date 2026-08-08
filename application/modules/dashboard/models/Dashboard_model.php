<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get configured weights from alignment_weights table, fallback to PRD v1.1.0 defaults
     * Default PRD v1.1.0: Academic 0.4, Career 0.3, Reputation 0.2, Energy 0.1
     * @return array
     */
    public function get_active_alignment_weights()
    {
        $default = [
            'academic'   => 0.400,
            'career'     => 0.300,
            'reputation' => 0.200,
            'energy'     => 0.100,
            'label'      => 'Default (Fallback)'
        ];

        if (!$this->db->table_exists('alignment_weights')) {
            return $default;
        }

        $row = $this->db->get_where('alignment_weights', ['id' => 1])->row();
        if (!$row) {
            $row = $this->db->get_where('alignment_weights', ['is_active' => 1])->row();
        }

        if ($row) {
            return [
                'academic'   => (float) $row->weight_academic,
                'career'     => (float) $row->weight_career,
                'reputation' => (float) $row->weight_reputation,
                'energy'     => (float) $row->weight_energy,
                'label'      => $row->label ?? 'Custom'
            ];
        }

        return $default;
    }

    /**
     * Calculate live scores (0-100) for 4 Pillars and global Alignment Index
     * Individual pillar score formulas remain 100% unchanged.
     * Top-level Alignment Index uses dynamic weights from alignment_weights.
     * @return array
     */
    public function get_growth_compass_scores()
    {
        // 1. Academic Score (based on SKS completion & task hours)
        $courses = $this->db->where('user_id', $this->get_user_id())->get('courses')->result();
        $total_sks  = 0;
        $graded_sks = 0;
        foreach ($courses as $c) {
            $total_sks += (int) $c->sks;
            if (!empty($c->final_grade)) {
                $graded_sks += (int) $c->sks;
            }
        }
        $academic_task_hours = (float) $this->db
            ->select('SUM(duration_hours) as total')
            ->where('pillar_category', 'academic')
            ->where('status', 'done')
            ->get('tasks')
            ->row()->total;

        $academic_score = ($total_sks > 0)
            ? min(100, round(($graded_sks / $total_sks) * 70 + min(30, $academic_task_hours * 2), 1))
            : 75.0;

        // 2. Career Score (based on total logged hours & resolved bug bounties)
        $career_row = $this->db->select('SUM(duration_hours) as total, COUNT(*) as cnt')->get('career_logs')->row();
        $career_hours = (float) ($career_row ? $career_row->total : 0);
        $career_score = min(100, round(min(80, $career_hours * 5) + min(20, ($career_row ? $career_row->cnt : 0) * 4), 1));
        if ($career_score < 40) $career_score = 65.0; // healthy baseline for initial display

        // 3. Reputation Score (based on logged hours & community service)
        $rep_row = $this->db->select('SUM(duration_hours) as total, COUNT(*) as cnt')->get('reputation_logs')->row();
        $rep_hours = (float) ($rep_row ? $rep_row->total : 0);
        $reputation_score = min(100, round(min(80, $rep_hours * 5) + min(20, ($rep_row ? $rep_row->cnt : 0) * 5), 1));
        if ($reputation_score < 40) $reputation_score = 70.0;

        // 4. Energy Score (based on workout hours, quality time, & BMI ideal check)
        $energy_row = $this->db->select('SUM(duration_hours) as total')->get('energy_logs')->row();
        $energy_hours = (float) ($energy_row ? $energy_row->total : 0);
        $energy_score = min(100, round(min(80, $energy_hours * 6) + 20, 1));
        if ($energy_score < 40) $energy_score = 80.0;

        // 5. Dynamic Weighted Alignment Index calculation
        $weights = $this->get_active_alignment_weights();
        $alignment_index = round(
            ($weights['academic'] * $academic_score) +
            ($weights['career'] * $career_score) +
            ($weights['reputation'] * $reputation_score) +
            ($weights['energy'] * $energy_score),
            1
        );

        $result = [
            'academic'        => $academic_score,
            'career'          => $career_score,
            'reputation'      => $reputation_score,
            'energy'          => $energy_score,
            'alignment_index' => $alignment_index,
            'weights_used'    => $weights,
        ];

        // Save/update daily snapshot automatically
        $this->save_daily_snapshot($result);

        return $result;
    }

    /**
     * Save/upsert today's calculated alignment snapshot
     * @param array $scores
     * @return bool
     */
    public function save_daily_snapshot(array $scores)
    {
        if (!$this->db->table_exists('alignment_snapshots')) {
            return false;
        }

        $today = date('Y-m-d');
        $data = [
            'snapshot_date'   => $today,
            'alignment_index' => $scores['alignment_index'],
            'academic_score'  => $scores['academic'],
            'career_score'    => $scores['career'],
            'reputation_score'=> $scores['reputation'],
            'energy_score'    => $scores['energy'],
        ];

        $sql = "INSERT INTO alignment_snapshots 
                (snapshot_date, alignment_index, academic_score, career_score, reputation_score, energy_score)
                VALUES (?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                alignment_index = VALUES(alignment_index),
                academic_score = VALUES(academic_score),
                career_score = VALUES(career_score),
                reputation_score = VALUES(reputation_score),
                energy_score = VALUES(energy_score)";

        return $this->db->query($sql, array_values($data));
    }

    /**
     * Get historical snapshots for trend charts
     * @param int $days Number of days back to fetch
     * @return array
     */
    public function get_alignment_trends($days = 30)
    {
        if (!$this->db->table_exists('alignment_snapshots')) {
            return [];
        }

        $start_date = date('Y-m-d', strtotime("-{$days} days"));

        return $this->db
            ->where('snapshot_date >=', $start_date)
            ->order_by('snapshot_date', 'ASC')
            ->get('alignment_snapshots')
            ->result();
    }

    /**
     * Get recent tasks across all pillars
     * @param int $limit
     * @return array
     */
    public function get_recent_tasks($limit = 6)
    {
        return $this->db
            ->order_by('due_date', 'ASC')
            ->limit($limit)
            ->get('tasks')
            ->result();
    }

    /**
     * Get recent audit logs for dashboard feed
     * @param int $limit
     * @return array
     */
    public function get_recent_activities($limit = 6)
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get('system_logs')
            ->result();
    }

    // ================================================================
    // V2 ADDITIONS
    // ================================================================

    /**
     * Get cumulative SKS & IPK overview for dashboard mini-card
     * Reads from semesters table: completed + active semesters
     * @return array
     */
    public function get_sks_ipk_overview()
    {
        $semesters = $this->db->where('user_id', $this->get_user_id())->get('semesters')->result();
        $total_target  = 144; // PRD: 144 SKS total kurikulum
        $sks_completed = 0;   // SKS from completed semesters
        $sks_active    = 0;   // SKS from active semester
        $weighted_sum  = 0.0;
        $weighted_sks  = 0;   // denominator for cumulative IPK
        $active_semester = null;

        foreach ($semesters as $s) {
            if ($s->status === 'completed') {
                $sks_completed += (int) $s->sks_target;
                if (!empty($s->ipk_semester)) {
                    $weighted_sum += (float) $s->ipk_semester * (int) $s->sks_target;
                    $weighted_sks += (int) $s->sks_target;
                }
            } elseif ($s->status === 'active') {
                $sks_active = (int) $s->sks_target;
                $active_semester = $s->semester_number;
            }
        }

        $ipk_kumulatif = ($weighted_sks > 0) ? round($weighted_sum / $weighted_sks, 2) : null;
        $sks_tempuh    = $sks_completed + $sks_active;
        $progress_pct  = round(($sks_tempuh / $total_target) * 100, 1);

        return [
            'sks_tempuh'       => $sks_tempuh,
            'sks_completed'    => $sks_completed,
            'sks_active'       => $sks_active,
            'sks_total_target' => $total_target,
            'progress_pct'     => $progress_pct,
            'ipk_kumulatif'    => $ipk_kumulatif,
            'active_semester'  => $active_semester,
        ];
    }

    /**
     * Burnout Risk Assessment (PRD §6, §7)
     * Rule: last 7 days: if (academic+career hours > 40) AND (energy hours < 5) => HIGH risk
     * Returns: ['level' => 'high'|'medium'|'low', 'work_hours'=>float, 'energy_hours'=>float, 'message'=>string]
     * @return array
     */
    public function get_burnout_risk()
    {
        $since = date('Y-m-d', strtotime('-7 days'));

        // Work hours: tasks (academic) + career_logs in last 7 days
        $academic_hours = (float) $this->db
            ->select('SUM(duration_hours) as total')
            ->where('pillar_category', 'academic')
            ->where('status', 'done')
            ->where('completed_at >=', $since . ' 00:00:00')
            ->get('tasks')
            ->row()->total;

        $career_hours = (float) $this->db
            ->select('SUM(duration_hours) as total')
            ->where('log_date >=', $since)
            ->get('career_logs')
            ->row()->total;

        // Energy hours: energy_logs in last 7 days
        $energy_hours = (float) $this->db
            ->select('SUM(duration_hours) as total')
            ->where('log_date >=', $since)
            ->get('energy_logs')
            ->row()->total;

        $work_hours = $academic_hours + $career_hours;

        if ($work_hours > 40 && $energy_hours < 5) {
            $level   = 'high';
            $message = 'Warning: High Burnout Risk. Ambil jeda dan jadwalkan quality time bersama Orang Tersayang / Pasangan / Keluarga.';
        } elseif ($work_hours > 30 && $energy_hours < 8) {
            $level   = 'medium';
            $message = 'Perhatian: Aktivitas kerja tinggi. Pastikan waktu istirahat dan energi cukup.';
        } else {
            $level   = 'low';
            $message = 'Keseimbangan kerja & energi dalam batas normal.';
        }

        return [
            'level'        => $level,
            'work_hours'   => round($work_hours, 1),
            'energy_hours' => round($energy_hours, 1),
            'message'      => $message,
        ];
    }
}

