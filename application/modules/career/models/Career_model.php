<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ================================================================
    // CAREER LOGS — EXISTING CRUD (enhanced for V2 fields)
    // ================================================================

    /**
     * Get all career logs with optional filter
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
        return $this->db->where('user_id', $this->get_user_id())->get('career_logs')->result();
    }

    /**
     * Get summary metrics for Career Pillar (enhanced V2)
     * @return array
     */
    public function get_summary()
    {
        $all = $this->db->where('user_id', $this->get_user_id())->get('career_logs')->result();

        $total_logs       = count($all);
        $total_hours      = 0;
        $bug_bounty_count = 0;
        $resolved_bugs    = 0;
        $insight_count    = 0;
        $github_count     = 0;

        // V2: Severity breakdown
        $severity_breakdown = [
            'info'     => 0,
            'low'      => 0,
            'medium'   => 0,
            'high'     => 0,
            'critical' => 0,
        ];

        foreach ($all as $row) {
            $total_hours += (float) $row->duration_hours;

            if ($row->log_type === 'bug_bounty') {
                $bug_bounty_count++;
                if ($row->status_vulnerability === 'resolved') {
                    $resolved_bugs++;
                }
                // V2: Count severity
                $sev = $row->severity ?: 'low';
                if (isset($severity_breakdown[$sev])) {
                    $severity_breakdown[$sev]++;
                }
            } elseif ($row->log_type === 'insight_id') {
                $insight_count++;
            } elseif ($row->log_type === 'github_commit') {
                $github_count++;
            }
        }

        // V2: Certification count
        $cert_count = (int) $this->db->where('user_id', $this->get_user_id())->where('status', 'completed')->count_all_results('certifications');
        $cert_in_progress = (int) $this->db->where('user_id', $this->get_user_id())->where('status', 'in_progress')->count_all_results('certifications');

        return [
            'total_logs'          => $total_logs,
            'total_hours'         => round($total_hours, 1),
            'bug_bounty_count'    => $bug_bounty_count,
            'resolved_bugs'       => $resolved_bugs,
            'insight_count'       => $insight_count,
            'github_count'        => $github_count,
            'severity_breakdown'  => $severity_breakdown,
            'cert_completed'      => $cert_count,
            'cert_in_progress'    => $cert_in_progress,
        ];
    }

    /**
     * Add a career log entry (V2: handles severity + GitHub fields)
     * @param array $data
     * @return bool
     */
    public function add_log($data)
    {
        if (empty($data['duration_hours'])) {
            $data['duration_hours'] = 1.0;
        }

        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('career_logs', $data);
        if ($result) {
            $this->log_action("Career Log created: '{$data['title']}' ({$data['log_type']}, {$data['duration_hours']} jam)");
        }
        return $result;
    }

    /**
     * Update an existing career log entry (V2: handles severity + GitHub fields)
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_log($id, $data)
    {
        $this->db->where('id', $id);
        $result = $this->db->update('career_logs', $data);
        if ($result) {
            $this->log_action("Career Log [ID {$id}] updated: '{$data['title']}'");
        }
        return $result;
    }

    /**
     * Delete a career log entry
     * @param int $id
     * @return bool
     */
    public function delete_log($id)
    {
        $row = $this->db->get_where('career_logs', ['user_id' => $this->get_user_id(), 'id' => $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->delete('career_logs');
        if ($result) {
            $this->log_action("Career Log [ID {$id}] deleted: '{$row->title}'");
        }
        return $result;
    }

    // ================================================================
    // BUG BOUNTY FRAMEWORK — V2 EXPANSION
    // ================================================================

    /**
     * Get all vulnerability taxonomy categories
     * @return array
     */
    public function get_vulnerability_categories()
    {
        return $this->db->order_by('id', 'ASC')->get('vulnerability_categories')->result();
    }

    /**
     * Get all bug bounty programs with progress statistics
     * @return array
     */
    public function get_bug_bounty_programs()
    {
        $programs = $this->db->order_by('created_at', 'DESC')->get('bug_bounty_programs')->result();

        // Get total template items
        $total_templates = (int) $this->db->count_all_results('bug_bounty_checklist_templates');

        foreach ($programs as &$p) {
            $checked_count = (int) $this->db->where('bug_bounty_program_id', $p->id)
                                           ->where('is_checked', 1)
                                           ->count_all_results('bug_bounty_checklist_progress');
            $p->checked_count   = $checked_count;
            $p->total_templates = $total_templates;
            $p->progress_percent= ($total_templates > 0) ? (int) round(($checked_count / $total_templates) * 100) : 0;
            
            // Log count per program
            $p->log_count = (int) $this->db->where('user_id', $this->get_user_id())->where('bug_bounty_program_id', $p->id)->count_all_results('career_logs');
        }

        return $programs;
    }

    /**
     * Get a single bug bounty program by ID
     * @param int $id
     * @return object|null
     */
    public function get_bug_bounty_program($id)
    {
        return $this->db->get_where('bug_bounty_programs', array_merge(['user_id' => $this->get_user_id()], (array)['id' => (int) $id]))->row();
    }

    /**
     * Save (Insert/Update) bug bounty program
     * @param array $data
     * @return bool
     */
    public function save_bug_bounty_program($data)
    {
        if (!empty($data['id'])) {
            $id = (int) $data['id'];
            unset($data['id']);
            $this->db->where('id', $id);
            $result = $this->db->update('bug_bounty_programs', $data);
            if ($result) {
                $this->log_action("Bug Bounty Program [ID {$id}] updated: '{$data['name']}'");
            }
            return $result;
        } else {
            unset($data['id']);
            $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('bug_bounty_programs', $data);
            if ($result) {
                $this->log_action("Bug Bounty Program created: '{$data['name']}' ({$data['program_type']})");
            }
            return $result;
        }
    }

    /**
     * SAFE DELETE: Delete bug bounty program
     * Sets career_logs.bug_bounty_program_id = NULL for associated logs (NEVER cascade delete logs).
     * @param int $id
     * @return bool
     */
    public function delete_bug_bounty_program_safe($id)
    {
        $program = $this->get_bug_bounty_program($id);
        if (!$program) return false;

        $this->db->trans_start();

        // 1. Safe Delete: Set FK to NULL in career_logs
        $this->db->where('bug_bounty_program_id', $id);
        $this->db->update('career_logs', ['bug_bounty_program_id' => NULL]);

        // 2. Delete progress entries
        $this->db->where('bug_bounty_program_id', $id);
        $this->db->delete('bug_bounty_checklist_progress');

        // 3. Delete program entry
        $this->db->where('id', $id);
        $this->db->delete('bug_bounty_programs');

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            $this->log_action("Bug Bounty Program [ID {$id}] '{$program->name}' deleted safely (career_logs.bug_bounty_program_id set to NULL)");
            return true;
        }
        return false;
    }

    /**
     * Get checklist items with progress for a specific program
     * @param int $program_id
     * @return array
     */
    public function get_program_checklist_progress($program_id)
    {
        $templates = $this->db->order_by('display_order', 'ASC')
                             ->get('bug_bounty_checklist_templates')
                             ->result();

        $progress_rows = $this->db->get_where('bug_bounty_checklist_progress', array_merge(['user_id' => $this->get_user_id()], (array)['bug_bounty_program_id' => (int) $program_id]))
                                  ->result();

        $checked_map = [];
        foreach ($progress_rows as $pr) {
            $checked_map[$pr->checklist_template_id] = (bool) $pr->is_checked;
        }

        foreach ($templates as &$t) {
            $t->is_checked = isset($checked_map[$t->id]) ? $checked_map[$t->id] : false;
        }

        return $templates;
    }

    /**
     * Toggle checklist progress entry for a program
     * @param int $program_id
     * @param int $template_id
     * @param bool $is_checked
     * @return bool
     */
    public function toggle_checklist_progress($program_id, $template_id, $is_checked)
    {
        $existing = $this->db->get_where('bug_bounty_checklist_progress', array_merge(['user_id' => $this->get_user_id()], (array)[
            'bug_bounty_program_id' => (int) $program_id,
            'checklist_template_id' => (int) $template_id,
        ]))->row();

        $checked_val = $is_checked ? 1 : 0;
        $checked_at  = $is_checked ? date('Y-m-d H:i:s') : NULL;

        if ($existing) {
            $this->db->where('id', $existing->id);
            $result = $this->db->update('bug_bounty_checklist_progress', [
                'is_checked' => $checked_val,
                'checked_at' => $checked_at,
            ]);
        } else {
            $result = $this->db->insert('bug_bounty_checklist_progress', [
                'bug_bounty_program_id' => (int) $program_id,
                'checklist_template_id' => (int) $template_id,
                'is_checked'            => $checked_val,
                'checked_at'            => $checked_at,
            ]);
        }

        if ($result) {
            $status_str = $is_checked ? "checked" : "unchecked";
            $this->log_action("Checklist item [Template {$template_id}] {$status_str} for Program [ID {$program_id}]");
        }

        $total_templates = (int) $this->db->count_all_results('bug_bounty_checklist_templates');
        $checked_count   = (int) $this->db->where('bug_bounty_program_id', (int) $program_id)
                                         ->where('is_checked', 1)
                                         ->count_all_results('bug_bounty_checklist_progress');
        $progress_percent = ($total_templates > 0) ? (int) round(($checked_count / $total_templates) * 100) : 0;

        return [
            'success'          => (bool) $result,
            'checked_count'    => $checked_count,
            'total_templates'  => $total_templates,
            'progress_percent' => $progress_percent,
        ];
    }

    /**
     * Get learning milestones (weeks & months)
     * @param string|null $period_type ('week' or 'month')
     * @return array
     */
    public function get_learning_milestones($period_type = null)
    {
        if ($period_type && in_array($period_type, ['week', 'month'], true)) {
            $this->db->where('period_type', $period_type);
        }
        $this->db->order_by('period_type', 'DESC'); // 'week' first, then 'month'
        $this->db->order_by('period_number', 'ASC');
        return $this->db->where('user_id', $this->get_user_id())->get('bug_bounty_learning_milestones')->result();
    }

    /**
     * Toggle learning milestone completion
     * @param int $id
     * @param bool $completed
     * @return bool
     */
    public function toggle_learning_milestone($id, $completed)
    {
        $ms = $this->db->get_where('bug_bounty_learning_milestones', array_merge(['user_id' => $this->get_user_id()], (array)['id' => (int) $id]))->row();
        if (!$ms) return false;

        $comp_val = $completed ? 1 : 0;
        $comp_at  = $completed ? date('Y-m-d H:i:s') : NULL;

        $this->db->where('id', (int) $id);
        $result = $this->db->update('bug_bounty_learning_milestones', [
            'completed'    => $comp_val,
            'completed_at' => $comp_at,
        ]);

        if ($result) {
            $status_str = $completed ? "completed" : "uncompleted";
            $this->log_action("Learning Milestone '{$ms->title}' marked as {$status_str}");
        }

        return $result;
    }

    /**
     * Get real-time exchange rate: how many USD = 1 unit of $currency
     * Fetches from open.er-api.com daily and caches to exchange_rates_cache table.
     * Falls back to hardcoded rates if API unreachable.
     *
     * @param string $currency e.g. 'EUR', 'IDR', 'GBP'
     * @return float  rate_to_usd  (e.g. EUR: ~1.15, IDR: ~0.000055)
     */
    public function get_exchange_rate_to_usd($currency)
    {
        $currency = strtoupper(trim($currency));
        if ($currency === 'USD') return 1.0;

        // Fallback rates (used if API and DB both unavailable)
        $fallback = [
            'EUR' => 1.08,
            'GBP' => 1.28,
            'IDR' => 1 / 16000,
        ];

        // Try DB cache first (valid if fetched within last 24 hours)
        $cached = $this->db
            ->where('currency', $currency)
            ->where('fetched_at >', date('Y-m-d H:i:s', strtotime('-24 hours')))
            ->get('exchange_rates_cache')
            ->row();

        if ($cached) {
            return (float) $cached->rate_to_usd;
        }

        // Fetch from API
        $url     = 'https://open.er-api.com/v6/latest/USD';
        $context = stream_context_create(['http' => ['timeout' => 5]]);
        $raw     = @file_get_contents($url, false, $context);

        if ($raw) {
            $data = json_decode($raw, true);
            if (isset($data['result']) && $data['result'] === 'success' && isset($data['rates'])) {
                $rates = $data['rates'];
                $now   = date('Y-m-d H:i:s');

                // Upsert cached rates for our supported currencies
                foreach (['EUR', 'GBP', 'IDR'] as $cur) {
                    if (!isset($rates[$cur])) continue;
                    // API gives units of $cur per 1 USD, so rate_to_usd = 1 / $rates[$cur]
                    $rate_to_usd = 1 / (float) $rates[$cur];

                    $exists = $this->db->get_where('exchange_rates_cache', ['currency' => $cur])->row();
                    if ($exists) {
                        $this->db->where('currency', $cur)->update('exchange_rates_cache', [
                            'rate_to_usd' => $rate_to_usd,
                            'fetched_at'  => $now,
                        ]);
                    } else {
                        $this->db->insert('exchange_rates_cache', [
                            'currency'    => $cur,
                            'rate_to_usd' => $rate_to_usd,
                            'fetched_at'  => $now,
                        ]);
                    }
                }

                $this->log_action("Exchange rates refreshed from open.er-api.com (USD base)");

                if (isset($rates[$currency]) && $rates[$currency] > 0) {
                    return 1 / (float) $rates[$currency];
                }
            }
        }

        // Final fallback: hardcoded rates
        return $fallback[$currency] ?? 1.0;
    }

    /**
     * Get Bug Bounty KPI metrics calculated on-the-fly from career_logs (AGENTS_V2_ADDENDUM)
     * @return array
     */
    public function get_bug_bounty_kpi()
    {
        $logs = $this->db->where('log_type', 'bug_bounty')->get('career_logs')->result();

        $total_submitted = count($logs);
        $total_hours     = 0;
        $total_reward_usd = 0;

        $accepted_count  = 0;
        $duplicate_count = 0;
        $rewarded_count  = 0;
        $swag_count      = 0;
        $hof_count       = 0;
        $points_count    = 0;

        $outcomes_count = [
            'pending'     => 0,
            'accepted'    => 0,
            'duplicate'   => 0,
            'informative' => 0,
            'rejected'    => 0,
            'n_a'         => 0,
        ];

        foreach ($logs as $l) {
            $hours = (float) $l->duration_hours;
            $reward = (float) $l->reward_amount;
            $curr   = strtoupper($l->reward_currency ?: 'USD');
            $type   = $l->reward_type ?: 'bounty';

            $total_hours += $hours;

            $oc = $l->outcome ?: 'pending';
            if (isset($outcomes_count[$oc])) {
                $outcomes_count[$oc]++;
            }

            if ($type === 'swag') $swag_count++;
            if ($type === 'hall_of_fame') $hof_count++;
            if ($type === 'points') $points_count++;

            if ($oc === 'accepted') {
                $accepted_count++;

                // Currency conversion to USD using real-time rates (only for ACCEPTED reports)
                $rate       = $this->get_exchange_rate_to_usd($curr); // USD per 1 unit of $curr
                $reward_usd = $reward * $rate;
                $total_reward_usd += $reward_usd;

                if ($reward > 0 || in_array($type, ['swag', 'hall_of_fame', 'points'], true)) {
                    $rewarded_count++;
                }
            } elseif ($oc === 'duplicate') {
                $duplicate_count++;
            }
        }

        $active_programs_count = (int) $this->db->where('user_id', $this->get_user_id())->where('status', 'active')->count_all_results('bug_bounty_programs');
        if ($active_programs_count === 0) {
            $active_programs_count = (int) $this->db->where('user_id', $this->get_user_id())->count_all_results('bug_bounty_programs');
        }

        // On-The-Fly KPI Formulas:
        // 1. Acceptance rate: (accepted / total_submitted) * 100
        $acceptance_rate = ($total_submitted > 0) ? round(($accepted_count / $total_submitted) * 100, 1) : 0;

        // 2. Duplicate rate: (duplicate / total_submitted) * 100
        $duplicate_rate = ($total_submitted > 0) ? round(($duplicate_count / $total_submitted) * 100, 1) : 0;

        // 3. Bounty/Reward rate: (rewarded / accepted) * 100
        $bounty_rate = ($accepted_count > 0) ? round(($rewarded_count / $accepted_count) * 100, 1) : 0;

        // 4. Time per target: total_hours / active_programs_count
        $time_per_target = ($active_programs_count > 0) ? round($total_hours / $active_programs_count, 1) : 0;

        // 5. ROI: total_reward_usd / total_hours ($ / hour)
        $roi = ($total_hours > 0) ? round($total_reward_usd / $total_hours, 2) : 0;

        $has_sufficient_data = ($total_submitted > 0);

        return [
            'total_submitted'       => $total_submitted,
            'accepted_count'        => $accepted_count,
            'duplicate_count'       => $duplicate_count,
            'paid_count'            => $rewarded_count,
            'swag_count'            => $swag_count,
            'hof_count'             => $hof_count,
            'points_count'          => $points_count,
            'total_hours'           => round($total_hours, 1),
            'total_reward'          => round($total_reward_usd, 2),
            'active_programs'       => $active_programs_count,
            'acceptance_rate'       => $acceptance_rate,
            'duplicate_rate'        => $duplicate_rate,
            'bounty_rate'           => $bounty_rate,
            'time_per_target'       => $time_per_target,
            'roi'                   => $roi,
            'outcomes_count'        => $outcomes_count,
            'has_sufficient_data'   => $has_sufficient_data,
        ];
    }

    /**
     * Get comprehensive bug bounty analytics
     * Severity breakdown, status breakdown, hours per severity, etc.
     * @return array
     */
    public function get_bug_bounty_analytics()
    {
        $bugs = $this->db->where('log_type', 'bug_bounty')
                         ->order_by('log_date', 'DESC')
                         ->get('career_logs')
                         ->result();

        $total = count($bugs);
        $total_hours = 0;

        $severity_counts = ['info' => 0, 'low' => 0, 'medium' => 0, 'high' => 0, 'critical' => 0];
        $severity_hours  = ['info' => 0, 'low' => 0, 'medium' => 0, 'high' => 0, 'critical' => 0];
        $status_counts   = ['none' => 0, 'submitted' => 0, 'triaged' => 0, 'resolved' => 0, 'duplicated' => 0];

        foreach ($bugs as $b) {
            $hours = (float) $b->duration_hours;
            $total_hours += $hours;

            $sev = $b->severity ?: 'low';
            if (isset($severity_counts[$sev])) {
                $severity_counts[$sev]++;
                $severity_hours[$sev] += $hours;
            }

            $st = $b->status_vulnerability ?: 'none';
            if (isset($status_counts[$st])) {
                $status_counts[$st]++;
            }
        }

        // Resolution rate
        $resolution_rate = $total > 0 ? round(($status_counts['resolved'] / $total) * 100, 1) : 0;

        return [
            'total'            => $total,
            'total_hours'      => round($total_hours, 1),
            'severity_counts'  => $severity_counts,
            'severity_hours'   => $severity_hours,
            'status_counts'    => $status_counts,
            'resolution_rate'  => $resolution_rate,
        ];
    }

    /**
     * Get monthly bug bounty trend (last 6 months)
     * @return array ['labels' => [...], 'counts' => [...], 'hours' => [...]]
     */
    public function get_bug_bounty_monthly_trend()
    {
        $labels = [];
        $counts = [];
        $hours  = [];

        for ($i = 5; $i >= 0; $i--) {
            $month_start = date('Y-m-01', strtotime("-{$i} months"));
            $month_end   = date('Y-m-t', strtotime("-{$i} months"));
            $label       = date('M Y', strtotime("-{$i} months"));

            $labels[] = $label;

            $result = $this->db->select('COUNT(*) as cnt, COALESCE(SUM(duration_hours), 0) as hrs')
                               ->where('log_type', 'bug_bounty')
                               ->where('log_date >=', $month_start)
                               ->where('log_date <=', $month_end)
                               ->get('career_logs')
                               ->row();

            $counts[] = (int) ($result->cnt ?? 0);
            $hours[]  = round((float) ($result->hrs ?? 0), 1);
        }

        return [
            'labels' => $labels,
            'counts' => $counts,
            'hours'  => $hours,
        ];
    }

    // ================================================================
    // CERTIFICATIONS & LEARNING (V2)
    // ================================================================

    /**
     * Get all certifications with optional status filter
     * @param string|null $status
     * @return array
     */
    public function get_certifications($status = null)
    {
        if ($status && in_array($status, ['planned', 'in_progress', 'completed', 'expired'], true)) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('updated_at', 'DESC');
        return $this->db->where('user_id', $this->get_user_id())->get('certifications')->result();
    }

    /**
     * Get a single certification by ID
     * @param int $id
     * @return object|null
     */
    public function get_certification($id)
    {
        return $this->db->get_where('certifications', array_merge(['user_id' => $this->get_user_id()], (array)['id' => (int) $id]))->row();
    }

    /**
     * Add a new certification
     * @param array $data
     * @return bool
     */
    public function add_certification($data)
    {
        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('certifications', $data);
        if ($result) {
            $this->log_action("Certification created: '{$data['title']}' ({$data['category']})");
        }
        return $result;
    }

    /**
     * Update an existing certification
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_certification($id, $data)
    {
        $this->db->where('id', (int) $id);
        $result = $this->db->update('certifications', $data);
        if ($result) {
            $title = $data['title'] ?? "ID {$id}";
            $this->log_action("Certification [ID {$id}] updated: '{$title}'");
        }
        return $result;
    }

    /**
     * Delete a certification
     * @param int $id
     * @return bool
     */
    public function delete_certification($id)
    {
        $row = $this->db->get_where('certifications', ['user_id' => $this->get_user_id(), 'id' => (int) $id])->row();
        if (!$row) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', (int) $id);
        $result = $this->db->delete('certifications');

        if ($result) {
            $this->log_action("Certification deleted [ID {$id}]: {$row->cert_name}");
        }
        return $result;
    }

    /**
     * Get certification summary statistics
     * @return array
     */
    public function get_certification_summary()
    {
        $all = $this->db->where('user_id', $this->get_user_id())->get('certifications')->result();

        $total = count($all);
        $completed   = 0;
        $in_progress = 0;
        $planned     = 0;
        $expired     = 0;
        $total_hours = 0;

        foreach ($all as $cert) {
            $total_hours += (float) $cert->duration_hours;
            switch ($cert->status) {
                case 'completed':   $completed++;   break;
                case 'in_progress': $in_progress++; break;
                case 'planned':     $planned++;     break;
                case 'expired':     $expired++;     break;
            }
        }

        return [
            'total'       => $total,
            'completed'   => $completed,
            'in_progress' => $in_progress,
            'planned'     => $planned,
            'expired'     => $expired,
            'total_hours' => round($total_hours, 1),
        ];
    }

    // ================================================================
    // GITHUB ACTIVITY SUMMARY (V2 — API Ready)
    // ================================================================

    /**
     * Get GitHub activity summary from career_logs
     * @return array
     */
    public function get_github_summary()
    {
        $commits = $this->db->where('log_type', 'github_commit')
                            ->order_by('log_date', 'DESC')
                            ->get('career_logs')
                            ->result();

        $total       = count($commits);
        $total_hours = 0;
        $repos       = [];

        foreach ($commits as $c) {
            $total_hours += (float) $c->duration_hours;
            if (!empty($c->github_repo)) {
                $repos[$c->github_repo] = true;
            }
        }

        return [
            'total_commits' => $total,
            'total_hours'   => round($total_hours, 1),
            'unique_repos'  => count($repos),
            'recent'        => array_slice($commits, 0, 5),
        ];
    }
}
