<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    protected $myroles;

    public function __construct() {
        parent::__construct();
        $this->lang->load('auth');
        $this->load->library('session');
        $this->load->library('myrole');
        $this->load->model('arsip_model');
        $this->load->model('lampiran_model');
        $this->load->helper('view');

        if(!$this->session->is_logged_in) {
            redirect(base_url('login'));
        }

		// get my role
		$this->myrole_is_arsip_public = $this->myrole->is('arsip_publik');
        $this->myroles = $this->myrole->asArray();
    }

    public function _getLast5Arsip() {
        $arsips = $this->db->select('*')
            ->from('tbl_arsip')
            ->where('status <>', 3);
        if(in_array('arsip_publik', $this->myroles)) {
            $arsips = $arsips->where('level', 2);
        }
        $arsips = $arsips->order_by('id', 'desc')
            ->limit(5)
            ->get()
            ->result_array();
        
        foreach($arsips as $key => $arsip) {
            // tambahkan klasifikasi
            if($arsip['klasifikasi_id']) {
                $arsips[$key]['klasifikasi'] = $this->db->select('*')
                    ->from('tbl_klasifikasi')
                    ->where('id', $arsip['klasifikasi_id'])
                    ->get()
                    ->row_array();
            }
            // tambahkan pengolah
            if($arsip['admin_id']) {
                $arsips[$key]['admin'] = $this->db->select('id, name')
                    ->from('users')
                    ->where('id', $arsip['admin_id'])
                    ->get()
                    ->row_array();
            }
            // tambahkan lampiran
            $arsips[$key]['lampirans'] = [];
			$lampirans = $this->lampiran_model->getTop2LampiransByArsip($arsip['id']);
			$lampiransCount = $this->lampiran_model->countLampiranByArsip($arsip['id']);
			if($lampiransCount) {
				foreach ($lampirans as $lampiran) {
					array_push($arsips[$key]['lampirans'], [
						'type' => $lampiran['type'],
						'url' => $lampiran['url']
					]);
				}
			}
			if($lampiransCount > 2) {
				array_push($arsips[$key]['lampirans'], [
					'type' => 'number',
					'url' => $lampiransCount - 2
				]);
			}
            // format tanggal
            $arsips[$key]['tanggal_formatted'] = $arsip['tanggal'] ? date('d M Y', strtotime($arsip['tanggal'])) : '';
        }

        return $arsips;
    }
    
	public function index() {
        $total_viewers = $this->arsip_model->totalViewers();
        $today_viewers = $this->arsip_model->todayViewers();
        $this_week_viewers = $this->arsip_model->thisWeekViewers();
        $this_month_viewers = $this->arsip_model->thisMonthViewers();

        $total_visitor = $this->db->select('count(id) as total')
            ->from('tbl_visitor')
            ->get()
            ->row_array();

        $top_arsip = $this->arsip_model->getTopArsip(5);

        $top_klasifikasi = $this->db->select('tbl_klasifikasi.id, tbl_klasifikasi.kode, tbl_klasifikasi.nama, count(tbl_arsip.id) as arsip_count')
            ->from('tbl_klasifikasi')
            ->join('tbl_arsip', 'tbl_arsip.klasifikasi_id = tbl_klasifikasi.id', 'left')
            ->where('tbl_arsip.status', 2)
            ->group_by('tbl_klasifikasi.id')
            ->order_by('arsip_count', 'desc')
            ->limit(5)
            ->get()
            ->result_array();

        $top_visitor = $this->db->select('tbl_visitor.id as visitor_id, nama, email, alamat, total')
            ->from('tbl_visitor')
            ->join('(select visitor_id, count(id) as total from tbl_visitor_arsip group by visitor_id) a', 'tbl_visitor.id = a.visitor_id', 'left')
            ->order_by('total', 'desc')
            ->limit(5)
            ->get()
            ->result_array();

		$this->load->view('dashboard/index', [
            'title' => 'Dashboard',
            'slug' => 'dashboard',
            'total_viewers' => @$total_viewers['total'],
            'today_viewers' => @$today_viewers['total'],
            'this_week_viewers' => @$this_week_viewers['total'],
            'this_month_viewers' => @$this_month_viewers['total'],
            'top_arsip' => $top_arsip,
            'top_klasifikasi' => $top_klasifikasi,
            'last_arsips' => $this->_getLast5Arsip(),
            'total_visitor' => @$total_visitor['total'],
            'top_visitor' => @$top_visitor,
        ]);
	}
}
