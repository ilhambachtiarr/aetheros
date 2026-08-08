<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Intelligence_model — Rule-based engine for Achievement System, Streak System,
 * Notification Center, and AI Insight (no LLM, pure PHP aggregation).
 */
class Intelligence_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ================================================================
    // STREAK ENGINE
    // ================================================================

    /**
     * Recalculate and upsert streaks for all 5 categories.
     * @return array  keyed by category
     */
    public function recalculate_streaks()
    {
        $user_id = $this->get_user_id();
        $categories = [
            'academic'     => $this->_get_study_dates(),
            'gym'          => $this->_get_energy_dates('gym'),
            'bug_bounty'   => $this->_get_career_dates('bug_bounty'),
            'github'       => $this->_get_career_dates('github_commit'),
            'quality_time' => $this->_get_energy_dates('quality_time'),
        ];

        $results = [];
        foreach ($categories as $cat => $dates) {
            [$current, $longest] = $this->_compute_streak($dates);
            $last_date = !empty($dates) ? max($dates) : null;

            $existing = $this->db->get_where('streaks', ['user_id' => $user_id, 'category' => $cat])->row();
            $data = [
                'user_id'            => $user_id,
                'category'           => $cat,
                'current_count'      => $current,
                'longest_count'      => max($longest, $existing ? (int)$existing->longest_count : 0),
                'last_activity_date' => $last_date,
            ];

            if ($existing) {
                $this->db->where('id', $existing->id)->update('streaks', $data);
            } else {
                $this->db->insert('streaks', $data);
            }

            $results[$cat] = array_merge($data, ['id' => $existing ? $existing->id : $this->db->insert_id()]);
        }

        return $results;
    }

    /** Get all streak rows as array keyed by category */
    public function get_streaks()
    {
        $rows = $this->db->where('user_id', $this->get_user_id())->get('streaks')->result();
        $map  = [];
        foreach ($rows as $r) {
            $map[$r->category] = (array) $r;
        }
        return $map;
    }

    // ================================================================
    // ACHIEVEMENT ENGINE
    // ================================================================

    /**
     * Evaluate all achievement rules and award newly unlocked badges.
     * @return array  titles of newly awarded achievements
     */
    public function evaluate_achievements()
    {
        $user_id = $this->get_user_id();
        $newly_awarded = [];

        // Raw stats (READ-ONLY from other modules)
        $total_tasks_done  = (int) $this->db->where('user_id', $user_id)->where('status','done')->count_all_results('tasks');
        $total_bb_logs     = (int) $this->db->where('user_id', $user_id)->where('log_type','bug_bounty')->count_all_results('career_logs');
        $total_bb_accepted = (int) $this->db->where('user_id', $user_id)->where('log_type','bug_bounty')->where('outcome','accepted')->count_all_results('career_logs');
        $total_career_logs = (int) $this->db->where('user_id', $user_id)->count_all_results('career_logs');
        $total_rep_logs    = (int) $this->db->where('user_id', $user_id)->count_all_results('reputation_logs');
        $total_energy_logs = (int) $this->db->where('user_id', $user_id)->count_all_results('energy_logs');
        $streaks           = $this->get_streaks();

        // Rules: [code, name, description, pillar, level, icon, condition]
        $rules = [
            ['FIRST_TASK',     'Task Pertama',          'Selesaikan tugas pertama',               'academic',   'bronze',   '📘', $total_tasks_done >= 1],
            ['TASK_10',        'Rajin Belajar',         'Selesaikan 10 tugas',                    'academic',   'silver',   '📗', $total_tasks_done >= 10],
            ['TASK_50',        'Study Machine',         'Selesaikan 50 tugas',                    'academic',   'gold',     '🎓', $total_tasks_done >= 50],
            ['FIRST_BB',       'First Blood',           'Catat laporan Bug Bounty pertama',       'career',     'bronze',   '🐛', $total_bb_logs >= 1],
            ['BB_ACCEPTED',    'Bug Accepted!',         'Dapat 1 laporan Bug Bounty diterima',   'career',     'silver',   '✅', $total_bb_accepted >= 1],
            ['BB_5_ACCEPTED',  'Bug Hunter',            'Dapat 5 laporan Bug Bounty diterima',   'career',     'gold',     '🎯', $total_bb_accepted >= 5],
            ['BB_10_ACCEPTED', 'Bug Bounty Pro',        'Dapat 10 laporan Bug Bounty diterima',  'career',     'platinum', '💎', $total_bb_accepted >= 10],
            ['FIRST_REP',      'Community Starter',     'Catat aktivitas Reputasi pertama',       'reputation', 'bronze',   '🌱', $total_rep_logs >= 1],
            ['REP_10',         'Community Builder',     'Catat 10 aktivitas Reputasi',            'reputation', 'silver',   '🤝', $total_rep_logs >= 10],
            ['FIRST_GYM',      'First Sweat',           'Catat sesi gym pertama',                 'energy',     'bronze',   '💪', $total_energy_logs >= 1],
            ['GYM_10',         'Gym Consistent',        'Catat 10 sesi latihan',                  'energy',     'silver',   '🏋️', $total_energy_logs >= 10],
            ['STREAK_7_STUDY', 'Week Warrior',          'Streak belajar 7 hari berturut-turut',   'academic',   'silver',   '🔥', isset($streaks['academic']) && (int)$streaks['academic']['longest_count'] >= 7],
            ['STREAK_30_GYM',  'Iron Will',             'Streak gym 30 hari berturut-turut',      'energy',     'gold',     '🦾', isset($streaks['gym']) && (int)$streaks['gym']['longest_count'] >= 30],
            ['STREAK_14_BB',   'Bug Bounty Consistent', 'Streak bug bounty 14 hari berturut',     'career',     'gold',     '🏹', isset($streaks['bug_bounty']) && (int)$streaks['bug_bounty']['longest_count'] >= 14],
        ];

        foreach ($rules as [$code, $name, $desc, $pillar, $level, $icon, $condition]) {
            if (!$condition) continue;

            // Upsert master achievement
            $ach = $this->db->get_where('achievements', ['code' => $code])->row();
            if (!$ach) {
                $this->db->insert('achievements', [
                    'code'        => $code,
                    'name'        => $name,
                    'description' => $desc,
                    'pillar'      => $pillar,
                    'level'       => $level,
                    'icon'        => $icon,
                    'is_active'   => 1,
                ]);
                $ach_id = $this->db->insert_id();
            } else {
                $ach_id = $ach->id;
            }

            // Award if not already earned
            $already = $this->db->get_where('user_achievements', ['user_id' => $user_id, 'achievement_id' => $ach_id])->row();
            if (!$already) {
                $this->db->insert('user_achievements', [
                    'user_id'        => $user_id,
                    'achievement_id' => $ach_id,
                    'achieved_at'    => date('Y-m-d H:i:s'),
                ]);
                $this->log_action("Achievement awarded: [{$code}] {$name}");
                $newly_awarded[] = ['icon' => $icon, 'name' => $name, 'level' => $level];
            }
        }

        return $newly_awarded;
    }

    /** Get all awarded achievements with joined details */
    public function get_awarded_achievements()
    {
        return $this->db
            ->select('a.code, a.name, a.description, a.pillar, a.level, a.icon, ua.achieved_at')
            ->from('user_achievements ua')
            ->join('achievements a', 'a.id = ua.achievement_id')
            ->where('ua.user_id', $this->get_user_id())
            ->order_by('ua.achieved_at', 'DESC')
            ->get()
            ->result();
    }

    // ================================================================
    // NOTIFICATION ENGINE
    // ================================================================

    /**
     * Generate and insert system notifications.
     * @return int  Number of new notifications created
     */
    public function generate_notifications()
    {
        $user_id = $this->get_user_id();
        $created = 0;
        $today   = date('Y-m-d');

        // 1. Deadline: tasks due within 3 days, not done
        $soon = date('Y-m-d', strtotime('+3 days'));
        $due_tasks = $this->db
            ->where('user_id', $user_id)
            ->where('status !=', 'done')
            ->where('due_date <=', $soon)
            ->where('due_date >=', $today)
            ->get('tasks')
            ->result();

        foreach ($due_tasks as $t) {
            $exists = $this->db
                ->where('user_id', $user_id)
                ->where('type', 'deadline')
                ->where('source_table', 'tasks')
                ->where('source_id', $t->id)
                ->where('DATE(created_at)', $today)
                ->count_all_results('notifications');
            if (!$exists) {
                $this->db->insert('notifications', [
                    'user_id'      => $user_id,
                    'type'         => 'deadline',
                    'title'        => 'Deadline Mendekat',
                    'message'      => "Tugas \"{$t->title}\" jatuh tempo " . date('d M Y', strtotime($t->due_date)) . '.',
                    'pillar'       => $t->pillar_category,
                    'source_table' => 'tasks',
                    'source_id'    => $t->id,
                    'is_read'      => 0,
                ]);
                $created++;
            }
        }

        // 2. Achievement notifications for newly awarded
        $newly = $this->evaluate_achievements();
        foreach ($newly as $ach) {
            $this->db->insert('notifications', [
                'user_id' => $user_id,
                'type'    => 'achievement',
                'title'   => "🏆 Badge Baru: {$ach['name']}",
                'message' => "Selamat! Anda mendapatkan badge {$ach['level']}: {$ach['icon']} {$ach['name']}.",
                'pillar'  => 'global',
                'is_read' => 0,
            ]);
            $created++;
        }

        return $created;
    }

    /** Count unread notifications */
    public function count_unread_notifications()
    {
        return (int) $this->db->where('user_id', $this->get_user_id())->where('is_read', 0)->count_all_results('notifications');
    }

    /** Get notifications list */
    public function get_notifications($limit = 20, $unread_only = false)
    {
        $this->db->where('user_id', $this->get_user_id());
        if ($unread_only) $this->db->where('is_read', 0);
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get('notifications')->result();
    }

    /** Mark read */
    public function mark_notifications_read($id = null)
    {
        $this->db->where('user_id', $this->get_user_id());
        if ($id !== null) $this->db->where('id', (int)$id);
        return $this->db->update('notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')]);
    }

    // ================================================================
    // AI INSIGHT ENGINE (Rule-Based, No LLM)
    // ================================================================

    /**
     * Get insights — from cache (24h) or freshly generated.
     * @return array
     */
    public function get_insights($force_refresh = false)
    {
        $user_id   = $this->get_user_id();
        $cache_key = 'dashboard_v2_' . $user_id;

        if (!$force_refresh) {
            $cached = $this->db
                ->where('cache_key', $cache_key)
                ->where('expires_at >', date('Y-m-d H:i:s'))
                ->order_by('generated_at', 'DESC')
                ->limit(1)
                ->get('insights_cache')
                ->row();

            if ($cached && !empty($cached->payload)) {
                $decoded = json_decode($cached->payload, true);
                if (is_array($decoded)) return $decoded;
            }
        }

        $insights = $this->_generate_insights();

        // Upsert cache
        $this->db->where('cache_key', $cache_key)->delete('insights_cache');
        $this->db->insert('insights_cache', [
            'cache_key'    => $cache_key,
            'pillar'       => 'global',
            'insight_type' => 'dashboard_summary',
            'payload'      => json_encode($insights),
            'generated_at' => date('Y-m-d H:i:s'),
            'expires_at'   => date('Y-m-d H:i:s', strtotime('+24 hours')),
        ]);

        return $insights;
    }

    /**
     * Full intelligence dashboard data bundle
     * @return array
     */
    public function get_intelligence_dashboard()
    {
        $streaks       = $this->recalculate_streaks();
        $newly_awarded = $this->evaluate_achievements();
        $achievements  = $this->get_awarded_achievements();
        $this->generate_notifications();
        $unread_count  = $this->count_unread_notifications();
        $notifications = $this->get_notifications(30);
        $insights      = $this->get_insights(true);

        return compact('streaks', 'achievements', 'newly_awarded', 'unread_count', 'notifications', 'insights');
    }

    // ================================================================
    // PRIVATE HELPERS — Read-only from other modules' tables
    // ================================================================

    private function _get_study_dates()
    {
        $rows = $this->db
            ->select('DATE(completed_at) as d')
            ->where('user_id', $this->get_user_id())
            ->where('status', 'done')
            ->where('completed_at IS NOT NULL')
            ->where('pillar_category', 'academic')
            ->group_by('DATE(completed_at)')
            ->order_by('d', 'ASC')
            ->get('tasks')->result();
        return array_column($rows, 'd');
    }

    private function _get_energy_dates($type)
    {
        $rows = $this->db
            ->select('log_date as d')
            ->where('user_id', $this->get_user_id())
            ->where('log_type', $type)
            ->group_by('log_date')
            ->order_by('log_date', 'ASC')
            ->get('energy_logs')->result();
        return array_column($rows, 'd');
    }

    private function _get_career_dates($type)
    {
        $rows = $this->db
            ->select('log_date as d')
            ->where('user_id', $this->get_user_id())
            ->where('log_type', $type)
            ->group_by('log_date')
            ->order_by('log_date', 'ASC')
            ->get('career_logs')->result();
        return array_column($rows, 'd');
    }

    private function _compute_streak(array $dates)
    {
        if (empty($dates)) return [0, 0];
        $dates = array_unique($dates);
        sort($dates);
        $today = date('Y-m-d');
        $longest = 1; $run = 1; $n = count($dates);

        for ($i = 1; $i < $n; $i++) {
            $diff = (strtotime($dates[$i]) - strtotime($dates[$i - 1])) / 86400;
            if ($diff === 1.0) { $run++; if ($run > $longest) $longest = $run; }
            else $run = 1;
        }

        $last = end($dates);
        $days_since = (strtotime($today) - strtotime($last)) / 86400;
        $current = ($days_since <= 1) ? $run : 0;
        return [$current, $longest];
    }

    private function _generate_insights()
    {
        $user_id     = $this->get_user_id();
        $insights    = [];
        $week_ago    = date('Y-m-d', strtotime('-7 days'));
        $month_start = date('Y-m-01');

        // Academic
        $tasks_week = (int) $this->db->where('user_id', $user_id)->where('due_date >=', $week_ago)->count_all_results('tasks');
        $done_week  = (int) $this->db->where('user_id', $user_id)->where('status','done')->where('due_date >=', $week_ago)->count_all_results('tasks');
        if ($tasks_week > 0) {
            $rate = round($done_week / $tasks_week * 100);
            $insights[] = ['icon'=>'📘','type'=>($rate>=70?'positive':'warning'),'title'=>"Penyelesaian Tugas Minggu Ini: {$rate}%",'body'=>"{$done_week}/{$tasks_week} tugas selesai. ".($rate>=70?'Pertahankan momentum!':'Selesaikan tugas tertunda sebelum deadline.'),'pillar'=>'academic'];
        }

        // Career BB
        $bb_total    = (int) $this->db->where('user_id', $user_id)->where('log_type','bug_bounty')->count_all_results('career_logs');
        $bb_accepted = (int) $this->db->where('user_id', $user_id)->where('log_type','bug_bounty')->where('outcome','accepted')->count_all_results('career_logs');
        if ($bb_total > 0) {
            $acc = round($bb_accepted / $bb_total * 100);
            $insights[] = ['icon'=>'💼','type'=>($acc>=30?'positive':'info'),'title'=>"Bug Bounty Acceptance Rate: {$acc}%",'body'=>"{$bb_accepted}/{$bb_total} laporan diterima. ".($acc>=30?'Tingkat penerimaan sangat baik!':'Fokus pada kualitas PoC dan kedalaman analisis.'),'pillar'=>'career'];
        }

        // Energy
        $gym_month = (int) $this->db->where('user_id', $user_id)->where('log_type','gym')->where('log_date >=', $month_start)->count_all_results('energy_logs');
        $insights[] = ['icon'=>'⚡','type'=>($gym_month>=12?'positive':($gym_month>=6?'info':'warning')),'title'=>"Frekuensi Gym Bulan Ini: {$gym_month}x",'body'=>($gym_month>=12?'Konsistensi latihan sangat baik!':($gym_month>=6?'Target 3-4x/minggu untuk hasil optimal.':'Jadwalkan minimal 3 sesi gym per minggu.')),'pillar'=>'energy'];

        // Reputation
        $rep_month = (int) $this->db->where('user_id', $user_id)->where('log_date >=', $month_start)->count_all_results('reputation_logs');
        $insights[] = ['icon'=>'🌟','type'=>($rep_month>=4?'positive':'warning'),'title'=>"Aktivitas Reputasi Bulan Ini: {$rep_month} entri",'body'=>($rep_month>=4?'Reputasi terjaga dengan baik.':'Tambahkan konten Instagram atau catat progress pengabdian masyarakat.'),'pillar'=>'reputation'];

        // Best streak
        $streaks = $this->get_streaks();
        if (!empty($streaks)) {
            $best = array_reduce($streaks, fn($carry, $s) => (!$carry || (int)$s['current_count'] > (int)$carry['current_count']) ? $s : $carry);
            if ($best && (int)$best['current_count'] > 0) {
                $label = ucfirst(str_replace('_',' ',$best['category']));
                $insights[] = ['icon'=>'🔥','type'=>'positive','title'=>"Streak Terbaik Aktif: {$label} — {$best['current_count']} hari",'body'=>"Pertahankan streak {$label} Anda. Konsistensi harian adalah fondasi pertumbuhan.",'pillar'=>null];
            }
        }

        return $insights;
    }
}
