<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['is_logged_in'] = $this->is_logged_in();
        $data['user_name']    = $this->session->userdata('user_name');
        $data['page_title']   = 'AetherOS — Personal Growth Operating System';

        $this->load->view('landing/index', $data);
    }
}
