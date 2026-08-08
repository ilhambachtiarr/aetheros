<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Model - Base Core Model for AetherOS
 * Extends CI_Model for HMVC & standard model operations with Multi-User Scoping.
 */
class MY_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get current session user ID (defaults to 1 if empty)
     * @return int
     */
    public function get_user_id()
    {
        $id = $this->session->userdata('user_id');
        return $id ? (int)$id : 1;
    }

    /**
     * Write an audit log entry to system_logs
     * 
     * @param string $action_message
     * @return bool
     */
    public function log_action($action_message)
    {
        if (isset($this->db) && $this->db->table_exists('system_logs')) {
            return $this->db->insert('system_logs', array(
                'user_id'        => $this->get_user_id(),
                'action_message' => $action_message
            ));
        }
        return FALSE;
    }
}
