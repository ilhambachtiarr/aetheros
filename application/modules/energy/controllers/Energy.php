<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Energy extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('energy/Energy_model');
    }

    /**
     * Main Energy module overview page (V2: loads recovery logs, body fat, workout calendar)
     */
    public function index()
    {
        $data['page_title']       = 'Pilar Energi';
        $data['summary']          = $this->Energy_model->get_summary();
        $data['body_profile']     = $this->Energy_model->get_body_profile();
        $data['weight_logs']      = $this->Energy_model->get_weight_logs();
        $data['workout_programs'] = $this->Energy_model->get_workout_programs();
        $data['energy_logs']      = $this->Energy_model->get_energy_logs();
        $data['photos']           = $this->Energy_model->get_progress_photos();
        $data['today_recovery']   = $this->Energy_model->get_today_recovery();
        $data['recent_recovery']  = $this->Energy_model->get_recent_recovery_logs(30);
        $data['calendar_data']    = $this->Energy_model->get_workout_calendar_data();

        $this->_render('index', $data);
    }

    // ----------------------------------------------------------------
    // BODY PROFILE & WEIGHT LOGS (V2: Body Fat %)
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Update body profile (V2: handles target_body_fat_percent)
     */
    public function update_body_profile()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $height     = (float) $this->input->post('height_cm', true);
        $initial    = (float) $this->input->post('initial_weight_kg', true);
        $target     = (float) $this->input->post('target_weight_kg', true);
        $target_fat = $this->input->post('target_body_fat_percent', true) !== '' ? (float) $this->input->post('target_body_fat_percent', true) : null;

        if ($height <= 0 || $initial <= 0) {
            $this->_json(false, 'Tinggi badan dan berat awal harus lebih dari 0.', 400);
            return;
        }

        $result = $this->Energy_model->update_body_profile($height, $initial, $target, $target_fat);
        $this->_json($result, $result ? 'Profil tubuh berhasil diperbarui.' : 'Gagal memperbarui profil.');
    }

    /**
     * AJAX POST: Add weight log (V2: handles body_fat_percent)
     */
    public function add_weight_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $weight   = (float) $this->input->post('weight_kg', true);
        $body_fat = $this->input->post('body_fat_percent', true) !== '' ? (float) $this->input->post('body_fat_percent', true) : null;
        $date     = trim($this->input->post('log_date', true));
        $note     = trim($this->input->post('note', true));

        if ($weight <= 0 || empty($date)) {
            $this->_json(false, 'Berat badan (kg) dan Tanggal wajib diisi.', 400);
            return;
        }

        $result = $this->Energy_model->add_weight_log($weight, $date, $note, $body_fat);
        $this->_json($result, $result ? 'Catatan berat badan & Body Fat berhasil ditambahkan.' : 'Gagal menyimpan.');
    }

    /**
     * AJAX POST: Delete weight log
     */
    public function delete_weight_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Energy_model->delete_weight_log($id);
        $this->_json($result, $result ? 'Catatan berat badan dihapus.' : 'Gagal menghapus.');
    }

    // ----------------------------------------------------------------
    // AJAX CALENDAR DATA (V2: dynamic month navigation)
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Return calendar data for a specific month/year as JSON
     * Used by the front-end to navigate months without a full page reload.
     */
    public function get_calendar_data()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $month = (int) $this->input->post('month', true);
        $year  = (int) $this->input->post('year',  true);

        // Clamp to valid ranges
        if ($month < 1 || $month > 12) $month = (int) date('m');
        if ($year  < 2000 || $year > 2100) $year = (int) date('Y');

        $calendar_data = $this->Energy_model->get_workout_calendar_data($month, $year);

        // Encode calendar_days so PHP objects are safely serialized
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'   => true,
                'calendar' => $calendar_data,
            ]));
    }

    // ----------------------------------------------------------------
    // MOOD, SLEEP & RECOVERY ENDPOINTS (V2)
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Save daily recovery log (Mood, Sleep, Recovery)
     */
    public function save_recovery_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $date          = trim($this->input->post('log_date', true)) ?: date('Y-m-d');
        $sleep_hours   = (float) $this->input->post('sleep_hours', true);
        $sleep_quality = trim($this->input->post('sleep_quality', true));
        $mood          = trim($this->input->post('mood', true));
        $recovery      = (int) $this->input->post('recovery_score', true);
        $notes         = trim($this->input->post('notes', true));

        if ($sleep_hours < 0 || $sleep_hours > 24) {
            $this->_json(false, 'Durasi tidur harus antara 0 - 24 jam.', 400);
            return;
        }

        $data = [
            'log_date'       => $date,
            'sleep_hours'    => $sleep_hours,
            'sleep_quality'  => $sleep_quality,
            'mood'           => $mood,
            'recovery_score' => $recovery,
            'notes'          => $notes ?: NULL,
        ];

        $result = $this->Energy_model->save_recovery_log($data);
        $this->_json($result, $result ? 'Catatan recovery & mood berhasil disimpan!' : 'Gagal menyimpan catatan.');
    }

    // ----------------------------------------------------------------
    // WORKOUT PROGRAMS & SAFE DELETE
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Save workout program for a day
     */
    public function save_workout_program()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id      = (int) $this->input->post('id', true);
        $day     = trim($this->input->post('day_of_week', true));
        $focus   = trim($this->input->post('focus_area', true));
        $target  = trim($this->input->post('target_description', true));
        $active  = (int) $this->input->post('is_active', true);

        $valid_days = ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'];
        if (!in_array($day, $valid_days, true) || empty($focus)) {
            $this->_json(false, 'Hari dan Fokus Latihan wajib diisi.', 400);
            return;
        }

        $data = [
            'id'                 => ($id > 0) ? $id : null,
            'day_of_week'        => $day,
            'focus_area'         => $focus,
            'target_description' => $target ?: NULL,
            'is_active'          => ($active === 1) ? 1 : 0,
        ];

        $result = $this->Energy_model->save_workout_program($data);
        $this->_json($result, $result ? 'Program latihan berhasil disimpan.' : 'Gagal menyimpan program.');
    }

    /**
     * AJAX POST: Safe delete workout program
     */
    public function delete_workout_program()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Energy_model->delete_workout_program_safe($id);
        $this->_json($result, $result
            ? 'Program latihan dihapus. Energy log terkait diamankan (workout_program_id → NULL).'
            : 'Gagal menghapus program latihan.'
        );
    }

    // ----------------------------------------------------------------
    // ENERGY LOGS (GYM & QUALITY TIME)
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Add energy log
     */
    public function add_energy_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $title     = trim($this->input->post('title', true));
        $type      = trim($this->input->post('log_type', true));
        $prog_id   = (int) $this->input->post('workout_program_id', true);
        $duration  = (float) $this->input->post('duration_hours', true);
        $intensity = trim($this->input->post('intensity', true));
        $date      = trim($this->input->post('log_date', true));

        $valid_types     = ['gym', 'quality_time'];
        $valid_intensity = ['low', 'medium', 'high'];

        if (empty($title) || !in_array($type, $valid_types, true) || empty($date) || $duration <= 0) {
            $this->_json(false, 'Judul, Jenis Log, Tanggal, dan Durasi Jam (min 0.1) wajib diisi.', 400);
            return;
        }

        $data = [
            'title'              => $title,
            'log_type'           => $type,
            'workout_program_id' => ($type === 'gym' && $prog_id > 0) ? $prog_id : NULL,
            'duration_hours'     => $duration,
            'intensity'          => in_array($intensity, $valid_intensity, true) ? $intensity : 'medium',
            'log_date'           => $date,
        ];

        $result = $this->Energy_model->add_energy_log($data);
        $this->_json($result, $result ? 'Log energi berhasil dicatat.' : 'Gagal menyimpan log.');
    }

    /**
     * AJAX POST: Delete energy log
     */
    public function delete_energy_log()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $result = $this->Energy_model->delete_energy_log($id);
        $this->_json($result, $result ? 'Log energi dihapus.' : 'Gagal menghapus.');
    }

    // ----------------------------------------------------------------
    // PROGRESS PHOTO UPLOAD & SERVING (PRD HARD CONSTRAINT #7)
    // ----------------------------------------------------------------

    /**
     * AJAX POST: Upload progress photo
     */
    public function upload_photo()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        if (empty($_FILES['photo']['name'])) {
            $this->_json(false, 'File foto belum dipilih.', 400);
            return;
        }

        $file     = $_FILES['photo'];
        $notes    = trim($this->input->post('notes', true)) ?: trim($this->input->post('caption', true));
        $log_date = trim($this->input->post('taken_at', true)) ?: trim($this->input->post('log_date', true)) ?: date('Y-m-d');

        // Server-side MIME type validation
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowed_mimes, true)) {
            $this->_json(false, 'Format file tidak diizinkan. Gunakan JPG, PNG, atau WEBP.', 400);
            return;
        }

        // Size check (max 5MB = 5 * 1024 * 1024)
        if ($file['size'] > 5242880) {
            $this->_json(false, 'Ukuran file foto maksimal 5MB.', 400);
            return;
        }

        // Generate secure hashed filename
        $ext         = pathinfo($file['name'], PATHINFO_EXTENSION);
        $hashed_name = md5(uniqid(microtime(), true)) . '.' . strtolower($ext);
        $target_dir  = FCPATH . 'writable/uploads/progress_photos/';
        $target_path = $target_dir . $hashed_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            $result = $this->Energy_model->add_progress_photo($hashed_name, $log_date, $notes);
            $this->_json($result, $result ? 'Foto progress berhasil diunggah!' : 'Gagal menyimpan data foto.');
        } else {
            $this->_json(false, 'Gagal memindahkan file yang diunggah ke folder writable.', 500);
        }
    }

    /**
     * Serve progress photo via controller (PRD Hard Constraint #7: NO direct path access)
     * URL: /energy/photo/<filename>
     * @param string $filename
     */
    public function photo($filename)
    {
        $filename   = basename($filename); // Sanitize path traversal
        $file_path  = FCPATH . 'writable/uploads/progress_photos/' . $filename;

        if (!file_exists($file_path)) {
            show_404();
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file_path);
        finfo_close($finfo);

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file_path));
        header('Cache-Control: private, max-age=86400');
        readfile($file_path);
        exit;
    }

    /**
     * AJAX POST: Delete progress photo
     */
    public function delete_photo()
    {
        if (!$this->input->is_ajax_request() || $this->input->server('REQUEST_METHOD') !== 'POST') {
            show_404(); return;
        }

        $id = (int) $this->input->post('id', true);
        if ($id < 1) { $this->_json(false, 'ID tidak valid.', 400); return; }

        $deleted = $this->Energy_model->delete_progress_photo($id);
        if ($deleted) {
            $this->_json(true, 'Foto progress berhasil dihapus.');
        } else {
            $this->_json(false, 'Gagal menghapus foto progress.');
        }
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
