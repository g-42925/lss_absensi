<?php

use Aws\S3\S3Client;
use Aws\Credentials\Credentials;
use Aws\Exception\AwsException;

defined('BASEPATH') or exit('No direct script access allowed');

class File extends MY_Controller {
    public $email;
    public $session;
    public $form_validation;
    public $upload;
    public $pagination;
    public $other;
    public $menu;
    public $rp;

    public $s3;

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('other_model', 'other');
        $this->load->model('user/menu_model', 'menu');
        $this->load->model('user/req_permission_model', 'rp');
        $this->load->model('S3_model','s3');
    }

    public function index() {
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'File';
        $data['title']      = '';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $companyId = $this->session->userdata('company_id');

        $data['data'] = $this->db->query("select * from file where company_id = ?",[$companyId])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/file/index', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    public function add() {
        isEditable();
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'File';
        $data['title']      = '';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $data['failed'] = filter_var($this->input->get('failed'),FILTER_VALIDATE_BOOLEAN);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/file/add', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    #[SkipPermission]
    public function edit_proccess($id){
        $data = ['title' => $this->input->post('title')];
        $this->db->where('file_id',$id);
        $this->db->update('file',$data);
        redirect('file/index');

    }

    public function edit($id) {
        isEditable();
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'File';
        $data['title']      = '';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $data['id'] = $id;
        

        $data['failed'] = filter_var($this->input->get('failed'),FILTER_VALIDATE_BOOLEAN);

        $data['data'] = $this->db->query("select * from file where  file_id = ?",[$id])->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/file/edit', $data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    #[SkipPermission]
    public function c_config_process($id){
      $candidate = $this->db->query("select * from candidate where candidate_id = ?",[$id])->row_array();
      $this->db->trans_begin(); // db transaction is started from here

      $this->db->where('candidate_id',$id)->delete('candidate_file');

      foreach($this->input->post('file[]') as $index => $fileId){
        $current = $this->input->post('current[]')[$index];

        if($current == ''){
          $name = $_FILES['photo']['name'][$index];
          $tmpName = $_FILES['photo']['tmp_name'][$index];
          $type = $_FILES['photo']['type'][$index];
          $fileName = time() . '_' . basename($name);
          
          $result = $this->s3->upload(
            $fileName,
            $candidate['company_id'],
            'document',
            $tmpName,
            $type
          );

          $data = [
            'candidate_file_id' => uniqid(),
            'file_id' => $fileId,
            'candidate_id' => $id,
            'source' => $result,
          ];     
          
          $this->db->insert('candidate_file',$data);
        }
        else{
          $data = [
            'candidate_file_id' => uniqid(),
            'file_id' => $fileId,
            'candidate_id' => $id,
            'source' => $current,
          ];

          $this->db->insert(
            'candidate_file',
            $data
          );          
        }
      }

      if($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->session->set_flashdata(
          'message','<div class="alert alert-danger">Proses gagal. Silakan coba lagi.</div>'
        );
        redirect('file/config/' . $id . '?failed=true');
      } 
      else {
        $this->db->trans_commit();
        redirect('karyawan/data');
      }
    }

    #[SkipPermission]

    public function config_process($id){
      $emp = $this->db->query(
        "SELECT * FROM m_pegawai WHERE pegawai_id = ?",
        [$id]
      )->row_array();

      if(!$emp){
        show_404();
        return;
      }

      $files = $this->input->post('file');
      $currents = $this->input->post('current');

      if(!is_array($files) || !is_array($currents)){
        show_error('Data file tidak valid');
        return;
      }

      $this->db->trans_begin();

      try {
        $this->db
          ->where('employee_id', $id)
          ->delete('employee_file');

        foreach($files as $index => $fileId){
          $current = $currents[$index] ?? '';

          if(empty($current)){
            if(
              !isset($_FILES['photo']['tmp_name'][$index]) ||
              !is_uploaded_file($_FILES['photo']['tmp_name'][$index])
            ){
              throw new Exception('File tidak ditemukan pada indeks ' . $index);
            }

            $name = $_FILES['photo']['name'][$index];
            $tmpName = $_FILES['photo']['tmp_name'][$index];
            $type = $_FILES['photo']['type'][$index];

            $fileName = time() . '_' . bin2hex(random_bytes(4)) . '_' . basename($name);

            $stream = fopen($tmpName, 'rb');

            if($stream === FALSE){
              throw new Exception('Gagal membaca file: ' . $name);
            }

            try {
              $source = $this->s3->upload(
                $fileName,
                $emp['company_id'],
                'document',
                $stream,
                $type
              );
            } finally {
              fclose($stream);
            }

            if(empty($source)){
              throw new Exception('Upload S3 gagal: ' . $name);
            }
          }
          else {
            $source = $current;
          }

          $this->db->insert('employee_file', [
            'employee_file_id' => uniqid(),
            'file_id' => $fileId,
            'employee_id' => $id,
            'source' => $source,
          ]);

          if($this->db->trans_status() === FALSE){
            throw new Exception('Gagal menyimpan employee_file');
          }
        }

        if($this->db->trans_status() === FALSE){
          throw new Exception('Transaksi database gagal');
        }

        $this->db->trans_commit();

        redirect('karyawan/data');

      } 
      catch(Throwable $e) {
        $this->db->trans_rollback();

        log_message(
          'error',
          'config_process: ' . $e->getMessage()
        );

        $this->session->set_flashdata(
          'message',
          '<div class="alert alert-danger">Proses gagal. Silakan coba lagi.</div>'
        );

        redirect('file/config/' . $id . '?failed=true');
      }
    }

    // public function config_process($id){
    //   $emp = $this->db->query(
    //     "SELECT * FROM m_pegawai WHERE pegawai_id = ?",
    //     [$id]
    //   )->row_array();

    //   if(!$emp){
    //     show_404();
    //     return;
    //   }

    //   $files = $this->input->post('file');
    //   $currents = $this->input->post('current');

    //   if(!is_array($files) || !is_array($currents)){
    //     show_error('Data file tidak valid');
    //     return;
    //   }

    //   $uploadedFiles = [];

    //   $this->db->trans_begin();

    //   try {
    //     $this->db->where('employee_id', $id)->delete('employee_file');

    //     foreach($files as $index => $fileId){
    //       $current = $currents[$index] ?? '';

    //       if($current == ''){
    //         if(!isset($_FILES['photo']['tmp_name'][$index]) || !is_uploaded_file($_FILES['photo']['tmp_name'][$index])){
    //           throw new Exception('File pada indeks ' . $index . ' tidak ditemukan');
    //         }

    //         $name = $_FILES['photo']['name'][$index];
    //         $tmpName = $_FILES['photo']['tmp_name'][$index];
    //         $type = $_FILES['photo']['type'][$index];

    //         $fileName = time() . '_' . basename($name);

    //         $source = $this->s3->upload(
    //           $fileName,
    //           $emp['company_id'],
    //           'document',
    //           $tmpName,
    //           $type
    //         );

    //         if(!$source){
    //           throw new Exception('Upload file gagal: ' . $name);
    //         }

    //         $uploadedFiles[] = $source;
    //       }
    //       else {
    //         $source = $current;
    //       }

    //       $this->db->insert('employee_file', [
    //         'employee_file_id' => uniqid(),
    //         'file_id' => $fileId,
    //         'employee_id' => $id,
    //         'source' => $source,
    //       ]);

    //       if($this->db->trans_status() === FALSE){
    //         throw new Exception('Gagal menyimpan data file');
    //       }
    //     }

    //     if($this->db->trans_status() === FALSE){
    //       throw new Exception('Transaksi database gagal');
    //     }

    //     $this->db->trans_commit();

    //     redirect('karyawan/data');

    //   } 
    //   catch(Exception $e) {
    //     $this->db->trans_rollback();

    //     log_message('error', 'config_process: ' . $e->getMessage());

    //     $this->session->set_flashdata(
    //       'message',
    //       '<div class="alert alert-danger">Proses gagal. Silakan coba lagi.</div>'
    //     );

    //     redirect('file/config/' . $id . '?failed=true');
    //   }
    // }

    // public function config_process($id){
    //   $emp = $this->db->query("select * from m_pegawai where pegawai_id = '$id'")->row_array();
    //   $this->db->trans_begin(); // db transaction is started from here
    //   $this->db->where('employee_id',$id)->delete('employee_file');

      
    //   foreach($this->input->post('file[]') as $index => $fileId){
    //     $current = $this->input->post('current[]')[$index];

    //     if($current == ''){
    //       $name = $_FILES['photo']['name'];
    //       $tmpName = $_FILES['photo']['tmp_name'];
    //       $type = $_FILES['photo']['type'];
    //       $fileName = time() . '_' . basename($name);


    //       $r = $this->s3->upload(
    //           $fileName,
    //           $emp['company_id'],
    //           'document',
    //           $tmpName,
    //           $type
    //       );
          
    //       $data = [
    //         'employee_file_id' => uniqid(),
    //         'file_id' => $fileId,
    //         'employee_id' => $id,
    //         'source' => $r,
    //       ];     
          
    //       $this->db->insert(
    //         'employee_file',
    //         $data
    //       ); 
    //     }
    //     else{
    //       $data = [
    //         'employee_file_id' => uniqid(),
    //         'file_id' => $fileId,
    //         'employee_id' => $id,
    //         'source' => $current,
    //       ];

    //       $this->db->insert(
    //         'employee_file',
    //         $data
    //       );
    //     }
    //   }

    //   // if($this->db->trans_status() === FALSE) {
    //   //   $this->db->trans_rollback();
    //   //   $this->session->set_flashdata(
    //   //     'message','<div class="alert alert-danger">Proses gagal. Silakan coba lagi.</div>'
    //   //   );
    //   //   redirect('file/config/' . $id . '?failed=true');
    //   // } 
    //   // else {
    //   //   $this->db->trans_commit();
    //   //   redirect('karyawan/data');
    //   // }
    // }

    public function c_config($id){
      isEditable();
      $data['htmlpagejs'] = 'none';
      $data['nmenu']      = 'Karyawan';
      $data['title']      = 'Data Karyawan';
      $data['namalabel']  = $data['title'];
      $data['auth']       = authUser();

      $data['id'] = $id;

      $data['candidate'] = true;

      $companyId = $this->session->userdata('company_id');

      $data['placeholder'] = 'https://wooden-plum-woodpecker.myfilebase.com/ipfs/QmaZ8pDRwt4WryRZkafPVi7ZLjBE67aptFNzH8GXFP7rm7';

      $data['failed'] = filter_var($this->input->get('failed'),FILTER_VALIDATE_BOOLEAN);

      $data['data'] = $this->db->query("select * from file where company_id = ?",[$companyId])->result_array();

      foreach($data['data'] as $index => $a){
        $fileId = $a['file_id'];
        $q = $this->db->query("select * from candidate_file where file_id = ? and candidate_id = ?",[$fileId,$id])->row_array();

        if($q){
          $data['data'][$index]['source'] = $q['source'];
        }
        else{
          $data['data'][$index]['source'] = '-';
        }
      }

      $this->load->view('templates/header', $data);
      $this->load->view('templates/sidemenu', $data);
      $this->load->view('templates/sidenav', $data);
      $this->load->view('module/file/config',$data);
      $this->load->view('templates/footer', $data);
      $this->load->view('templates/fscript-html-end', $data);
    }

    public function config($id){
        $data['htmlpagejs'] = 'none';
        $data['nmenu']      = 'Karyawan';
        $data['title']      = 'Data Karyawan';
        $data['namalabel']  = $data['title'];
        $data['auth']       = authUser();

        $data['id'] = $id;

        $data['candidate'] = false;

        $companyId = $this->session->userdata('company_id');

        $data['placeholder'] = 'https://vgbkdwivxidacojvcnbr.supabase.co/storage/v1/object/public/storage/placeholder.png';

        $data['failed'] = filter_var($this->input->get('failed'),FILTER_VALIDATE_BOOLEAN);

        $data['data'] = $this->db->query("select * from file where company_id = ?",[$companyId])->result_array();

        foreach($data['data'] as $index => $a){
          $fileId = $a['file_id'];
          $q = $this->db->query("select * from employee_file where file_id = ? and employee_id = ?",[$fileId,$id])->row_array();

          if($q){
            $data['data'][$index]['source'] = $q['source'];
          }
          else{
            $data['data'][$index]['source'] = '-';
          }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidemenu', $data);
        $this->load->view('templates/sidenav', $data);
        $this->load->view('module/file/config',$data);
        $this->load->view('templates/footer', $data);
        $this->load->view('templates/fscript-html-end', $data);
    }

    #[SkipPermission]
    public function add_proccess(){
        $companyId = $this->session->userdata('company_id');


        $data = [
            "file_id" => uniqid(),
            "company_id" => $companyId,
            "title" => $this->input->post("title")
        ];

        $q = $this->db->insert(
            'file',
            $data
        );

        if(!$q){
            $this->session->set_flashdata(
          'message','<div class="alert alert-danger">Proses gagal. Silakan coba lagi.</div>'
        );
        redirect(
          'file/add?failed=true'
        );
      }
      else{
        redirect(
          'file'
        );
      }
    }

}
