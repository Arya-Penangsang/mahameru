<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arsip extends CI_Controller {
	public function __construct() {
		parent::__construct();

		$this->load->model([
			'arsip_model',
			'klasifikasi_model',
			'lampiran_model'
		]);
	}

	function _lampiranParser($lampiran) {
		if(in_array($lampiran['type'], ['image/jpeg', 'image/png'])) {
			return '<img 
				data-id="'.$lampiran['id'].'" 
				data-url="'.$lampiran['url'].'" 
				class="lampiran lampiran-'.$lampiran['id'].' my-masonry-grid-item p-1" 
				style="max-width: 100%;" 
				src="'.$lampiran['url'].'">';
		} else if(in_array($lampiran['type'], ['video/mp4'])) {
			return '<img 
				data-id="'.$lampiran['id'].'" 
				data-url="'.$lampiran['url'].'" 
				class="lampiran lampiran-'.$lampiran['id'].' my-masonry-grid-item p-1" 
				style="max-width: 100%;" 
				src="'.base_url('assets/images/mp4.png').'">';
		} else if(in_array($lampiran['type'], ['application/pdf'])) {
			return '<img 
				data-id="'.$lampiran['id'].'" 
				data-url="'.$lampiran['url'].'" 
				class="lampiran lampiran-'.$lampiran['id'].' my-masonry-grid-item p-1" 
				style="max-width: 100%;" 
				src="'.base_url('assets/images/pdf.png').'">';
		}
	}
	function _lampiranParserUrl($lampiran) {
		if(in_array($lampiran['type'], ['image/jpeg', 'image/png'])) {
			return $lampiran['url'];
		} else if(in_array($lampiran['type'], ['video/mp4'])) {
			return base_url('assets/images/mp4.png');
		} else if(in_array($lampiran['type'], ['application/pdf'])) {
			return base_url('assets/images/pdf.png');
		}
	}

	public function index() {
		$this->load->view('public/arsip/index');
	}

	public function show($id) {
		// format id jadi integer
		$id = intval($id);
		// jika bukan integer, 404
		if(!$id) {
			show_404();
		}
		
		// cek apa arsip ada
		$arsip = $this->db->select('id, klasifikasi_id, tanggal, nomor, informasi, pencipta, viewers, last_viewer_update, download')
			->from('tbl_arsip')
			->where('id', $id)
			->limit(1)
			->get()
			->row_array();

		// jika tidak ada, 404
		if(!$arsip) {
			show_404();
		}

		if(@$_SESSION['visitor_email']) {
			$visitor = $this->db->select('id, email')
				->from('tbl_visitor')
				->where('email', $_SESSION['visitor_email'])
				->get()
				->row_array();

			if($visitor) {
				$alreadyVisit = $this->db->select('id, visitor_id, arsip_id')
					->from('tbl_visitor_arsip')
					->where([
						"visitor_id" => $visitor['id'],
						"arsip_id" => $id,
						"DATE(created_at)" => date('Y-m-d')
					])
					->get()
					->row_array();
				
				if(!$alreadyVisit) {
					$this->db->insert('tbl_visitor_arsip', [
						'visitor_id' => $visitor['id'],
						'arsip_id' => $id,
						'created_at' => date('Y-m-d H:i:s')
					]);
					
					$this->db->where('id', $arsip['id'])
						->update('tbl_arsip', [
							'viewers' => $arsip['viewers']+1,
							'last_viewer_update' => time()
						]);
				}
			}
		}

		// cek apa ada klasifikasi
		if($arsip['klasifikasi_id']) {
			// set data klasifikasi
			$kode_klasifikasi = $this->klasifikasi_model->getOneByID($arsip['klasifikasi_id']);
			if($kode_klasifikasi) {
				$arsip['kode_klasifikasi'] = $kode_klasifikasi;
			}
		}

		// cek apa ada tanggal
		$arsip['tanggal'] = date('d M Y', strtotime($arsip['tanggal']));

		// dapatkan lampiran
		$lampirans = $this->lampiran_model->getAllByArsipID($arsip['id']);
		$arsip['lampirans'] = [];
		foreach ($lampirans as $lampiran) {
			$lampiran['url_parsed'] = $this->_lampiranParserUrl($lampiran);
			array_push($arsip['lampirans'], $lampiran);
		}

		$this->data['arsip'] = $arsip;
		// var_dump($this->data); die();
		$this->load->view('public/arsip/detail', $this->data);
	}

	public function API_index() {
        $page = $this->input->get('p', true);
        $search = $this->input->get('q', true);
        $sort = $this->input->get('s', true);
		$start = $this->input->get('date_start', true);
		$end = $this->input->get('date_end', true);

        // validasi page start
        $page = preg_replace('/[^0-9]/i', '', $page);
        if(!$page) {
            $page = 1;
        }
        // validasi page end

        // validasi search startn
        $search = preg_replace('/[^a-zA-Z\d\s:]/i', '', $search);
        // validasi search end

        // validasi sort start
        $sort = in_array($sort, ['terbaru', 'terlama']) ? $sort : '';
        // validasi sort end
		
		$date = [
			'start' => $start,
			'end'	=> $end
		];

        // generate arsips
        $arsips = $this->arsip_model->getArsipPublic($page, $search, $date, $sort);
		$count_arsips = $this->arsip_model->countArsipPublic($search, $date);
        foreach ($arsips as $key => $value) {
            // add klasifikasi detail
            $arsips[$key]['klasifikasi'] = $this->db->select('kode, nama')
                ->from('tbl_klasifikasi')
                ->where('id', $value['klasifikasi_id'])
                ->get()
                ->row_array();
            // add lampiran detail
			$lampiran_count = $this->db->select('id')
                ->from('tbl_lampiran')
                ->where('arsip_id', $value['id'])
                ->where('is_deleted', 0)
                ->count_all_results();
            $arsips[$key]['lampirans'] = $this->db->select('type, url')
                ->from('tbl_lampiran')
                ->where('arsip_id', $value['id'])
                ->where('is_deleted', 0)
				->limit(2)
                ->get()
                ->result_array();
			if($lampiran_count > 2) {
                $lampiran_rest = $lampiran_count - count($arsips[$key]['lampirans']);
                array_push($arsips[$key]['lampirans'], [
                    'type' => 'rest',
                    'url' => $lampiran_rest
                ]);
            }
            // format tahun
            $arsips[$key]['tahun'] = date('d M Y', strtotime($value['tanggal']));
        }

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'success' 		=> true,
                'data' 			=> $arsips,
				'current_page'	=> (int)$page,
				'total_page'	=> ceil($count_arsips/PERPAGE)
            ], JSON_PRETTY_PRINT));
    }

	public function API_download($id)
    {
        if($this->input->method() !== 'post') {
            return $this->output
                ->set_status_header(405)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Method not allowed.',
                    'csrf' => $this->security->get_csrf_hash()
                ]));
        }

        $id = preg_replace('/[^0-9]/', '', $id);

        $arsip = $this->db->select('id, download')
            ->from('tbl_arsip')
            ->where('id', $id)
            ->get()
            ->row_array();

        if(!$arsip) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Arsip tidak ditemukan',
                    'csrf' => $this->security->get_csrf_hash()
                ]));
        }

        $prevDownload = $arsip['download'];

		if(@$_SESSION['visitor_email']) {
			$visitor = $this->db->select('id, email')
				->from('tbl_visitor')
				->where('email', $_SESSION['visitor_email'])
				->get()
				->row_array();

			if($visitor) {
				$alreadyDownload = $this->db->select('id, visitor_id, arsip_id')
					->from('tbl_visitor_download')
					->where([
						"visitor_id" => $visitor['id'],
						"arsip_id" => $id,
						"DATE(created_at)" => date('Y-m-d')
					])
					->get()
					->row_array();

				if(!$alreadyDownload) {
					$this->db->insert('tbl_visitor_download', [
						'visitor_id' => $visitor['id'],
						'arsip_id' => $id,
						'created_at' => date('Y-m-d H:i:s')
					]);

					$this->db->where('id', $arsip['id'])
						->update('tbl_arsip', [
							'download' => $prevDownload + 1
						]);
				}
			}
		}

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'success' => true,
                'message' => 'Arsip berhasil dipublikasi',
                'csrf' => $this->security->get_csrf_hash()
            ]));
    }
}
