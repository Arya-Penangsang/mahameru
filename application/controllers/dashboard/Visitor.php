<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visitor extends CI_Controller {
	
    public $myroles;

	function __construct() {
        parent::__construct();
        
        $this->lang->load('auth');
        $this->load->library('myrole');
        $this->load->library('session');

        if(!$this->session->is_logged_in) {
			redirect(base_url('login'));
		}

        $this->myroles = $this->myrole->asArray();
    }

    public function index() {
        $page = $this->input->get('page');

        $page = preg_replace('/[^0-9]/i', '', $page);
        if(!$page) {
            $page = 1;
        }
        
        $offset = PERPAGE * ($page -1);

        $visitors = $this->db->select('*')
            ->from('tbl_visitor')
            ->order_by('last_visit', 'desc')
            ->limit(PERPAGE, $offset)
            ->get()
            ->result_array();

        foreach ($visitors as $key => $visitor) {
            $dayCount = $this->db->select('*')
                ->from('tbl_visitor_log')
                ->where('visitor_id', $visitor['id'])
                ->count_all_results();

            $visitors[$key]['total_kunjungan'] = $dayCount;
        }

        $all_visitors = $this->db->select('id')
            ->from('tbl_visitor')
            ->count_all_results();

        $this->load->view('/dashboard/visitor/index', [
            'visitors' => $visitors,
            'current_page' => (int)$page,
            'total_page' => ceil($all_visitors/PERPAGE)
        ]);
    }
}