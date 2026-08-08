<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reputation extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('reputation/Reputation_model');
    }

    /**
     * Main Reputation module overview page (V2: loads analytics + certificates)
     */
    public function index()
    {
        $data['page_title']            = 'Pilar Reputasi';
        $data['summary']               = $this->Reputation_model->get_summary();
        $data['logs']                  = $this->Reputation_model->get_logs();
        $data['instagram_analytics']   = $this->Reputation_model->get_instagram_analytics();
        $data['community_analytics']   = $this->Reputation_model->get_community_analytics();
        $data['certificates']          = $this->Reputation_model->get_certificates();
        $data['certificate_summary']   = $this->Reputation_model->get_certificate_summary();

        $this->_render('index', $data);
    }

    /**
     * AJAX POST: Add new reputation log (V2: handles role, beneficiaries, likes, reach, post_url)
     */
    public function add_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title        = trim($this->input->post('title', true));
        $type         = trim($this->input->post('log_type', true));
        $desc         = trim($this->input->post('description', true));
        $role         = trim($this->input->post('role', true));
        $beneficiaries = (int) $this->input->post('beneficiaries_count', true);
        $likes        = (int) $this->input->post('likes_count', true);
        $reach        = (int) $this->input->post('reach_count', true);
        $post_url     = trim($this->input->post('post_url', true));
        $duration     = (float) $this->input->post('duration_hours', true);
        $date         = trim($this->input->post('log_date', true));

        $valid_types = ['community_service', 'instagram_content'];

        if (empty($title) || !in_array($type, $valid_types, true) || empty($date) || $duration <= 0) {
            $this->_json(false, 'Judul, Jenis Log, Tanggal, dan Durasi Jam (min 0.1) wajib diisi.', 400);
            return;
        }

        $data = [
            'title'          => $title,
            'log_type'       => $type,
            'description'    => $desc ?: NULL,
            'role'           => ($type === 'community_service') ? ($role ?: NULL) : NULL,
            'beneficiaries_count' => ($type === 'community_service') ? max(0, $beneficiaries) : 0,
            'likes_count'    => ($type === 'instagram_content') ? max(0, $likes) : 0,
            'reach_count'    => ($type === 'instagram_content') ? max(0, $reach) : 0,
            'post_url'       => $post_url ?: NULL,
            'duration_hours' => $duration,
            'log_date'       => $date,
        ];

        $result = $this->Reputation_model->add_log($data);
        $this->_json($result, $result ? 'Log reputasi berhasil dicatat.' : 'Gagal mencatat log reputasi.');
    }

    /**
     * AJAX POST: Edit existing reputation log (V2: handles role, beneficiaries, likes, reach, post_url)
     */
    public function edit_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id           = (int) $this->input->post('id', true);
        $title        = trim($this->input->post('title', true));
        $type         = trim($this->input->post('log_type', true));
        $desc         = trim($this->input->post('description', true));
        $role         = trim($this->input->post('role', true));
        $beneficiaries = (int) $this->input->post('beneficiaries_count', true);
        $likes        = (int) $this->input->post('likes_count', true);
        $reach        = (int) $this->input->post('reach_count', true);
        $post_url     = trim($this->input->post('post_url', true));
        $duration     = (float) $this->input->post('duration_hours', true);
        $date         = trim($this->input->post('log_date', true));

        $valid_types = ['community_service', 'instagram_content'];

        if ($id < 1 || empty($title) || !in_array($type, $valid_types, true) || empty($date) || $duration <= 0) {
            $this->_json(false, 'Data log reputasi tidak valid.', 400);
            return;
        }

        $data = [
            'title'          => $title,
            'log_type'       => $type,
            'description'    => $desc ?: NULL,
            'role'           => ($type === 'community_service') ? ($role ?: NULL) : NULL,
            'beneficiaries_count' => ($type === 'community_service') ? max(0, $beneficiaries) : 0,
            'likes_count'    => ($type === 'instagram_content') ? max(0, $likes) : 0,
            'reach_count'    => ($type === 'instagram_content') ? max(0, $reach) : 0,
            'post_url'       => $post_url ?: NULL,
            'duration_hours' => $duration,
            'log_date'       => $date,
        ];

        $result = $this->Reputation_model->update_log($id, $data);
        $this->_json($result, $result ? 'Log reputasi berhasil diperbarui.' : 'Gagal memperbarui log reputasi.');
    }

    /**
     * AJAX POST: Delete reputation log
     */
    public function delete_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Reputation_model->delete_log($id);
        $this->_json($result, $result ? 'Log reputasi berhasil dihapus.' : 'Gagal menghapus log reputasi.');
    }

    // ================================================================
    // REPUTATION CERTIFICATE ENDPOINTS (V2)
    // ================================================================

    /**
     * AJAX POST: Add reputation certificate
     */
    public function add_certificate()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title    = trim($this->input->post('title', true));
        $issuer   = trim($this->input->post('issuer', true));
        $category = trim($this->input->post('category', true));
        $issue_dt = trim($this->input->post('issue_date', true));
        $cred_url = trim($this->input->post('credential_url', true));
        $notes    = trim($this->input->post('notes', true));

        $valid_categories = ['speaker', 'volunteer', 'organizer', 'award', 'community'];

        if (empty($title) || !in_array($category, $valid_categories, true)) {
            $this->_json(false, 'Judul dan Kategori wajib diisi.', 400);
            return;
        }

        $data = [
            'title'          => $title,
            'issuer'         => $issuer ?: NULL,
            'category'       => $category,
            'issue_date'     => $issue_dt ?: NULL,
            'credential_url' => $cred_url ?: NULL,
            'notes'          => $notes ?: NULL,
        ];

        $result = $this->Reputation_model->add_certificate($data);
        $this->_json($result, $result ? 'Sertifikat reputasi berhasil ditambahkan.' : 'Gagal menambahkan sertifikat.');
    }

    /**
     * AJAX POST: Edit reputation certificate
     */
    public function edit_certificate()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id       = (int) $this->input->post('id', true);
        $title    = trim($this->input->post('title', true));
        $issuer   = trim($this->input->post('issuer', true));
        $category = trim($this->input->post('category', true));
        $issue_dt = trim($this->input->post('issue_date', true));
        $cred_url = trim($this->input->post('credential_url', true));
        $notes    = trim($this->input->post('notes', true));

        $valid_categories = ['speaker', 'volunteer', 'organizer', 'award', 'community'];

        if ($id < 1 || empty($title) || !in_array($category, $valid_categories, true)) {
            $this->_json(false, 'Data sertifikat tidak valid.', 400);
            return;
        }

        $data = [
            'title'          => $title,
            'issuer'         => $issuer ?: NULL,
            'category'       => $category,
            'issue_date'     => $issue_dt ?: NULL,
            'credential_url' => $cred_url ?: NULL,
            'notes'          => $notes ?: NULL,
        ];

        $result = $this->Reputation_model->update_certificate($id, $data);
        $this->_json($result, $result ? 'Sertifikat reputasi berhasil diperbarui.' : 'Gagal memperbarui sertifikat.');
    }

    /**
     * AJAX POST: Delete reputation certificate
     */
    public function delete_certificate()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Reputation_model->delete_certificate($id);
        $this->_json($result, $result ? 'Sertifikat reputasi berhasil dihapus.' : 'Gagal menghapus sertifikat.');
    }

    /**
     * JSON output helper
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
