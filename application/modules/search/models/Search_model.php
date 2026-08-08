<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Search_model — Stateless Global Search & Smart Filter Engine.
 * READ-ONLY access across tasks, career_logs, reputation_logs, energy_logs, courses, bug_bounty_programs.
 * Per AGENTS_V2_ADDENDUM: Does NOT write to any table.
 */
class Search_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute global search across all 4 pillars and return consolidated, formatted search results.
     *
     * @param string      $q           Search keyword
     * @param string|null $pillar      Filter by pillar: 'academic'|'career'|'reputation'|'energy'|'all'
     * @param string|null $start_date  Filter by start date (Y-m-d)
     * @param string|null $end_date    Filter by end date (Y-m-d)
     * @param int         $limit       Max items per entity
     * @return array
     */
    public function global_search(string $q = '', ?string $pillar = 'all', ?string $start_date = null, ?string $end_date = null, int $limit = 20)
    {
        $q = trim($q);
        $results = [];

        // 1. TASKS (Academic / All pillars)
        if ($pillar === 'all' || in_array($pillar, ['academic', 'career', 'reputation', 'energy'], true)) {
            $this->db->select("id, title, pillar_category, status, due_date as item_date, duration_hours, 'task' as entity_type");
            if ($q !== '') {
                $this->db->group_start()
                    ->like('title', $q)
                    ->or_like('status', $q)
                    ->group_end();
            }
            if ($pillar !== 'all' && !empty($pillar)) {
                $this->db->where('pillar_category', $pillar);
            }
            if (!empty($start_date)) $this->db->where('due_date >=', $start_date);
            if (!empty($end_date))   $this->db->where('due_date <=', $end_date);

            $tasks = $this->db->order_by('due_date', 'DESC')->limit($limit)->get('tasks')->result();
            foreach ($tasks as $t) {
                $results[] = [
                    'entity_type'  => 'Tugas',
                    'pillar'       => $t->pillar_category,
                    'title'        => $t->title,
                    'meta'         => 'Status: ' . strtoupper($t->status) . ' • ' . $t->duration_hours . ' Jam',
                    'date'         => $t->item_date,
                    'url'          => base_url('academic'),
                    'badge_class'  => 'bg-primary',
                ];
            }
        }

        // 2. CAREER LOGS (Career pillar)
        if ($pillar === 'all' || $pillar === 'career') {
            $this->db->select("id, title, log_type, description, outcome, severity, cwe_id, log_date as item_date, duration_hours, 'career_log' as entity_type");
            if ($q !== '') {
                $this->db->group_start()
                    ->like('title', $q)
                    ->or_like('description', $q)
                    ->or_like('log_type', $q)
                    ->or_like('outcome', $q)
                    ->or_like('cwe_id', $q)
                    ->group_end();
            }
            if (!empty($start_date)) $this->db->where('log_date >=', $start_date);
            if (!empty($end_date))   $this->db->where('log_date <=', $end_date);

            $clogs = $this->db->order_by('log_date', 'DESC')->limit($limit)->get('career_logs')->result();
            foreach ($clogs as $c) {
                $meta_str = 'Tipe: ' . strtoupper(str_replace('_', ' ', $c->log_type));
                if (!empty($c->outcome)) $meta_str .= ' • Outcome: ' . strtoupper($c->outcome);
                if (!empty($c->severity)) $meta_str .= ' • Severity: ' . strtoupper($c->severity);

                $results[] = [
                    'entity_type' => 'Karier Log',
                    'pillar'      => 'career',
                    'title'       => $c->title,
                    'meta'        => $meta_str,
                    'date'        => $c->item_date,
                    'url'         => base_url('career'),
                    'badge_class' => 'bg-success',
                ];
            }
        }

        // 3. REPUTATION LOGS (Reputation pillar)
        if ($pillar === 'all' || $pillar === 'reputation') {
            $this->db->select("id, title, log_type, description, log_date as item_date, duration_hours, 'reputation_log' as entity_type");
            if ($q !== '') {
                $this->db->group_start()
                    ->like('title', $q)
                    ->or_like('description', $q)
                    ->or_like('log_type', $q)
                    ->group_end();
            }
            if (!empty($start_date)) $this->db->where('log_date >=', $start_date);
            if (!empty($end_date))   $this->db->where('log_date <=', $end_date);

            $rlogs = $this->db->order_by('log_date', 'DESC')->limit($limit)->get('reputation_logs')->result();
            foreach ($rlogs as $r) {
                $results[] = [
                    'entity_type' => 'Reputasi Log',
                    'pillar'      => 'reputation',
                    'title'       => $r->title,
                    'meta'        => 'Tipe: ' . strtoupper(str_replace('_', ' ', $r->log_type)) . ' • ' . $r->duration_hours . ' Jam',
                    'date'        => $r->item_date,
                    'url'         => base_url('reputation'),
                    'badge_class' => 'bg-purple',
                ];
            }
        }

        // 4. ENERGY LOGS (Energy pillar)
        if ($pillar === 'all' || $pillar === 'energy') {
            $this->db->select("id, title, log_type, intensity, log_date as item_date, duration_hours, 'energy_log' as entity_type");
            if ($q !== '') {
                $this->db->group_start()
                    ->like('title', $q)
                    ->or_like('log_type', $q)
                    ->or_like('intensity', $q)
                    ->group_end();
            }
            if (!empty($start_date)) $this->db->where('log_date >=', $start_date);
            if (!empty($end_date))   $this->db->where('log_date <=', $end_date);

            $elogs = $this->db->order_by('log_date', 'DESC')->limit($limit)->get('energy_logs')->result();
            foreach ($elogs as $e) {
                $results[] = [
                    'entity_type' => 'Energi Log',
                    'pillar'      => 'energy',
                    'title'       => $e->title,
                    'meta'        => 'Tipe: ' . strtoupper(str_replace('_', ' ', $e->log_type)) . ' • Intensitas: ' . strtoupper($e->intensity),
                    'date'        => $e->item_date,
                    'url'         => base_url('energy'),
                    'badge_class' => 'bg-warning',
                ];
            }
        }

        // 5. COURSES (Academic pillar)
        if (($pillar === 'all' || $pillar === 'academic') && $q !== '') {
            $this->db->select("id, course_code, course_name, lecturer, cpl_target, sks");
            $this->db->group_start()
                ->like('course_code', $q)
                ->or_like('course_name', $q)
                ->or_like('lecturer', $q)
                ->or_like('cpl_target', $q)
                ->group_end();

            $courses = $this->db->where('user_id', $this->get_user_id())->get('courses')->result();
            foreach ($courses as $co) {
                $results[] = [
                    'entity_type' => 'Mata Kuliah',
                    'pillar'      => 'academic',
                    'title'       => "[{$co->course_code}] {$co->course_name}",
                    'meta'        => "{$co->sks} SKS • Dosen: {$co->lecturer} • CPL: {$co->cpl_target}",
                    'date'        => '-',
                    'url'         => base_url('academic'),
                    'badge_class' => 'bg-primary',
                ];
            }
        }

        // Sort merged results by date descending
        usort($results, fn($a, $b) => strcmp($b['date'], $a['date']));

        return $results;
    }
}
