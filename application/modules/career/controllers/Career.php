<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('career/Career_model');
    }

    /**
     * Main Career module overview page (V2: loads analytics, certifications, Bug Bounty Framework)
     */
    public function index()
    {
        $data['page_title']               = 'Pilar Karier';
        $data['summary']                  = $this->Career_model->get_summary();
        $data['logs']                     = $this->Career_model->get_logs();
        $data['bug_bounty_analytics']     = $this->Career_model->get_bug_bounty_analytics();
        $data['bug_bounty_trend']         = $this->Career_model->get_bug_bounty_monthly_trend();
        $data['bug_bounty_kpi']           = $this->Career_model->get_bug_bounty_kpi();
        $data['bug_bounty_programs']      = $this->Career_model->get_bug_bounty_programs();
        $data['learning_milestones']      = $this->Career_model->get_learning_milestones();
        $data['vulnerability_categories'] = $this->Career_model->get_vulnerability_categories();
        $data['certifications']           = $this->Career_model->get_certifications();
        $data['certification_summary']    = $this->Career_model->get_certification_summary();
        $data['github_summary']           = $this->Career_model->get_github_summary();

        // Exchange rate cache info for UI badge (populated by get_bug_bounty_kpi on first ACCEPTED log)
        $data['exchange_rate_cache_info'] = $this->Career_model->db
            ->order_by('fetched_at', 'DESC')
            ->limit(1)
            ->get('exchange_rates_cache')->row();

        $this->_render('index', $data);
    }

    /**
     * AJAX POST: Add new career log (V2: handles severity, GitHub fields, Bug Bounty fields)
     */
    public function add_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title    = trim($this->input->post('title', true));
        $type     = trim($this->input->post('log_type', true));
        $desc     = trim($this->input->post('description', true));
        $vuln     = trim($this->input->post('status_vulnerability', true));
        $severity = trim($this->input->post('severity', true));
        $duration = (float) $this->input->post('duration_hours', true);
        $date     = trim($this->input->post('log_date', true));

        // GitHub fields
        $github_repo = trim($this->input->post('github_repo', true));
        $github_url  = trim($this->input->post('github_url', true));
        $commit_sha  = trim($this->input->post('commit_sha', true));

        // Bug Bounty extended fields
        $vuln_cat_id = (int) $this->input->post('vulnerability_category_id', true);
        $bb_prog_id  = (int) $this->input->post('bug_bounty_program_id', true);
        $cwe_id      = trim($this->input->post('cwe_id', true));
        $cvss_score  = $this->input->post('cvss_score', true) !== '' ? (float) $this->input->post('cvss_score', true) : null;
        $cvss_vector = trim($this->input->post('cvss_vector', true));
        $outcome     = trim($this->input->post('outcome', true));
        $rej_reason  = trim($this->input->post('rejection_reason', true));
        $reward_amt  = $this->input->post('reward_amount', true) !== '' ? (float) $this->input->post('reward_amount', true) : null;
        $reward_curr = trim($this->input->post('reward_currency', true));
        $reward_type = trim($this->input->post('reward_type', true));
        $reward_notes= trim($this->input->post('reward_notes', true));

        $valid_types     = ['bug_bounty', 'insight_id', 'github_commit'];
        $valid_vuln      = ['none', 'submitted', 'triaged', 'resolved', 'duplicated'];
        $valid_severity  = ['info', 'low', 'medium', 'high', 'critical'];
        $valid_outcomes  = ['pending', 'accepted', 'duplicate', 'informative', 'rejected', 'n_a'];
        $valid_rejections= ['Duplicate', 'N-A', 'Informative', 'Out of Scope', 'Known Issue', 'Risk Accepted', 'Expected Behavior', 'False Positive', 'Insufficient Impact', 'Low Quality', 'Kurang PoC', 'Kurang Reproducible'];
        $valid_currencies= ['USD', 'IDR', 'EUR', 'GBP'];
        $valid_rw_types  = ['bounty', 'swag', 'hall_of_fame', 'points', 'none'];

        if (empty($title) || !in_array($type, $valid_types, true) || empty($date) || $duration <= 0) {
            $this->_json(false, 'Judul, Jenis Log, Tanggal, dan Durasi Jam (min 0.1) wajib diisi.', 400);
            return;
        }

        $data = [
            'title'                => $title,
            'log_type'             => $type,
            'description'          => $desc ?: NULL,
            'status_vulnerability' => ($type === 'bug_bounty' && in_array($vuln, $valid_vuln, true)) ? $vuln : 'none',
            'severity'             => ($type === 'bug_bounty' && in_array($severity, $valid_severity, true)) ? $severity : 'low',
            'duration_hours'       => $duration,
            'log_date'             => $date,
        ];

        // Bug Bounty extended fields
        if ($type === 'bug_bounty') {
            $data['vulnerability_category_id'] = $vuln_cat_id > 0 ? $vuln_cat_id : NULL;
            $data['bug_bounty_program_id']     = $bb_prog_id > 0 ? $bb_prog_id : NULL;
            $data['cwe_id']                    = $cwe_id ?: NULL;
            $data['cvss_score']                = $cvss_score !== null ? max(0, min(10, $cvss_score)) : NULL;
            $data['cvss_vector']               = $cvss_vector ?: NULL;
            $data['outcome']                   = in_array($outcome, $valid_outcomes, true) ? $outcome : 'pending';
            $data['rejection_reason']          = in_array($rej_reason, $valid_rejections, true) ? $rej_reason : NULL;
            $data['reward_amount']             = $reward_amt !== null ? max(0, $reward_amt) : NULL;
            $data['reward_currency']           = in_array($reward_curr, $valid_currencies, true) ? $reward_curr : 'USD';
            $data['reward_type']               = in_array($reward_type, $valid_rw_types, true) ? $reward_type : 'bounty';
            $data['reward_notes']              = $reward_notes ?: NULL;
        }

        // GitHub fields (only for github_commit type)
        if ($type === 'github_commit') {
            $data['github_repo'] = $github_repo ?: NULL;
            $data['github_url']  = $github_url ?: NULL;
            $data['commit_sha']  = $commit_sha ?: NULL;
        }

        $result = $this->Career_model->add_log($data);
        $this->_json($result, $result ? 'Log karier berhasil dicatat.' : 'Gagal mencatat log karier.');
    }

    /**
     * AJAX POST: Edit existing career log (V2: handles severity, GitHub fields, Bug Bounty fields)
     */
    public function edit_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id       = (int) $this->input->post('id', true);
        $title    = trim($this->input->post('title', true));
        $type     = trim($this->input->post('log_type', true));
        $desc     = trim($this->input->post('description', true));
        $vuln     = trim($this->input->post('status_vulnerability', true));
        $severity = trim($this->input->post('severity', true));
        $duration = (float) $this->input->post('duration_hours', true);
        $date     = trim($this->input->post('log_date', true));

        // GitHub fields
        $github_repo = trim($this->input->post('github_repo', true));
        $github_url  = trim($this->input->post('github_url', true));
        $commit_sha  = trim($this->input->post('commit_sha', true));

        // Bug Bounty extended fields
        $vuln_cat_id = (int) $this->input->post('vulnerability_category_id', true);
        $bb_prog_id  = (int) $this->input->post('bug_bounty_program_id', true);
        $cwe_id      = trim($this->input->post('cwe_id', true));
        $cvss_score  = $this->input->post('cvss_score', true) !== '' ? (float) $this->input->post('cvss_score', true) : null;
        $cvss_vector = trim($this->input->post('cvss_vector', true));
        $outcome     = trim($this->input->post('outcome', true));
        $rej_reason  = trim($this->input->post('rejection_reason', true));
        $reward_amt  = $this->input->post('reward_amount', true) !== '' ? (float) $this->input->post('reward_amount', true) : null;
        $reward_curr = trim($this->input->post('reward_currency', true));
        $reward_type = trim($this->input->post('reward_type', true));
        $reward_notes= trim($this->input->post('reward_notes', true));

        $valid_types     = ['bug_bounty', 'insight_id', 'github_commit'];
        $valid_vuln      = ['none', 'submitted', 'triaged', 'resolved', 'duplicated'];
        $valid_severity  = ['info', 'low', 'medium', 'high', 'critical'];
        $valid_outcomes  = ['pending', 'accepted', 'duplicate', 'informative', 'rejected', 'n_a'];
        $valid_rejections= ['Duplicate', 'N-A', 'Informative', 'Out of Scope', 'Known Issue', 'Risk Accepted', 'Expected Behavior', 'False Positive', 'Insufficient Impact', 'Low Quality', 'Kurang PoC', 'Kurang Reproducible'];
        $valid_currencies= ['USD', 'IDR', 'EUR', 'GBP'];
        $valid_rw_types  = ['bounty', 'swag', 'hall_of_fame', 'points', 'none'];

        if ($id < 1 || empty($title) || !in_array($type, $valid_types, true) || empty($date) || $duration <= 0) {
            $this->_json(false, 'Data log karier tidak valid.', 400);
            return;
        }

        $data = [
            'title'                => $title,
            'log_type'             => $type,
            'description'          => $desc ?: NULL,
            'status_vulnerability' => ($type === 'bug_bounty' && in_array($vuln, $valid_vuln, true)) ? $vuln : 'none',
            'severity'             => ($type === 'bug_bounty' && in_array($severity, $valid_severity, true)) ? $severity : 'low',
            'duration_hours'       => $duration,
            'log_date'             => $date,
        ];

        // Bug Bounty extended fields
        if ($type === 'bug_bounty') {
            $data['vulnerability_category_id'] = $vuln_cat_id > 0 ? $vuln_cat_id : NULL;
            $data['bug_bounty_program_id']     = $bb_prog_id > 0 ? $bb_prog_id : NULL;
            $data['cwe_id']                    = $cwe_id ?: NULL;
            $data['cvss_score']                = $cvss_score !== null ? max(0, min(10, $cvss_score)) : NULL;
            $data['cvss_vector']               = $cvss_vector ?: NULL;
            $data['outcome']                   = in_array($outcome, $valid_outcomes, true) ? $outcome : 'pending';
            $data['rejection_reason']          = in_array($rej_reason, $valid_rejections, true) ? $rej_reason : NULL;
            $data['reward_amount']             = $reward_amt !== null ? max(0, $reward_amt) : NULL;
            $data['reward_currency']           = in_array($reward_curr, $valid_currencies, true) ? $reward_curr : 'USD';
            $data['reward_type']               = in_array($reward_type, $valid_rw_types, true) ? $reward_type : 'bounty';
            $data['reward_notes']              = $reward_notes ?: NULL;
        }

        // GitHub fields (only for github_commit type)
        if ($type === 'github_commit') {
            $data['github_repo'] = $github_repo ?: NULL;
            $data['github_url']  = $github_url ?: NULL;
            $data['commit_sha']  = $commit_sha ?: NULL;
        }

        $result = $this->Career_model->update_log($id, $data);
        $this->_json($result, $result ? 'Log karier berhasil diperbarui.' : 'Gagal memperbarui log karier.');
    }

    /**
     * AJAX POST: Delete career log
     */
    public function delete_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Career_model->delete_log($id);
        $this->_json($result, $result ? 'Log karier berhasil dihapus.' : 'Gagal menghapus log karier.');
    }

    // ================================================================
    // CERTIFICATION ENDPOINTS (V2)
    // ================================================================

    /**
     * AJAX POST: Add certification
     */
    public function add_certification()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title    = trim($this->input->post('title', true));
        $provider = trim($this->input->post('provider', true));
        $category = trim($this->input->post('category', true));
        $status   = trim($this->input->post('status', true));
        $progress = (int) $this->input->post('progress_percent', true);
        $hours    = (float) $this->input->post('duration_hours', true);
        $start    = trim($this->input->post('start_date', true));
        $complete = trim($this->input->post('completion_date', true));
        $expiry   = trim($this->input->post('expiry_date', true));
        $cred_url = trim($this->input->post('credential_url', true));
        $notes    = trim($this->input->post('notes', true));

        $valid_categories = ['certification', 'course', 'training', 'bootcamp'];
        $valid_statuses   = ['planned', 'in_progress', 'completed', 'expired'];

        if (empty($title) || !in_array($category, $valid_categories, true)) {
            $this->_json(false, 'Judul dan Kategori wajib diisi.', 400);
            return;
        }

        $data = [
            'title'            => $title,
            'provider'         => $provider ?: NULL,
            'category'         => $category,
            'status'           => in_array($status, $valid_statuses, true) ? $status : 'planned',
            'progress_percent' => max(0, min(100, $progress)),
            'duration_hours'   => $hours ?: 0,
            'start_date'       => $start ?: NULL,
            'completion_date'  => $complete ?: NULL,
            'expiry_date'      => $expiry ?: NULL,
            'credential_url'   => $cred_url ?: NULL,
            'notes'            => $notes ?: NULL,
        ];

        // Auto-set progress to 100 if completed
        if ($data['status'] === 'completed') {
            $data['progress_percent'] = 100;
        }

        $result = $this->Career_model->add_certification($data);
        $this->_json($result, $result ? 'Sertifikasi berhasil ditambahkan.' : 'Gagal menambahkan sertifikasi.');
    }

    /**
     * AJAX POST: Edit certification
     */
    public function edit_certification()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id       = (int) $this->input->post('id', true);
        $title    = trim($this->input->post('title', true));
        $provider = trim($this->input->post('provider', true));
        $category = trim($this->input->post('category', true));
        $status   = trim($this->input->post('status', true));
        $progress = (int) $this->input->post('progress_percent', true);
        $hours    = (float) $this->input->post('duration_hours', true);
        $start    = trim($this->input->post('start_date', true));
        $complete = trim($this->input->post('completion_date', true));
        $expiry   = trim($this->input->post('expiry_date', true));
        $cred_url = trim($this->input->post('credential_url', true));
        $notes    = trim($this->input->post('notes', true));

        $valid_categories = ['certification', 'course', 'training', 'bootcamp'];
        $valid_statuses   = ['planned', 'in_progress', 'completed', 'expired'];

        if ($id < 1 || empty($title) || !in_array($category, $valid_categories, true)) {
            $this->_json(false, 'Data sertifikasi tidak valid.', 400);
            return;
        }

        $data = [
            'title'            => $title,
            'provider'         => $provider ?: NULL,
            'category'         => $category,
            'status'           => in_array($status, $valid_statuses, true) ? $status : 'planned',
            'progress_percent' => max(0, min(100, $progress)),
            'duration_hours'   => $hours ?: 0,
            'start_date'       => $start ?: NULL,
            'completion_date'  => $complete ?: NULL,
            'expiry_date'      => $expiry ?: NULL,
            'credential_url'   => $cred_url ?: NULL,
            'notes'            => $notes ?: NULL,
        ];

        if ($data['status'] === 'completed') {
            $data['progress_percent'] = 100;
        }

        $result = $this->Career_model->update_certification($id, $data);
        $this->_json($result, $result ? 'Sertifikasi berhasil diperbarui.' : 'Gagal memperbarui sertifikasi.');
    }

    /**
     * AJAX POST: Delete certification
     */
    public function delete_certification()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Career_model->delete_certification($id);
        $this->_json($result, $result ? 'Sertifikasi berhasil dihapus.' : 'Gagal menghapus sertifikasi.');
    }

    /**
     * AJAX POST: Quick-update certification progress
     */
    public function update_cert_progress()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id       = (int) $this->input->post('id', true);
        $progress = (int) $this->input->post('progress_percent', true);

        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $data = ['progress_percent' => max(0, min(100, $progress))];

        // Auto-mark completed if 100%
        if ($progress >= 100) {
            $data['status'] = 'completed';
            $data['progress_percent'] = 100;
            $data['completion_date'] = date('Y-m-d');
        }

        $result = $this->Career_model->update_certification($id, $data);
        $this->_json($result, $result ? 'Progress sertifikasi diperbarui.' : 'Gagal memperbarui progress.');
    }

    // ================================================================
    // BUG BOUNTY FRAMEWORK ENDPOINTS (V2)
    // ================================================================

    /**
     * AJAX POST: Save (add/edit) bug bounty program
     */
    public function save_program()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id          = (int) $this->input->post('id', true);
        $name        = trim($this->input->post('name', true));
        $prog_type   = trim($this->input->post('program_type', true));
        $comp_level  = trim($this->input->post('competition_level', true));
        $status      = trim($this->input->post('status', true));
        $scope_notes = trim($this->input->post('scope_notes', true));
        $started_at  = trim($this->input->post('started_at', true));

        $valid_types  = ['public', 'private', 'vdp'];
        $valid_levels = ['low', 'medium', 'high'];
        $valid_status = ['active', 'paused', 'completed'];

        if (empty($name)) {
            $this->_json(false, 'Nama program wajib diisi.', 400);
            return;
        }

        $data = [
            'id'                => $id > 0 ? $id : null,
            'name'              => $name,
            'program_type'      => in_array($prog_type, $valid_types, true) ? $prog_type : 'public',
            'competition_level' => in_array($comp_level, $valid_levels, true) ? $comp_level : 'medium',
            'status'            => in_array($status, $valid_status, true) ? $status : 'active',
            'scope_notes'       => $scope_notes ?: NULL,
            'started_at'        => $started_at ?: NULL,
        ];

        $result = $this->Career_model->save_bug_bounty_program($data);
        $this->_json($result, $result ? 'Program Bug Bounty berhasil disimpan.' : 'Gagal menyimpan program.');
    }

    /**
     * AJAX POST: Safe delete bug bounty program
     */
    public function delete_program()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Career_model->delete_bug_bounty_program_safe($id);
        $this->_json($result, $result 
            ? 'Program Bug Bounty dihapus. Histori career_logs TETAP AMAN (bug_bounty_program_id → NULL).' 
            : 'Gagal menghapus program.'
        );
    }

    /**
     * AJAX POST: Toggle checklist progress entry
     */
    public function toggle_checklist()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $program_id  = (int) $this->input->post('bug_bounty_program_id', true);
        $template_id = (int) $this->input->post('checklist_template_id', true);
        $is_checked  = (bool) $this->input->post('is_checked', true);

        if ($program_id < 1 || $template_id < 1) {
            $this->_json(false, 'ID Program dan Template tidak valid.', 400);
            return;
        }

        $res = $this->Career_model->toggle_checklist_progress($program_id, $template_id, $is_checked);
        
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'           => (bool) $res['success'],
                'message'          => $res['success'] ? 'SOP Checklist diperbarui.' : 'Gagal memperbarui checklist.',
                'checked_count'    => $res['checked_count'],
                'total_templates'  => $res['total_templates'],
                'progress_percent' => $res['progress_percent'],
                'program_id'       => $program_id,
            ]));
    }

    /**
     * AJAX GET/POST: Fetch checklist progress for a program
     */
    public function get_program_checklist()
    {
        if (!$this->input->is_ajax_request()) {
            show_404(); return;
        }

        $program_id = (int) ($this->input->post('bug_bounty_program_id', true) ?: $this->input->get('bug_bounty_program_id', true));
        if ($program_id < 1) {
            $this->_json(false, 'ID Program tidak valid.', 400);
            return;
        }

        $items = $this->Career_model->get_program_checklist_progress($program_id);
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'items'  => $items,
            ]));
    }

    /**
     * AJAX POST: Toggle learning milestone completion
     */
    public function toggle_milestone()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id        = (int) $this->input->post('id', true);
        $completed = (bool) $this->input->post('completed', true);

        if ($id < 1) {
            $this->_json(false, 'ID Milestone tidak valid.', 400);
            return;
        }

        $result = $this->Career_model->toggle_learning_milestone($id, $completed);
        $this->_json($result, $result ? 'Milestone belajar diperbarui.' : 'Gagal memperbarui milestone.');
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
