<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('settings/Settings_model');
    }

    /**
     * Settings Overview & System Audit Trail page
     */
    public function index()
    {
        $data['page_title']  = 'Pengaturan & Audit Trail';
        $data['settings']    = $this->Settings_model->get_settings();
        $data['system_logs'] = $this->Settings_model->get_system_logs(100);
        $this->_render('index', $data);
    }

    /**
     * AJAX POST: Toggle theme preference (light / night)
     */
    public function toggle_theme()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $current   = $this->Settings_model->get_settings();
        $new_theme = ($current->theme_preference === 'night') ? 'light' : 'night';
        $result    = $this->Settings_model->set_theme($new_theme);
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($result ? 200 : 400)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'theme'   => $new_theme,
                'message' => $result ? "Tema berhasil diubah ke {$new_theme} mode." : "Gagal mengubah tema.",
            ]));
    }

    /**
     * AJAX POST: Clear audit trail system logs
     */
    public function clear_logs()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $result = $this->Settings_model->clear_system_logs();
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($result ? 200 : 400)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'System audit log berhasil dibersihkan.' : 'Gagal membersihkan log.',
            ]));
    }

    // ============================================================
    // ALIGNMENT WEIGHTS (V2)
    // ============================================================

    /** GET: Alignment Weight page */
    public function alignment_weights()
    {
        $data['page_title'] = 'Alignment Weight';
        $data['weights']    = $this->Settings_model->get_alignment_weights();
        $this->_render('alignment_weights', $data);
    }

    /**
     * AJAX POST: Save alignment weights
     * Server-side guard: total must == 1.000 (±0.001)
     */
    public function save_alignment_weights()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $wa = (float) $this->input->post('weight_academic');
        $wc = (float) $this->input->post('weight_career');
        $wr = (float) $this->input->post('weight_reputation');
        $we = (float) $this->input->post('weight_energy');
        $lb = trim($this->input->post('label') ?? 'Custom');

        $total = round($wa + $wc + $wr + $we, 3);
        if (abs($total - 1.000) > 0.001) {
            $this->output->set_content_type('application/json')->set_status_header(422)
                ->set_output(json_encode(['status' => false,
                    'message' => "Total bobot harus 100% (saat ini: " . round($total * 100, 1) . "%)."]));
            return;
        }
        foreach (['academic' => $wa, 'career' => $wc, 'reputation' => $wr, 'energy' => $we] as $p => $v) {
            if ($v < 0.01 || $v > 0.97) {
                $this->output->set_content_type('application/json')->set_status_header(422)
                    ->set_output(json_encode(['status' => false,
                        'message' => "Bobot setiap pilar harus antara 1% - 97%."]));
                return;
            }
        }

        $result = $this->Settings_model->update_alignment_weights([
            'label'             => $lb,
            'weight_academic'   => $wa,
            'weight_career'     => $wc,
            'weight_reputation' => $wr,
            'weight_energy'     => $we,
        ]);

        $this->output->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Bobot alignment berhasil disimpan.' : 'Gagal menyimpan bobot.',
            ]));
    }

    // ============================================================
    // USER GOALS (V2)
    // ============================================================

    /** GET: Goals & Target page */
    public function goals()
    {
        $data['page_title']  = 'Goals & Target';
        $data['goals']       = $this->Settings_model->get_goals();
        $data['goal_counts'] = $this->Settings_model->count_goals_by_pillar();
        $this->_render('goals', $data);
    }

    /** AJAX POST: Create goal */
    public function save_goal()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $pillar = $this->input->post('pillar');
        $title  = trim($this->input->post('goal_title') ?? '');
        if (!in_array($pillar, ['academic','career','reputation','energy'], true) || empty($title)) {
            $this->output->set_content_type('application/json')->set_status_header(422)
                ->set_output(json_encode(['status' => false, 'message' => 'Pillar dan judul goal wajib diisi.']));
            return;
        }
        $new_id = $this->Settings_model->create_goal([
            'pillar'           => $pillar,
            'goal_title'       => $title,
            'goal_description' => $this->input->post('goal_description') ?? '',
            'target_value'     => $this->input->post('target_value'),
            'target_unit'      => $this->input->post('target_unit') ?? '',
            'deadline'         => $this->input->post('deadline') ?? '',
        ]);
        $this->output->set_content_type('application/json')
            ->set_status_header($new_id ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $new_id,
                'id'      => $new_id ?: null,
                'message' => $new_id ? 'Goal berhasil ditambahkan.' : 'Gagal menambahkan goal.',
            ]));
    }

    /** AJAX POST: Update goal */
    public function update_goal()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $id     = (int) $this->input->post('id');
        $pillar = $this->input->post('pillar');
        $title  = trim($this->input->post('goal_title') ?? '');
        if (!$id || !in_array($pillar, ['academic','career','reputation','energy'], true) || empty($title)) {
            $this->output->set_content_type('application/json')->set_status_header(422)
                ->set_output(json_encode(['status' => false, 'message' => 'Data tidak valid.']));
            return;
        }
        $result = $this->Settings_model->update_goal($id, [
            'pillar'           => $pillar,
            'goal_title'       => $title,
            'goal_description' => $this->input->post('goal_description') ?? '',
            'target_value'     => $this->input->post('target_value'),
            'target_unit'      => $this->input->post('target_unit') ?? '',
            'deadline'         => $this->input->post('deadline') ?? '',
        ]);
        $this->output->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Goal berhasil diperbarui.' : 'Gagal memperbarui goal.',
            ]));
    }

    /** AJAX POST: Soft-delete goal */
    public function delete_goal()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $id = (int) $this->input->post('id');
        if (!$id) {
            $this->output->set_content_type('application/json')->set_status_header(422)
                ->set_output(json_encode(['status' => false, 'message' => 'ID tidak valid.']));
            return;
        }
        $result = $this->Settings_model->delete_goal($id);
        $this->output->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Goal berhasil dihapus.' : 'Gagal menghapus goal.',
            ]));
    }

    /** AJAX POST: Toggle goal achieved */
    public function toggle_goal_achieved()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }
        $id = (int) $this->input->post('id');
        if (!$id) {
            $this->output->set_content_type('application/json')->set_status_header(422)
                ->set_output(json_encode(['status' => false, 'message' => 'ID tidak valid.']));
            return;
        }
        $result = $this->Settings_model->toggle_goal_achieved($id);
        $this->output->set_content_type('application/json')
            ->set_status_header($result ? 200 : 500)
            ->set_output(json_encode([
                'status'  => (bool) $result,
                'message' => $result ? 'Status goal diperbarui.' : 'Gagal memperbarui status goal.',
            ]));
    }
}
