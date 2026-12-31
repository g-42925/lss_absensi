<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_record extends MY_Controller {

    public $email;
    public $session;
    public $form_validation;
    public $upload;
    public $pagination;
    public $other;
    public $menu;
    public $attr;

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('other_model', 'other');
        $this->load->model('user/menu_model', 'menu');
        $this->load->model('user/attendance_record_model', 'attr');
    }

    public function index($awal = null, $akhir = null) {        
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'Rekap Kehadiran';
        $data['title']      = 'Rekap Kehadiran';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $companyId = $this->session->userdata('company_id');

        $data['from'] = '';

        $data['to'] = '';
        
        $data['datas'] = $this->attr->get_data($companyId,date('Y-m-01'),date('Y-m-d'));

        foreach($data['datas'] as $key => $value){
          $emp = $this->db->get_where('m_pegawai', ['pegawai_id' => $value['pegawai_id']])->row_array();
          $leaveBalanceRecord = $this->db->query("select * from employee_leave_balance where employee_id = ?",[$emp['pegawai_id']])->row_array();
          $data['datas'][$key]['jumlah_cuti'] = $leaveBalanceRecord['quota'] - $leaveBalanceRecord['used'];
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/attendance_record/index', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }
    
    #[SkipPermission]
    public function filter() {        
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'Rekap Kehadiran';
        $data['title']      = 'Rekap Kehadiran';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $companyId = $this->session->userdata('company_id');

        $data['from'] = $this->input->get('from');

        $data['to'] = $this->input->get('to');
        
        $data['datas'] = $this->attr->get_data($companyId,$data['from'],$data['to']);

        foreach ($data['datas'] as $key => $value) {
          $emp = $this->db->get_where('m_pegawai', ['pegawai_id' => $value['pegawai_id']])->result_array();
          $data['datas'][$key]['jumlah_cuti'] = $emp[0]['jumlah_cuti'];
        }


        if ($this->input->is_ajax_request()) {
            $this->load->view('module/attendance_record/index', $data);
            return;
        }


        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/attendance_record/index', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    public function detail($id = null, $awal = null, $akhir = null) {
        if ($id==null) { redirect('attendance_record'); }
        $check = $this->db->get_where('m_pegawai', ['pegawai_id' => $id]);
        if ($check->num_rows()==0) { 
            $this->session->set_flashdata('message', '<div class="me-3 ms-3 mt-3"><div class="alert alert-danger p-cg" role="alert">Data tidak ditemukan.</div></div>');
            redirect('attendance_record'); 
        }

        $data['tglawal'] = date('Y-m-01');
        if ($awal!=null) {
            $data['tglawal'] = $awal;
        }

        $data['today'] = date('Y-m-d');
        $data['tglakhir'] = date('Y-m-d');
        if ($akhir!=null) {
            $data['tglakhir'] = $akhir;
        }

        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'Rekap Kehadiran';
        $data['title']      = 'Rekap Kehadiran';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $data['id']         = $id;
        $data['datas']      = $this->attr->get_detail($id,$data['tglawal'],$data['tglakhir']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/attendance_record/detail', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    #[SkipPermission]
    public function download_laporan($mulai,$akhir) {
        $data['tgl_awal'] = $mulai;
        $data['tgl_akhir'] = $akhir;
        $data['all_data'] = $this->attr->get_data($mulai,$akhir);
        $this->load->view('module/attendance_record/download', $data);
    }

    #[SkipPermission]
    public function toCsv($awal,$akhir){
        $filename = "attendance record" . date('Ymd_His') . ".csv";
	    header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Nama Karyawan', 'Hari Kehadiran', 'Tidak Hadir', 'Tugas Luar Kantor', 'Cuti', 'Izin/Sakit']);

        if ($awal!=null) {
            $data['tglawal'] = $awal;
        }

        $data['today'] = date('Y-m-d');
        $data['tglakhir'] = date('Y-m-d');
        if ($akhir!=null) {
            $data['tglakhir'] = $akhir;
        }

        $companyId = $this->session->userdata('company_id');
        $data['datas'] = $this->attr->get_data($companyId,$data['tglawal'],$data['tglakhir']);

        foreach ($data['datas'] as $d) {
            $row = [
			  'Nama Karyawan' => $d['nama_pegawai'],
			  'Hari Kehadiran' => $d['hHK'],
			  'Tidak Hadir' => $d['alpha'],
			  'Tugas Luar Kantor' => $d['onDuty'],
			  'Cuti' => $d['c'],
			  'Izin/Sakit' => $d['lL']
			];

		    fputcsv($output, $row);
        }

        fclose($output);
    	exit; // pastikan tidak ada output lain

    }

    #[SkipPermission]
    public function download_laporan_detail($id,$mulai,$akhir) {
        if ($id==null) { redirect('attendance_record'); }
        $check = $this->db->get_where('m_pegawai', ['pegawai_id' => $id]);
        if ($check->num_rows()==0) { 
            $this->session->set_flashdata('message', '<div class="me-3 ms-3 mt-3"><div class="alert alert-danger p-cg" role="alert">Data tidak ditemukan.</div></div>');
            redirect('attendance_record'); 
        }
        
        if ($id=='all') {
            $id = '';
        }
        $data['user'] = authKaryawan($id);
        $data['tgl_awal'] = $mulai;
        $data['tgl_akhir'] = $akhir;
        $data['all_data'] = $this->attr->get_detail($id,$mulai,$akhir);
        $this->load->view('module/attendance_record/download_detail', $data);
    }

}
