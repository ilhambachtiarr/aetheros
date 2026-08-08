<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('search/Search_model');
    }

    /**
     * Search & Filter page view
     */
    public function index()
    {
        $data['page_title'] = 'Pencarian Global & Smart Filter';

        $q          = trim($this->input->get('q', true) ?? '');
        $pillar     = trim($this->input->get('pillar', true) ?? 'all');
        $start_date = trim($this->input->get('start_date', true) ?? '');
        $end_date   = trim($this->input->get('end_date', true) ?? '');

        $data['query']      = $q;
        $data['pillar']     = $pillar;
        $data['start_date'] = $start_date;
        $data['end_date']   = $end_date;
        $data['results']    = $this->Search_model->global_search($q, $pillar, $start_date, $end_date);
        $data['total_count']= count($data['results']);

        $this->_render('index', $data);
    }

    /**
     * AJAX Search API endpoint
     */
    public function query()
    {
        $q          = trim($this->input->get('q', true) ?? '');
        $pillar     = trim($this->input->get('pillar', true) ?? 'all');
        $start_date = trim($this->input->get('start_date', true) ?? '');
        $end_date   = trim($this->input->get('end_date', true) ?? '');

        $results = $this->Search_model->global_search($q, $pillar, $start_date, $end_date);

        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'  => true,
                'total'   => count($results),
                'results' => $results,
            ]));
    }
}
