<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Academic extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('academic/Academic_model');
    }

    /**
     * Main Academic overview page
     */
    public function index()
    {
        $data['page_title']     = 'Pilar Akademik';
        $data['gpa_summary']    = $this->Academic_model->get_gpa_summary();
        $data['semesters']      = $this->Academic_model->get_semesters_with_courses();
        $data['cpl']            = $this->Academic_model->get_cpl_tracking();
        $data['tasks']          = $this->Academic_model->get_academic_tasks();
        $data['exam_countdown'] = $this->Academic_model->get_active_semester_exam_countdown();
        $data['notifications']  = $this->Academic_model->get_academic_notifications(5);

        $this->_render('index', $data);
    }

    // ----------------------------------------------------------------
    // EXAM DATES & COUNTDOWN
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Update UTS and UAS exam dates for a semester
     */
    public function update_exam_dates()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $sem_id   = (int) $this->input->post('semester_id', true);
        $uts_date = trim($this->input->post('uts_date', true));
        $uas_date = trim($this->input->post('uas_date', true));

        if ($sem_id < 1) {
            $this->_json(false, 'Semester ID tidak valid.', 400); return;
        }

        $result = $this->Academic_model->update_exam_dates($sem_id, $uts_date, $uas_date);
        $this->_json($result, $result ? 'Tanggal ujian UTS/UAS berhasil diperbarui.' : 'Gagal memperbarui tanggal ujian.');
    }

    // ----------------------------------------------------------------
    // COURSE CRUD
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Add new course
     */
    public function add_course()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $sem_id   = (int)   $this->input->post('semester_id', true);
        $code     = trim(   $this->input->post('course_code',  true));
        $name     = trim(   $this->input->post('course_name',  true));
        $sks      = (int)   $this->input->post('sks',          true);
        $lecturer = trim(   $this->input->post('lecturer',     true));
        $t_grade  = strtoupper(trim($this->input->post('target_grade', true) ?: 'A'));
        $f_grade  = strtoupper(trim($this->input->post('final_grade',  true)));
        $cpl_t    = trim(   $this->input->post('cpl_target',   true) ?: 'KK1');

        if (empty($code) || empty($name) || $sks < 1 || $sem_id < 1) {
            $this->_json(false, 'Kode MK, Nama MK, SKS, dan Semester wajib diisi.', 400);
            return;
        }

        $data = [
            'semester_id'  => $sem_id,
            'course_code'  => $code,
            'course_name'  => $name,
            'sks'          => $sks,
            'lecturer'     => $lecturer,
            'target_grade' => $t_grade,
            'final_grade'  => !empty($f_grade) ? $f_grade : NULL,
            'cpl_target'   => $cpl_t,
        ];

        $result = $this->Academic_model->add_course($data);
        $this->_json($result, $result ? 'Mata kuliah berhasil ditambahkan.' : 'Gagal menambahkan mata kuliah.');
    }

    /**
     * AJAX POST: Edit existing course
     */
    public function edit_course()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id       = (int)   $this->input->post('id',           true);
        $sem_id   = (int)   $this->input->post('semester_id',  true);
        $code     = trim(   $this->input->post('course_code',  true));
        $name     = trim(   $this->input->post('course_name',  true));
        $sks      = (int)   $this->input->post('sks',          true);
        $lecturer = trim(   $this->input->post('lecturer',     true));
        $t_grade  = strtoupper(trim($this->input->post('target_grade', true) ?: 'A'));
        $f_grade  = strtoupper(trim($this->input->post('final_grade',  true)));
        $cpl_t    = trim(   $this->input->post('cpl_target',   true) ?: 'KK1');

        if ($id < 1 || empty($code) || empty($name) || $sks < 1 || $sem_id < 1) {
            $this->_json(false, 'Data tidak valid.', 400);
            return;
        }

        $data = [
            'semester_id'  => $sem_id,
            'course_code'  => $code,
            'course_name'  => $name,
            'sks'          => $sks,
            'lecturer'     => $lecturer,
            'target_grade' => $t_grade,
            'final_grade'  => !empty($f_grade) ? $f_grade : NULL,
            'cpl_target'   => $cpl_t,
        ];

        $result = $this->Academic_model->update_course($id, $data);
        $this->_json($result, $result ? 'Mata kuliah berhasil diperbarui.' : 'Gagal memperbarui.');
    }

    /**
     * AJAX POST: Safe delete course (sets tasks.course_id = NULL first)
     */
    public function delete_course()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('course_id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Academic_model->delete_course_safe($id);
        $this->_json($result, $result
            ? 'Mata kuliah dihapus. Tugas terkait diamankan (course_id → NULL).'
            : 'Gagal menghapus mata kuliah.'
        );
    }

    // ----------------------------------------------------------------
    // TASK CRUD
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Add academic task
     */
    public function add_task()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title     = trim($this->input->post('title',          true));
        $due_date  =      $this->input->post('due_date',       true);
        $duration  = (float) $this->input->post('duration_hours', true);
        $course_id = (int)   $this->input->post('course_id',   true);

        if (empty($title) || empty($due_date) || $duration <= 0) {
            $this->_json(false, 'Judul, Deadline, dan Durasi Jam wajib diisi.', 400);
            return;
        }

        $data = [
            'title'          => $title,
            'due_date'       => $due_date,
            'duration_hours' => $duration,
            'course_id'      => ($course_id > 0) ? $course_id : NULL,
            'status'         => 'todo',
        ];

        $result = $this->Academic_model->add_academic_task($data);
        $this->_json($result, $result ? 'Tugas akademik berhasil ditambahkan.' : 'Gagal menambahkan tugas.');
    }

    /**
     * AJAX POST: Update task status (todo|doing|done)
     */
    public function update_task_status()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $task_id = (int) $this->input->post('task_id', true);
        $status  =       $this->input->post('status',  true);

        $result = $this->Academic_model->update_task_status($task_id, $status);
        $this->_json($result, $result ? "Status tugas diperbarui ke '{$status}'." : 'Gagal memperbarui status.');
    }

    /**
     * AJAX POST: Delete academic task
     */
    public function delete_task()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $task_id = (int) $this->input->post('task_id', true);
        $result  = $this->Academic_model->delete_task($task_id);
        $this->_json($result, $result ? 'Tugas berhasil dihapus.' : 'Gagal menghapus tugas.');
    }

    // ----------------------------------------------------------------
    // CPL TRACKING
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Update CPL KK1 scores
     */
    public function update_cpl()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $target  = (float) $this->input->post('target_score',  true);
        $current = (float) $this->input->post('current_score', true);

        $result = $this->Academic_model->update_cpl_tracking($target, $current);
        $this->_json($result, $result ? 'CPL KK1 berhasil diperbarui.' : 'Gagal memperbarui CPL.');
    }

    // ----------------------------------------------------------------
    // HELPER
    // ----------------------------------------------------------------

    /**
     * Output JSON response
     */
    private function _json($status, $message, $http_code = 200)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($http_code)
            ->set_output(json_encode([
                'status'  => (bool) $status,
                'message' => $message,
            ]));
    }
}
