<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get user settings (single-row table)
     * @return object
     */
    public function get_settings()
    {
        $user_id  = $this->get_user_id();
        $settings = $this->db->get_where('user_settings', ['user_id' => $user_id])->row();
        if (!$settings) {
            $this->db->insert('user_settings', [
                'user_id'          => $user_id,
                'theme_preference' => 'night',
            ]);
            $settings = $this->db->get_where('user_settings', ['user_id' => $user_id])->row();
        }
        return $settings;
    }

    /**
     * Update theme preference
     * @param string $theme ('night'|'light')
     * @return bool
     */
    public function set_theme($theme)
    {
        if (!in_array($theme, ['night', 'light'], true)) {
            return false;
        }

        $this->get_settings(); // ensure row exists

        $this->db->where('user_id', $this->get_user_id());
        $result = $this->db->update('user_settings', ['theme_preference' => $theme]);

        if ($result) {
            $this->log_action("Theme changed to '{$theme}'");
        }

        return $result;
    }

    /**
     * Get system audit logs with limit
     * @param int $limit
     * @return array
     */
    public function get_system_logs($limit = 100)
    {
        return $this->db
            ->where('user_id', $this->get_user_id())
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get('system_logs')
            ->result();
    }

    /**
     * Clear all system logs
     * @return bool
     */
    public function clear_system_logs()
    {
        $user_id = $this->get_user_id();
        $count   = (int) $this->db->where('user_id', $user_id)->count_all_results('system_logs');
        $result  = $this->db->where('user_id', $user_id)->delete('system_logs');
        if ($result) {
            $this->log_action("Cleared {$count} system log entries.");
        }
        return $result;
    }

    // ============================================================
    // ALIGNMENT WEIGHTS (V2)
    // Single-row overwrite pattern — identical to user_settings
    // ============================================================

    /**
     * Get active alignment weights row (ensure row id=1 exists)
     * @return object
     */
    public function get_alignment_weights()
    {
        $row = $this->db->get_where('alignment_weights', ['id' => 1])->row();
        if (!$row) {
            // Safety: insert default if somehow missing
            $this->db->insert('alignment_weights', [
                'id'                => 1,
                'label'             => 'Default V2 (PRD v1.1.0)',
                'weight_academic'   => 0.400,
                'weight_career'     => 0.300,
                'weight_reputation' => 0.200,
                'weight_energy'     => 0.100,
                'is_active'         => 1,
            ]);
            $row = $this->db->get_where('alignment_weights', ['id' => 1])->row();
        }
        return $row;
    }

    /**
     * Overwrite alignment weights (single-row update)
     * Total weights MUST equal 1.000 — validated in controller before calling.
     * @param array $data Keys: label, weight_academic, weight_career, weight_reputation, weight_energy
     * @return bool
     */
    public function update_alignment_weights(array $data)
    {
        $this->get_alignment_weights(); // ensure row exists

        $update = [
            'label'             => $data['label']             ?? 'Custom',
            'weight_academic'   => (float) $data['weight_academic'],
            'weight_career'     => (float) $data['weight_career'],
            'weight_reputation' => (float) $data['weight_reputation'],
            'weight_energy'     => (float) $data['weight_energy'],
        ];

        $this->db->where('id', 1);
        $result = $this->db->update('alignment_weights', $update);

        if ($result) {
            $this->log_action(sprintf(
                "Alignment weights updated: Academic=%.3f, Career=%.3f, Reputation=%.3f, Energy=%.3f (Label: %s)",
                $update['weight_academic'],
                $update['weight_career'],
                $update['weight_reputation'],
                $update['weight_energy'],
                $update['label']
            ));
        }

        return $result;
    }

    // ============================================================
    // USER GOALS (V2)
    // Soft-delete via is_active = 0
    // ============================================================

    /**
     * Get active goals, optionally filtered by pillar
     * @param string|null $pillar 'academic'|'career'|'reputation'|'energy'|null
     * @return array
     */
    public function get_goals(?string $pillar = null)
    {
        $this->db->where('user_id', $this->get_user_id())->where('is_active', 1);
        if ($pillar !== null && $pillar !== 'all') {
            $this->db->where('pillar', $pillar);
        }
        return $this->db
            ->order_by('deadline', 'ASC')
            ->order_by('created_at', 'DESC')
            ->get('user_goals')
            ->result();
    }

    /**
     * Count active goals per pillar (for tab badges)
     * @return array  keyed by pillar name
     */
    public function count_goals_by_pillar()
    {
        $rows = $this->db
            ->select('pillar, COUNT(*) as total')
            ->where('user_id', $this->get_user_id())
            ->where('is_active', 1)
            ->group_by('pillar')
            ->get('user_goals')
            ->result();

        $counts = ['academic' => 0, 'career' => 0, 'reputation' => 0, 'energy' => 0, 'all' => 0];
        foreach ($rows as $r) {
            $counts[$r->pillar] = (int) $r->total;
            $counts['all'] += (int) $r->total;
        }
        return $counts;
    }

    /**
     * Get single goal by id
     * @param int $id
     * @return object|null
     */
    public function get_goal_by_id(int $id)
    {
        return $this->db->get_where('user_goals', array_merge(['user_id' => $this->get_user_id()], (array)['id' => $id, 'is_active' => 1]))->row();
    }

    /**
     * Create a new goal
     * @param array $data
     * @return int|false  Inserted ID or false on failure
     */
    public function create_goal(array $data)
    {
        $insert = [
            'pillar'           => $data['pillar'],
            'goal_title'       => trim($data['goal_title']),
            'goal_description' => trim($data['goal_description'] ?? ''),
            'target_value'     => isset($data['target_value']) && $data['target_value'] !== '' ? (float) $data['target_value'] : null,
            'target_unit'      => trim($data['target_unit'] ?? ''),
            'deadline'         => !empty($data['deadline']) ? $data['deadline'] : null,
            'is_achieved'      => 0,
            'is_active'        => 1,
        ];

        $result = ($insert['user_id'] = $this->get_user_id()) && $this->db->insert('user_goals', $insert);
        if ($result) {
            $new_id = $this->db->insert_id();
            $this->log_action("Goal created [ID:{$new_id}] Pillar:{$insert['pillar']} — \"{$insert['goal_title']}\"");
            return $new_id;
        }
        return false;
    }

    /**
     * Update an existing goal
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update_goal(int $id, array $data)
    {
        $update = [
            'pillar'           => $data['pillar'],
            'goal_title'       => trim($data['goal_title']),
            'goal_description' => trim($data['goal_description'] ?? ''),
            'target_value'     => isset($data['target_value']) && $data['target_value'] !== '' ? (float) $data['target_value'] : null,
            'target_unit'      => trim($data['target_unit'] ?? ''),
            'deadline'         => !empty($data['deadline']) ? $data['deadline'] : null,
        ];

        $this->db->where('id', $id)->where('is_active', 1);
        $result = $this->db->update('user_goals', $update);

        if ($result) {
            $this->log_action("Goal updated [ID:{$id}] — \"{$update['goal_title']}\"");
        }
        return $result;
    }

    /**
     * Soft-delete a goal (is_active = 0)
     * AGENTS.md #3: safe delete — never hard-delete user goals
     * @param int $id
     * @return bool
     */
    public function delete_goal(int $id)
    {
        $goal = $this->get_goal_by_id($id);
        if (!$goal) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $id);
        $result = $this->db->update('user_goals', ['is_active' => 0]);

        if ($result) {
            $this->log_action("Goal soft-deleted [ID:{$id}] — \"{$goal->goal_title}\"");
        }
        return $result;
    }

    /**
     * Toggle is_achieved status on a goal
     * @param int $id
     * @return bool
     */
    public function toggle_goal_achieved(int $id)
    {
        $goal = $this->get_goal_by_id($id);
        if (!$goal) return false;

        $new_state = $goal->is_achieved ? 0 : 1;
        $update = [
            'is_achieved' => $new_state,
            'achieved_at' => $new_state ? date('Y-m-d H:i:s') : null,
        ];

        $this->db->where('id', $id);
        $result = $this->db->update('user_goals', $update);

        if ($result) {
            $status = $new_state ? 'achieved' : 'unachieved';
            $this->log_action("Goal [ID:{$id}] marked as {$status} — \"{$goal->goal_title}\"");
        }
        return $result;
    }
}
