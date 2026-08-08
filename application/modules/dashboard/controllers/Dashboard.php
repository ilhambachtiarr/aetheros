<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('dashboard/Dashboard_model');
    }

    /**
     * Main Dashboard Overview & Growth Compass
     */
    public function index()
    {
        $data['page_title']    = 'Dashboard Utama';
        $data['compass']       = $this->Dashboard_model->get_growth_compass_scores();
        $data['recent_tasks']  = $this->Dashboard_model->get_recent_tasks(6);
        $data['activities']    = $this->Dashboard_model->get_recent_activities(6);
        $data['sks_ipk']       = $this->Dashboard_model->get_sks_ipk_overview();
        $data['burnout_risk']  = $this->Dashboard_model->get_burnout_risk();

        $this->_render('index', $data);
    }

    /**
     * AJAX POST: Quick capture task across 4 pillars
     */
    public function quick_capture()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title    = trim($this->input->post('title', true));
        $category = trim($this->input->post('pillar_category', true));
        $due_date = trim($this->input->post('due_date', true));
        $duration = (float) $this->input->post('duration_hours', true);

        $valid_pillars = ['academic', 'career', 'reputation', 'energy'];
        if (empty($title) || !in_array($category, $valid_pillars, true) || empty($due_date) || $duration <= 0) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status'  => false,
                    'message' => 'Judul, Pilar, Tanggal, dan Durasi Jam (min 0.1) wajib diisi.',
                ]));
            return;
        }

        $data = [
            'title'           => $title,
            'pillar_category' => $category,
            'due_date'        => $due_date,
            'duration_hours'  => $duration,
            'status'          => 'todo',
        ];

        $result = $this->db->insert('tasks', $data);
        if ($result) {
            $task_id = $this->db->insert_id();
            $this->log_action("Quick Capture task [ID {$task_id}]: '{$title}' ({$category}, {$duration} jam)");
        }

        $this->output
            ->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Tugas Quick Capture berhasil ditambahkan!' : 'Gagal menambahkan tugas.',
            ]));
    }
}
