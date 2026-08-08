<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Intelligence extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('intelligence/Intelligence_model');
    }

    /**
     * Intelligence Center Main Dashboard View
     */
    public function index()
    {
        $data['page_title'] = 'AI Intelligence & Achievements';
        $data['intel']      = $this->Intelligence_model->get_intelligence_dashboard();

        $this->_render('index', $data);
    }

    /**
     * AJAX POST: Mark notification(s) as read
     */
    public function mark_read()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = $this->input->post('id'); // null or int
        $result = $this->Intelligence_model->mark_notifications_read($id ? (int)$id : null);

        $this->output
            ->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Notifikasi diperbarui.' : 'Gagal memperbarui notifikasi.',
            ]));
    }

    /**
     * AJAX POST: Force recalculate insights and streaks
     */
    public function refresh()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $this->Intelligence_model->recalculate_streaks();
        $this->Intelligence_model->evaluate_achievements();
        $this->Intelligence_model->generate_notifications();
        
        // Clear cache key to force fresh insight generation
        $this->db->where('cache_key', 'dashboard_v2')->delete('insights_cache');
        $insights = $this->Intelligence_model->get_insights();

        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'   => true,
                'message'  => 'Intelligence engine berhasil diperbarui secara real-time!',
                'insights' => $insights,
            ]));
    }
}
