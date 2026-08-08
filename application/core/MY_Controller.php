<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/MX/Controller.php';

/**
 * MY_Controller - Base Core Controller for AthenaOS
 * Extends MX_Controller for HMVC support & Session Protection Guard.
 */
class MY_Controller extends MX_Controller
{
    /**
     * Active user theme preference ('night' or 'light')
     * @var string
     */
    public $theme = 'night';

    public function __construct()
    {
        parent::__construct();

        // Load active theme setting if DB is available
        $this->_load_user_theme();

        // Enforce session authentication check for protected modules
        $this->_check_auth();
    }

    /**
     * Check if current user has an active session
     * @return bool
     */
    public function is_logged_in()
    {
        return (bool) $this->session->userdata('logged_in');
    }

    /**
     * Get active session user_id (defaults to 1 if empty)
     * @return int
     */
    public function get_user_id()
    {
        $id = $this->session->userdata('user_id');
        return $id ? (int)$id : 1;
    }

    /**
     * Session Guard: Redirects unauthenticated users to /auth/login
     */
    protected function _check_auth()
    {
        $module = strtolower($this->router->fetch_module());
        $public_modules = ['landing', 'auth'];

        if (!in_array($module, $public_modules, true) && !$this->is_logged_in()) {
            $this->session->set_flashdata('error', 'Silakan masuk terlebih dahulu untuk mengakses sistem.');
            redirect('auth/login');
            exit;
        }
    }

    /**
     * Load user theme preference from user_settings table
     */
    protected function _load_user_theme()
    {
        if (isset($this->db) && $this->db->table_exists('user_settings')) {
            $user_id = $this->get_user_id();
            $setting = $this->db->get_where('user_settings', ['user_id' => $user_id])->row();
            if ($setting && !empty($setting->theme_preference)) {
                $this->theme = $setting->theme_preference;
            }
        }
    }

    /**
     * Write an audit log entry to system_logs
     *
     * @param string $action_message
     * @return bool
     */
    protected function _log_action($action_message)
    {
        if (isset($this->db) && $this->db->table_exists('system_logs')) {
            return $this->db->insert('system_logs', [
                'user_id'        => $this->get_user_id(),
                'action_message' => $action_message,
            ]);
        }
        return FALSE;
    }

    /**
     * Render a module view inside the full AthenaOS master layout.
     *
     * Order of execution:
     *   1. layouts/header  (opens html, head, body, .app-wrapper)
     *   2. layouts/sidebar (renders sidebar inside .app-wrapper)
     *   3. layouts/navbar  (opens .main-container, renders topbar, opens .app-content)
     *   4. $view           (renders module view inside .app-content)
     *   5. layouts/footer  (closes .app-content, renders footer, closes .main-container & .app-wrapper, scripts)
     *
     * @param string $view   View path (relative to module's views/ folder)
     * @param array  $data   Data to pass to the view
     * @param bool   $return Return HTML string instead of outputting
     * @return string|void
     */
    protected function _render($view, $data = [], $return = FALSE)
    {
        $data['current_theme'] = $this->theme;
        $data['user_name']     = $this->session->userdata('user_name');
        $data['user_email']    = $this->session->userdata('user_email');

        $output  = $this->load->view('layouts/header',  $data, TRUE);
        $output .= $this->load->view('layouts/sidebar', $data, TRUE);
        $output .= $this->load->view('layouts/navbar',  $data, TRUE);
        $output .= $this->load->view($view,             $data, TRUE);
        $output .= $this->load->view('layouts/footer',  $data, TRUE);

        if ($return) {
            return $output;
        }
        $this->output->set_output($output);
    }
}
