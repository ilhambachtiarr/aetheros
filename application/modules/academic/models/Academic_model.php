<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Academic_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ----------------------------------------------------------------
    // GRADE UTILITIES
    // ----------------------------------------------------------------

    /**
     * Convert letter grade to 4.0 grade point
     * @param string|null $grade
     * @return float
     */
    public function convert_grade_to_point($grade)
    {
        if (empty($grade)) return 0.0;
        $grade = strtoupper(trim($grade));
        $scale = [
            'A'  => 4.0,
            'A-' => 3.7,
            'B+' => 3.3,
            'B'  => 3.0,
            'B-' => 2.7,
            'C+' => 2.3,
            'C'  => 2.0,
            'D'  => 1.0,
            'E'  => 0.0,
        ];
        return isset($scale[$grade]) ? $scale[$grade] : 0.0;
    }

    /**
     * Build a human-readable semester name
     * @param object $sem
     * @return string
     */
    protected function _sem_label($sem)
    {
        return 'Semester ' . $sem->semester_number . ' (' . $sem->academic_year . ')';
    }

    // ----------------------------------------------------------------
    // SEMESTER & COURSE QUERIES
    // ----------------------------------------------------------------

    /**
     * Get all 8 semesters ordered by number
     * @return array
     */
    public function get_semesters()
    {
        $rows = $this->db->order_by('semester_number', 'ASC')->get('semesters')->result();
        foreach ($rows as &$sem) {
            $sem->name = $this->_sem_label($sem);
        }
        return $rows;
    }

    /**
     * Get semesters with nested courses, IPS, Projected IPS, and SKS totals
     * @return array
     */
    public function get_semesters_with_courses()
    {
        $semesters = $this->get_semesters();
        $all_courses = $this->db
            ->order_by('course_code', 'ASC')
            ->get('courses')
            ->result();

        // Index courses by semester_id
        $by_sem = [];
        foreach ($all_courses as $c) {
            $by_sem[$c->semester_id][] = $c;
        }

        foreach ($semesters as &$sem) {
            $sem->courses             = isset($by_sem[$sem->id]) ? $by_sem[$sem->id] : [];
            $total_sks                = 0;
            $graded_sks               = 0;
            $total_actual_points      = 0;
            $total_projected_points   = 0;

            foreach ($sem->courses as $c) {
                $sks = (int) $c->sks;
                $total_sks += $sks;
                if (!empty($c->final_grade)) {
                    $pts = ($sks * $this->convert_grade_to_point($c->final_grade));
                    $total_actual_points    += $pts;
                    $total_projected_points += $pts;
                    $graded_sks             += $sks;
                } else {
                    $t_grade = !empty($c->target_grade) ? $c->target_grade : 'A';
                    $total_projected_points += ($sks * $this->convert_grade_to_point($t_grade));
                }
            }

            $sem->total_sks     = $total_sks;
            $sem->graded_sks    = $graded_sks;
            $sem->ips           = ($graded_sks > 0) ? round($total_actual_points / $graded_sks, 2) : null;
            $sem->projected_ips = ($total_sks > 0) ? round($total_projected_points / $total_sks, 2) : null;
        }

        return $semesters;
    }

    /**
     * Calculate cumulative GPA (IPK), Projected IPK, and SKS summary breakdown
     * @return array
     */
    public function get_gpa_summary()
    {
        $courses = $this->db->where('user_id', $this->get_user_id())->get('courses')->result();

        $graded_sks             = 0;
        $total_actual_points    = 0;
        $total_projected_points = 0;
        $total_sks              = 0;

        foreach ($courses as $c) {
            $sks = (int) $c->sks;
            $total_sks += $sks;
            if (!empty($c->final_grade)) {
                $pts = ($sks * $this->convert_grade_to_point($c->final_grade));
                $total_actual_points    += $pts;
                $total_projected_points += $pts;
                $graded_sks             += $sks;
            } else {
                $t_grade = !empty($c->target_grade) ? $c->target_grade : 'A';
                $total_projected_points += ($sks * $this->convert_grade_to_point($t_grade));
            }
        }

        // Pick up stored ipk from completed semesters if no graded courses exist yet
        $sem_row = $this->db
            ->select('AVG(ipk_semester) as avg_ipk, SUM(sks_target) as total_target_sks')
            ->where('status', 'completed')
            ->get('semesters')
            ->row();

        $stored_ipk = ($sem_row && $sem_row->avg_ipk) ? round($sem_row->avg_ipk, 2) : null;
        $actual_gpa = ($graded_sks > 0) ? round($total_actual_points / $graded_sks, 2) : ($stored_ipk ?: 0.00);

        // Projected Cumulative IPK calculation
        $projected_gpa = ($total_sks > 0) ? round($total_projected_points / $total_sks, 2) : $actual_gpa;

        // SKS Status Breakdown
        $sem_breakdown = $this->db
            ->select('status, SUM(sks_target) as total_sks')
            ->group_by('status')
            ->get('semesters')
            ->result();

        $sks_by_status = ['completed' => 0, 'active' => 0, 'planned' => 0];
        foreach ($sem_breakdown as $sb) {
            $sks_by_status[$sb->status] = (int) $sb->total_sks;
        }

        return [
            'cumulative_gpa'   => $actual_gpa,
            'projected_gpa'    => $projected_gpa,
            'stored_ipk'       => $stored_ipk,
            'target_gpa'       => 3.90,
            'graded_sks'       => $graded_sks,
            'total_sks'        => $total_sks,
            'completed_sks'    => $sks_by_status['completed'],
            'active_sks'       => $sks_by_status['active'],
            'planned_sks'      => $sks_by_status['planned'],
            'target_total_sks' => 144,
        ];
    }

    // ----------------------------------------------------------------
    // UTS / UAS COUNTDOWN & EXAM DATES
    // ----------------------------------------------------------------

    /**
     * Get exam countdown info for the active semester
     * @return array
     */
    public function get_active_semester_exam_countdown()
    {
        $sem = $this->db->get_where('semesters', array_merge(['user_id' => $this->get_user_id()], (array)['status' => 'active']))->row();
        if (!$sem) {
            // Fallback to first planned or semester 3
            $sem = $this->db->get_where('semesters', array_merge(['user_id' => $this->get_user_id()], (array)['semester_number' => 3]))->row();
        }

        if (!$sem) {
            return [
                'semester_id'     => null,
                'semester_number' => 3,
                'uts_date'        => null,
                'uas_date'        => null,
                'uts_days'        => null,
                'uas_days'        => null,
            ];
        }

        $now = time();
        $uts_days = !empty($sem->uts_date) ? (int) ceil((strtotime($sem->uts_date) - $now) / 86400) : null;
        $uas_days = !empty($sem->uas_date) ? (int) ceil((strtotime($sem->uas_date) - $now) / 86400) : null;

        return [
            'semester_id'     => (int) $sem->id,
            'semester_number' => (int) $sem->semester_number,
            'academic_year'   => $sem->academic_year,
            'uts_date'        => $sem->uts_date,
            'uas_date'        => $sem->uas_date,
            'uts_days'        => $uts_days,
            'uas_days'        => $uas_days,
        ];
    }

    /**
     * Update UTS/UAS exam dates for a semester
     * @param int $semester_id
     * @param string|null $uts_date
     * @param string|null $uas_date
     * @return bool
     */
    public function update_exam_dates($semester_id, $uts_date, $uas_date)
    {
        $sem = $this->db->get_where('semesters', array_merge(['user_id' => $this->get_user_id()], (array)['id' => $semester_id]))->row();
        if (!$sem) return false;

        $update = [
            'uts_date' => !empty($uts_date) ? $uts_date : null,
            'uas_date' => !empty($uas_date) ? $uas_date : null,
        ];

        $this->db->where('id', $semester_id);
        $result = $this->db->update('semesters', $update);

        if ($result) {
            $this->log_action("Semester {$sem->semester_number} exam dates updated: UTS={$uts_date}, UAS={$uas_date}");
        }

        return $result;
    }

    // ----------------------------------------------------------------
    // ACADEMIC NOTIFICATIONS (INTELLIGENCE DEPENDENCY)
    // ----------------------------------------------------------------

    /**
     * Fetch in-app notifications for academic pillar
     * @param int $limit
     * @return array
     */
    public function get_academic_notifications($limit = 5)
    {
        if (!$this->db->table_exists('notifications')) {
            return [];
        }

        return $this->db
            ->group_start()
                ->where('pillar', 'academic')
                ->or_where('pillar', 'global')
            ->group_end()
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get('notifications')
            ->result();
    }

    // ----------------------------------------------------------------
    // CPL TRACKING
    // ----------------------------------------------------------------

    /**
     * Get CPL Tracking row
     * @return object|null
     */
    public function get_cpl_tracking()
    {
        return $this->db->get_where('cpl_tracking', ['user_id' => $this->get_user_id()])->row();
    }

    /**
     * Update CPL target and current scores
     * @param float $target_score
     * @param float $current_score
     * @return bool
     */
    public function update_cpl_tracking($target_score, $current_score)
    {
        $data = [
            'target_score'  => (float) $target_score,
            'current_score' => (float) $current_score,
        ];
        $existing = $this->get_cpl_tracking();
        if ($existing) {
            $this->db->where('user_id', $this->get_user_id());
            $result = $this->db->update('cpl_tracking', $data);
        } else {
            $data['cpl_code']    = 'KK1';
            $data['description'] = 'Pemrograman Web/Mobile';
            $data['user_id']     = $this->get_user_id();
            $result              = $this->db->insert('cpl_tracking', $data);
        }
        if ($result) {
            $this->log_action("CPL KK1 updated: Target {$target_score}%, Current {$current_score}%");
        }
        return $result;
    }

    // ----------------------------------------------------------------
    // COURSE CRUD
    // ----------------------------------------------------------------

    /**
     * Add a new course
     * @param array $data
     * @return bool
     */
    public function add_course($data)
    {
        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('courses', $data);
        if ($result) {
            $this->log_action("Course added: {$data['course_code']} — {$data['course_name']} ({$data['sks']} SKS)");
        }
        return $result;
    }

    /**
     * Update an existing course
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_course($id, $data)
    {
        $this->db->where('id', $id);
        $result = $this->db->update('courses', $data);
        if ($result) {
            $this->log_action("Course updated [ID {$id}]: {$data['course_name']}");
        }
        return $result;
    }

    /**
     * SAFE DELETE COURSE — PRD hard constraint
     * Sets tasks.course_id = NULL for all linked tasks BEFORE deleting the course.
     * @param int $course_id
     * @return bool
     */
    public function delete_course_safe($course_id)
    {
        $course = $this->db->get_where('courses', ['user_id' => $this->get_user_id(), 'id' => $course_id])->row();
        if (!$course) return false;

        // Step 1: Disassociate linked tasks (NEVER cascade delete)
        $linked = $this->db->where('user_id', $this->get_user_id())->where('course_id', $course_id)->count_all_results('tasks');
        $this->db->where('user_id', $this->get_user_id())->where('course_id', $course_id)->update('tasks', ['course_id' => NULL]);

        // Step 2: Delete course row
        $this->db->where('user_id', $this->get_user_id())->where('id', $course_id);
        $result = $this->db->delete('courses');

        if ($result) {
            $this->log_action(
                "Course SAFE DELETED [ID {$course_id}]: {$course->course_code} — {$course->course_name}. "
                . "{$linked} linked task(s) disassociated (course_id set to NULL)."
            );
        }

        return $result;
    }

    // ----------------------------------------------------------------
    // ACADEMIC TASK CRUD
    // ----------------------------------------------------------------

    /**
     * Get all academic tasks with optional course join
     * @return array
     */
    public function get_academic_tasks()
    {
        $this->db->select('tasks.*, courses.course_code, courses.course_name');
        $this->db->from('tasks');
        $this->db->join('courses', 'courses.id = tasks.course_id', 'left');
        $this->db->where('tasks.pillar_category', 'academic');
        $this->db->order_by('tasks.due_date', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Add a new academic task (duration_hours mandatory per PRD)
     * @param array $data
     * @return bool
     */
    public function add_academic_task($data)
    {
        $data['pillar_category'] = 'academic';
        if (empty($data['duration_hours'])) {
            $data['duration_hours'] = 1.0;
        }
        // Normalise status to DB enum values
        if (!in_array($data['status'], ['todo', 'doing', 'done'], true)) {
            $data['status'] = 'todo';
        }

        $result = ($data['user_id'] = $this->get_user_id()) && $this->db->insert('tasks', $data);
        if ($result) {
            $this->log_action("Academic Task added: '{$data['title']}' (Est. {$data['duration_hours']} jam)");
        }
        return $result;
    }

    /**
     * Update task status
     * @param int $task_id
     * @param string $status 'todo'|'doing'|'done'
     * @return bool
     */
    public function update_task_status($task_id, $status)
    {
        $valid = ['todo', 'doing', 'done'];
        if (!in_array($status, $valid, true)) return false;

        $task = $this->db->get_where('tasks', array_merge(['user_id' => $this->get_user_id()], (array)['id' => $task_id]))->row();
        if (!$task) return false;

        $update = ['status' => $status];
        if ($status === 'done') {
            $update['completed_at'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id', $task_id);
        $result = $this->db->update('tasks', $update);

        if ($result) {
            $this->log_action("Academic Task [ID {$task_id}] '{$task->title}' → status '{$status}'");
        }

        return $result;
    }

    /**
     * Delete an academic task
     * @param int $task_id
     * @return bool
     */
    public function delete_task($task_id)
    {
        $task = $this->db->get_where('tasks', ['user_id' => $this->get_user_id(), 'id' => $task_id])->row();
        if (!$task) return false;

        $this->db->where('user_id', $this->get_user_id())->where('id', $task_id);
        $result = $this->db->delete('tasks');

        if ($result) {
            $this->log_action("Academic Task deleted [ID {$task_id}]: '{$task->title}'");
        }

        return $result;
    }
}

