<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BukuTamu extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->library('session');
    }
	public function API_store() {
		$input = $this->input->post(null, true);

        $this->form_validation->set_rules('nama', 'Nama', 'required', [
            'required' => 'Nama tidak boleh kosong',
        ]);

        $this->form_validation->set_rules('email', 'Email', 'valid_email', [
            'valid_email' => 'Email tidak valid',
        ]);

        if ($this->form_validation->run() == FALSE) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'success' => false,
                    'csrf' => $this->security->get_csrf_hash()
                ]));
        }

        $data = [
            'nama' => $input['nama'],
            'email' => @$input['email'],
            'usia' => (int)$input['usia'],
            'pekerjaan' => @$input['pekerjaan'],
            'alamat' => @$input['alamat'],
            'last_visit' => date('Y/m/d H:i:s')
        ];

        // cek if exist
        $emailExist = $this->db->select('id, email')
            ->from('tbl_visitor')
            ->where('email', $input['email'])
            ->get()
            ->row_array();
        
        if($emailExist) {
            $visitorId = $emailExist['id'];
            $this->db->where('id', $emailExist['id'])
                ->update('tbl_visitor', $data);
        } else {
            $this->db->insert('tbl_visitor', $data);
            $visitorId = $this->db->insert_id();
        }

        $visitToday = $this->db->select('id, visitor_id, date')
            ->from('tbl_visitor_log')
            ->where([
                'visitor_id' => $visitorId,
                'date' => date('Y/m/d')
            ])
            ->get()
            ->row_array();

        if(!$visitToday) {
            $this->db->insert('tbl_visitor_log', [
                'visitor_id' => $visitorId,
                'date' => date('Y/m/d'),
                'updated_at' => date('Y/m/d H:i:s')
            ]);
        }

        $this->session->set_userdata([
            'visitor_email' => $input['email']
        ]);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'success' => true,
                'csrf' => $this->security->get_csrf_hash()
            ]));
	}
}
