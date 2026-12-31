<?php


defined('BASEPATH') or exit('No direct script access allowed');

class Salary_record extends MY_Controller
{

  public $email;
  public $session;
  public $form_validation;
  public $upload;
  public $pagination;
  public $other;
  public $menu;
  public $attr;

  public function __construct()
  {
    parent::__construct();
    $this->load->library('form_validation');
    $this->load->model('other_model', 'other');
    $this->load->model('user/menu_model', 'menu');
    $this->load->model('user/attendance_record_model', 'attr');
  }

  public function index(){

    $data['htmlpagejs'] = 'none';
    $data['nmenu']      = 'Rekap Gaji';
    $data['title']      = 'Rekap Gaji';
    $data['namalabel']  = $data['title'];
    $data['auth']       = authUser();

    $data['filter'] = date('m');
    $data['year'] = (int) date('Y');
    $data['years'] = [(int) date('Y'), (int) date('Y') - 1];
    $data['period'] = date('F Y');

    $thpGrandTotal = 0;

    $data['months'] = [
      [
        'key' => 1,
        'month' => 'january'
      ],
      [
        'key' => 2,
        'month' => 'february'
      ],
      [
        'key' => 3,
        'month' => 'march'
      ],
      [
        'key' => 4,
        'month' => 'april'
      ],
      [
        'key' => 5,
        'month' => 'may'
      ],
      [
        'key' => 6,
        'month' => 'june'
      ],
      [
        'key' => 7,
        'month' => 'july'
      ],
      [
        'key' => 8,
        'month' => 'august'
      ],
      [
        'key' => 9,
        'month' => 'september'
      ],
      [
        'key' => 10,
        'month' => 'october'
      ],
      [
        'key' => 11,
        'month' => 'november'
      ],
      [
        'key' => 12,
        'month' => 'december'
      ],
    ];
    $currentMonth = (int) date('n');
    $data['months'] = array_values(array_filter($data['months'], function ($month) use ($currentMonth) {
      return (int) $month['key'] >= max(1, $currentMonth - 1) && (int) $month['key'] <= $currentMonth;
    }));

    $company = $this->session->userdata('company_id');
    $companyData = $this->db->query("select * from companies where id = ?", [$company])->row_array();
    $spPolicy = $companyData['sp_deduction_policy'] ?? 'tiap_bulan';

    //$employees = $this->db->query("select * from m_pegawai where company_id = $company and is_del = 'n'")->result_array();
    $awalBulan = date('Y-m-01');
    $akhirBulan = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', date('Y'), date('m'))));

    $employees = $this->db->query(
      "SELECT * FROM m_pegawai 
       WHERE company_id = ? 
         AND startWorkingAt <= ? AND (endWorkingAt IS NULL OR endWorkingAt >= ?)",
      [$company, $akhirBulan, $awalBulan]
    )->result_array();

    // $employees = $this->db->query(
    //   "SELECT * FROM m_pegawai 
    //    WHERE company_id = ? 
    //      AND startWorkingAt <= ? 
    //      AND (endWorkingAt IS NULL OR endWorkingAt >= ?)",
    //   [$company, $akhirBulan, $awalBulan]
    // )->result_array();

    foreach ($employees as $index => $emp) {
      $awalBulan = date('Y-m-01');
      $akhirBulan = date('Y-m-t');
      $deduction = $this->db->query("select * from salary_deduction where employee_id = ? and date between ? and ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan])->result_array();
      $employees[$index]['deduction'] = $deduction;
      $penalties = $this->db->query("SELECT * FROM warning WHERE YEAR(expired) = ? AND MONTH(expired) >= ? AND employeeId = ?", [$data['year'], $data['filter'], $emp['pegawai_id']])->result_array();
      $employees[$index]['penalties'] = $penalties;
    }

    foreach ($employees as $index => $emp) {
      $clockoutLatePenalty = 0;
      $clockoutForget = 0;
      $alpha2 = 0;
      $latePenalty = 0;
      $sick = 0;
      $penalty = 0;

      $deduction = [];

      foreach ($emp['deduction'] as $idx => $d) {
        if ($d['deduction_type'] == 'clockout late penalty') {
          $clockoutLatePenalty += $d['amount'];
        }
        if ($d['deduction_type'] == 'clockout forget') {
          $clockoutForget += $d['amount'];
        }
        if ($d['deduction_type'] == 'alpha-2') {
          $alpha2 += $d['amount'];
        }
        if ($d['deduction_type'] == 'late penalty') {
          $latePenalty += $d['amount'];
        }
        if ($d['deduction_type'] == 'denda sakit') {
          $sick += $d['amount'];
        }
      }

      foreach ($emp['penalties'] as $idx => $p) {
        $penalty += $p['penalty'];
      }

      $deduction['clockout_late'] = $clockoutLatePenalty;
      $deduction['clockout_forget'] = $clockoutForget;
      $deduction['alpha-2'] = $alpha2;
      $deduction['late_penalty'] = $latePenalty;
      $deduction['sick'] = $sick;
      $deduction['penalty'] = $penalty;

      unset($employees[$index]['deduction']);

      $employees[$index]['minus'][] = ['name' => 'Clockout Late Penalty', 'value' => $clockoutLatePenalty];
      $employees[$index]['minus'][] = ['name' => 'Clockout Forget', 'value' => $clockoutForget];
      $employees[$index]['minus'][] = ['name' => 'Alpha-2', 'value' => $alpha2];
      $employees[$index]['minus'][] = ['name' => 'Late Penalty', 'value' => $latePenalty];
      $employees[$index]['minus'][] = ['name' => 'Denda sakit', 'value' => $sick];
      $employees[$index]['minus'][] = ['name' => 'Pelanggaran', 'value' => $penalty];

    }

    foreach ($employees as $index => $emp) {
      foreach ($this->db->query("select * from benefit b join employee_benefit eb on b.benefit_id = eb.benefit_id where b.company_id = ? and eb.employee_id = ?", [$company, $emp['pegawai_id']])->result_array() as $idx => $b) {
        if ($b['value'] > 0) {
          $employees[$index]['minus'][] = ['name' => $b['benefit_name'], 'value' => $b['value']];
        }
      }
    }

    foreach ($employees as $index => $emp) {
      $awalBulan = date('Y-m-01');
      $akhirBulan = date('Y-m-t');
      $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan, true])->result_array();
      $absences = $this->db->query("select * from tx_absensi where pegawai_id = ? and tanggal_absen between ? and ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan])->result_array();
      foreach ($this->db->query("select * from allowance a join employee_allowance ea on a.allowance_id = ea.allowance_id where a.company_id = ? and ea.employee_id = ? and ea.payroll_period = ?", [$company, $emp['pegawai_id'],$awalBulan])->result_array() as $idx => $a) {
        if ($a['value'] > 0) {
          if ($a['period'] == 'monthly') {
            if ($a['foa']) {
              if (count(array_filter($recap, fn($r) => $r['isAlpha'] == 1)) < 1) {
                if ($a['fol']) {
                  $hasil = array_filter($absences, function ($item) {
                    return $item['isLate'] == 1;
                  });
                  if (count($hasil) < 1) {
                    $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
                  }
                } else {
                  $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
                }
              }
            }
            if ($a['fol']) {
              $hasil = array_filter($absences, function ($item) {
                return $item['isLate'] == 1;
              });
              if (!$a['foa'] && count($hasil) < 1) {
                $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
              }
            }

            if (!$a['foa'] && !$a['fol']) {
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
            }
          }
          if ($a['period'] == 'daily') {
            if ($a['boa']) {
              $alphaFilter = count(array_filter($recap, fn($r) => $r['isAlpha'] == 1));
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * (count($recap) - $alphaFilter)];
            } else {
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * count($recap)];
            }
          }
        }
      }
    }

    foreach ($employees as $index => $emp) {
      foreach ($this->db->query("select * from reimburse_claim where employee_id = ? and Date(date) between ? and ? and status = ?", [$emp['pegawai_id'], date('Y-m-1'), date('Y-m-t'), 'approved'])->result_array() as $idx => $rmb) {
        $reimburse = $this->db->query("select * from reimburse where reimburse_id = ?", [$rmb['reimburse_id']])->row_array();
        $employees[$index]['plus'][] = ['name' => $reimburse['reimburse_name'], 'value' => $rmb['value']];
      }
    }

    foreach ($employees as $index => $emp) {
      if (!isset($employees[$index]['plus'])) {
        $employees[$index]['plus'] = [];
      }
      if (!isset($employees[$index]['minus'])) {
        $employees[$index]['minus'] = [];
      }
    }

    foreach ($employees as $index => $emp) {
      $bulan = date('n'); // 1-12
      $tahun = date('Y');
      $isFebruari = $bulan == 2;
      $isKabisat = checkdate(2, 29, $tahun);
      $awalBulan = date('Y-m-01');
      $akhirBulan = date('Y-m-t');
      $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ? and isAlpha = ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan, true, false])->num_rows();
          
      $basicIncome = $isFebruari ? ($isKabisat ? $emp['salary'] / 24 : $emp['salary'] / 26) : $emp['salary'] / 26;

      $employees[$index]['totalPlus'] = array_sum(array_column($emp['plus'] ?? [], 'value'));
      $employees[$index]['totalMinus'] = array_sum(array_column($emp['minus'] ?? [], 'value'));

      $employees[$index]['income'] = ($recap * $basicIncome) + array_sum(array_column($emp['plus'] ?? [], 'value'));
      $employees[$index]['thp'] = $employees[$index]['income'] - $employees[$index]['totalMinus'];

      $thpGrandTotal += $employees[$index]['thp'];
    }


    $data['employees'] = $employees;
    $data['thpGrandTotal'] = $thpGrandTotal;


    if ($this->input->get('export') == 'excel') {
      $this->load->view('module/salary_record/excel', $data);
      return;
    }

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidemenu', $data);
    $this->load->view('templates/sidenav', $data);
    $this->load->view('module/salary_record/index', $data);
    $this->load->view('templates/footer', $data);
    $this->load->view('templates/fscript-html-end', $data);
  }

  public function filter($month, $year = null){

    $currentYear = (int) date('Y');
    $year = ($year === null || $year === '') ? $currentYear : (int) $year;
    $month = ctype_digit((string) $month) ? (int) $month : 0;
    $currentMonth = (int) date('n');
    $minimumMonth = ($year === $currentYear) ? max(1, $currentMonth - 1) : 1;

    if (!in_array($year, [$currentYear, $currentYear - 1], true)
      || $month < $minimumMonth
      || $month > (($year === $currentYear) ? $currentMonth : 12)) {
      redirect('salary_record/filter/' . $currentMonth . '/' . $currentYear);
      return;
    }

    $data['htmlpagejs'] = 'none';
    $data['nmenu']      = 'Rekap Gaji';
    $data['title']      = 'Rekap Gaji';
    $data['namalabel']  = $data['title'];
    $data['auth']       = authUser();

    $data['filter'] = $month;
    $data['year'] = $year;
    $data['years'] = [$currentYear, $currentYear - 1];

    $data['period'] = date('F Y', strtotime(sprintf('%04d-%02d-01', $year, $month)));

    $thpGrandTotal = 0;

    $data['months'] = [
      [
        'key' => 1,
        'month' => 'january'
      ],
      [
        'key' => 2,
        'month' => 'february'
      ],
      [
        'key' => 3,
        'month' => 'march'
      ],
      [
        'key' => 4,
        'month' => 'april'
      ],
      [
        'key' => 5,
        'month' => 'may'
      ],
      [
        'key' => 6,
        'month' => 'june'
      ],
      [
        'key' => 7,
        'month' => 'july'
      ],
      [
        'key' => 8,
        'month' => 'august'
      ],
      [
        'key' => 9,
        'month' => 'september'
      ],
      [
        'key' => 10,
        'month' => 'october'
      ],
      [
        'key' => 11,
        'month' => 'november'
      ],
      [
        'key' => 12,
        'month' => 'december'
      ],
    ];
    if ($year === $currentYear) {
      $data['months'] = array_values(array_filter($data['months'], function ($availableMonth) use ($currentMonth) {
        return (int) $availableMonth['key'] >= max(1, $currentMonth - 1)
          && (int) $availableMonth['key'] <= $currentMonth;
      }));
    }

    $company = $this->session->userdata('company_id');
    $companyData = $this->db->query("select * from companies where id = ?", [$company])->row_array();
    $spPolicy = $companyData['sp_deduction_policy'] ?? 'tiap_bulan';


    $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    $akhirBulan = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $month)));

    $employees = $this->db->query(
      "SELECT * FROM m_pegawai 
       WHERE company_id = ? 
         AND startWorkingAt <= ? 
         AND (endWorkingAt IS NULL OR endWorkingAt >= ?)",
      [$company, $akhirBulan, $awalBulan]
    )->result_array();

    foreach ($employees as $index => $emp) {
      $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $akhirBulan = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $deduction = $this->db->query("select * from salary_deduction where employee_id = ? and date between ? and ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan])->result_array();
      $employees[$index]['deduction'] = $deduction;
      $penalties = $this->db->query("SELECT * FROM warning WHERE YEAR(expired) = ? AND MONTH(expired) >= ? AND employeeId = ?", [$year, $data['filter'], $emp['pegawai_id']])->result_array();
      $employees[$index]['penalties'] = $penalties;
    }

    foreach ($employees as $index => $emp) {
      $clockoutLatePenalty = 0;
      $clockoutForget = 0;
      $alpha2 = 0;
      $latePenalty = 0;
      $sick = 0;
      $penalty = 0;
      $deduction = [];

      foreach ($emp['deduction'] as $idx => $d) {
        if ($d['deduction_type'] == 'clockout late penalty') {
          $clockoutLatePenalty += $d['amount'];
        }
        if ($d['deduction_type'] == 'clockout forget') {
          $clockoutForget += $d['amount'];
        }
        if ($d['deduction_type'] === 'alpha-2') {
          $alpha2 += $d['amount'];
        }
        if ($d['deduction_type'] == 'late penalty') {
          $latePenalty += $d['amount'];
        }
        if ($d['deduction_type'] == 'denda sakit') {
          $sick += $d['amount'];
        }
      }

      foreach ($emp['penalties'] as $idx => $p) {
        $penalty += $p['penalty'];
      }


      $deduction['clockout_late'] = $clockoutLatePenalty;
      $deduction['clockout_forget'] = $clockoutForget;
      $deduction['alpha-2'] = $alpha2;
      $deduction['late_penalty'] = $latePenalty;
      $deduction['sick'] = $sick;
      $deduction['penalty'] = $penalty;

      unset($employees[$index]['deduction']);
     
      $employees[$index]['minus'][] = ['name' => 'Clockout Late Penalty', 'value' => $clockoutLatePenalty];
      $employees[$index]['minus'][] = ['name' => 'Clockout Forget', 'value' => $clockoutForget];
      $employees[$index]['minus'][] = ['name' => 'Alpha-2', 'value' => $alpha2];
      $employees[$index]['minus'][] = ['name' => 'Late Penalty', 'value' => $latePenalty];
      $employees[$index]['minus'][] = ['name' => 'Denda sakit', 'value' => $sick];
      $employees[$index]['minus'][] = ['name' => 'Penalty', 'value' => $penalty];
    }

    foreach ($employees as $index => $emp) {
      foreach ($this->db->query("select * from benefit b join employee_benefit eb on b.benefit_id = eb.benefit_id where b.company_id = ? and eb.employee_id = ?", [$company, $emp['pegawai_id']])->result_array() as $idx => $b) {
        if ($b['value'] > 0) {
          $employees[$index]['minus'][] = ['name' => $b['benefit_name'], 'value' => $b['value']];
        }
      }
    }

    foreach ($employees as $index => $emp) {
      $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $akhirBulan = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan, true])->result_array();
      $absences = $this->db->query("select * from tx_absensi where pegawai_id = ? and tanggal_absen between ? and ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan])->result_array();
      foreach ($this->db->query("select * from allowance a join employee_allowance ea on a.allowance_id = ea.allowance_id where a.company_id = ? and ea.employee_id = ? and ea.payroll_period = ?", [$company, $emp['pegawai_id'], $awalBulan])->result_array() as $idx => $a) {
        if ($a['value'] > 0) {
          if ($a['period'] == 'monthly') {
            if ($a['foa']) {
              if (count(array_filter($recap, fn($r) => $r['isAlpha'] == 1)) < 1) {
                if ($a['fol']) {
                  $hasil = array_filter($absences, function ($item) {
                    return $item['isLate'] == 1;
                  });

                  // if($emp['pegawai_id'] == '106'){
                  //   //print_r($a);
                  //   print_r($absences);
                  //   print_r($hasil);
                  //   exit;
                  // }
                  if (count($hasil) < 1) {
                    $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
                  }
                } else {
                  $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
                }
              }
            }
            if ($a['fol']) {
              $hasil = array_filter($absences, function ($item) {
                return $item['isLate'] == 1;
              });
              if (!$a['foa'] && count($hasil) < 1) {
                $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
              }
            }

            if (!$a['foa'] && !$a['fol']) {
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
            }
          }
          if ($a['period'] == 'daily') {
            if ($a['boa']) {
              $alphaFilter = count(array_filter($recap, fn($r) => $r['isAlpha'] == 1));
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * (count($recap) - $alphaFilter)];
            } else {
              $employees[$index]['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * count($recap)];
            }
          }
        }
      }
    }

    foreach ($employees as $index => $emp) {
      $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $akhirBulan = date('Y-m-t 23:59:59', strtotime($awalBulan));

      foreach ($this->db->query("select * from reimburse_claim where employee_id = ? and Date(date) between ? and ? and status = ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan, 'approved'])->result_array() as $idx => $rmb) {
        $reimburse = $this->db->query("select * from reimburse where reimburse_id = ?", [$rmb['reimburse_id']])->row_array();
        $employees[$index]['plus'][] = ['name' => $reimburse['reimburse_name'], 'value' => $rmb['value']];
      }
    }

    foreach ($employees as $index => $emp) {
      if (!isset($employees[$index]['plus'])) {
        $employees[$index]['plus'] = [];
      }
      if (!isset($employees[$index]['minus'])) {
        $employees[$index]['minus'] = [];
      }
    }

    foreach ($employees as $index => $emp) {

      
      $bulan = $month; // 1-12
      $tahun = $year;
      $isFebruari = $bulan == 2;
      $isKabisat = checkdate(2, 29, $tahun);
      $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
      $akhirBulan = date('Y-m-t', strtotime($awalBulan));
      $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ? and isAlpha = ?", [$emp['pegawai_id'], $awalBulan, $akhirBulan, true, false])->result_array();
      $basicIncome = $isFebruari ? ($isKabisat ? $emp['salary'] / 24 : $emp['salary'] / 26) : $emp['salary'] / 26;

      $employees[$index]['totalPlus'] = array_sum(array_column($emp['plus'] ?? [], 'value'));
      $employees[$index]['totalMinus'] = array_sum(array_column($emp['minus'] ?? [], 'value'));
    
      $employees[$index]['income'] = (count($recap) * $basicIncome) + $employees[$index]['totalPlus'];
      $employees[$index]['thp'] = $employees[$index]['income'] - $employees[$index]['totalMinus'];

      


      $thpGrandTotal += $employees[$index]['thp'];
    }


    $data['employees'] = $employees;
    $data['thpGrandTotal'] = $thpGrandTotal;

    if ($this->input->get('export') == 'excel') {
      $this->load->view('module/salary_record/excel', $data);
      return;
    }


    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidemenu', $data);
    $this->load->view('templates/sidenav', $data);
    $this->load->view('module/salary_record/index', $data);
    $this->load->view('templates/footer', $data);
    $this->load->view('templates/fscript-html-end', $data);
  }
 
  public function slip($month, $empId){
    $data['htmlpagejs'] = 'none';
    $data['nmenu']      = 'Rekap Gaji';
    $data['title']      = 'Rekap Gaji';
    $data['namalabel']  = $data['title'];
    $data['auth']       = authUser();

    $currentYear = (int) date('Y');
    $year = $this->input->get('year') !== null ? (int) $this->input->get('year') : $currentYear;
    $monthNumber = ctype_digit((string) $month) ? (int) $month : 0;
    if ($monthNumber < 1 || $monthNumber > 12 || !in_array($year, [$currentYear, $currentYear - 1], true)) {
      show_404();
      return;
    }
    $month = $monthNumber;

    $company = $this->session->userdata('company_id');

    if ($empId === 'selected') {
      $employeeIds = array_values(array_unique(array_filter(array_map('intval', (array) $this->input->post('employee_ids')), function ($id) {
        return $id > 0;
      })));
      if (empty($employeeIds)) {
        redirect('salary_record/filter/' . $month . '/' . $year);
        return;
      }

      $employees = $this->db->where('company_id', $company)
        ->where_in('pegawai_id', $employeeIds)
        ->get('m_pegawai')
        ->result_array();

      if (empty($employees)) {
        show_error('Slip yang dipilih tidak ditemukan.', 404);
        return;
      }

      $data['slipUrls'] = array_map(function ($employee) use ($month, $year) {
        return site_url('salary_record/slip/' . $month . '/' . (int) $employee['pegawai_id']) . '?year=' . $year . '&embed=1';
      }, $employees);
      $data['title'] = 'Cetak Slip Gaji';
      $this->load->view('module/salary_record/slip_batch', $data);
      return;
    }

    $monthList = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    $employee = $this->db->query("select * from m_pegawai where company_id = $company and pegawai_id = $empId")->row_array();

    $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    $akhirBulan = date('Y-m-01', strtotime($awalBulan . ' +1 month'));


    $deduction = $this->db->query("
  SELECT * FROM salary_deduction
  WHERE employee_id = ?
  AND date >= ?
  AND date < ?
", [
  $employee['pegawai_id'],
  $awalBulan,
  $akhirBulan
])->result_array();

    $penalties = $this->db->query("select * from warning where YEAR(expired) = ? and MONTH(expired) >= ? and employeeId = ?", [$year, $month, $employee['pegawai_id']])->result_array();

    $employee['deduction'] = $deduction;
    $employee['penalties'] = $penalties;

    $clockoutLatePenalty = 0;
    $clockoutForget = 0;
    $alpha2 = 0;
    $latePenalty = 0;
    $sick = 0;
    $penalty = 0;

    $deduction = [];

    foreach ($employee['deduction'] as $idx => $d) {
      if ($d['deduction_type'] == 'clockout late penalty') {
        $clockoutLatePenalty += $d['amount'];
      }
      if ($d['deduction_type'] == 'clockout forget') {
        $clockoutForget += $d['amount'];
      }
      if ($d['deduction_type'] == 'alpha-2') {
        $alpha2 += $d['amount'];
      }
      if ($d['deduction_type'] == 'late penalty') {
        $latePenalty += $d['amount'];
      }
      if ($d['deduction_type'] == 'denda sakit') {
        $sick += $d['amount'];
      }
    }
    foreach ($employee['penalties'] as $idx => $p) {
      $penalty += $p['penalty'];
    }

    $deduction['clockout_late'] = $clockoutLatePenalty;
    $deduction['clockout_forget'] = $clockoutForget;
    $deduction['alpha-2'] = $alpha2;
    $deduction['late_penalty'] = $latePenalty;
    $deduction['sick'] = $sick;
    $deduction['penalty'] = $penalty;

    unset($employee['deduction']);

    if ($clockoutLatePenalty > 0) {
      $employee['minus'][] = ['name' => 'Lupa absen pulang', 'value' => $clockoutLatePenalty];
    }
    if ($clockoutForget > 0) {
      $employee['minus'][] = ['name' => 'Lupa absen pulang', 'value' => $clockoutForget];
    }
    if ($alpha2 > 0) {
      $employee['minus'][] = ['name' => 'Alpha', 'value' => $alpha2];
    }
    if ($latePenalty > 0) {
      $employee['minus'][] = ['name' => 'Terlambat', 'value' => $latePenalty];
    }
    if ($sick > 0) {
      $employee['minus'][] = ['name' => 'Denda sakit', 'value' => $sick];
    }

    if ($penalty > 0) {
      $employee['minus'][] = ['name' => 'Penalty', 'value' => $penalty];
    }

    foreach ($this->db->query("select * from benefit b join employee_benefit eb on b.benefit_id = eb.benefit_id where b.company_id = ? and eb.employee_id = ?", [$company, $employee['pegawai_id']])->result_array() as $idx => $b) {
      if ($b['value'] > 0) {
        $employee['minus'][] = ['name' => $b['benefit_name'], 'value' => $b['value']];
      }
    }

    $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    $akhirBulan = date('Y-m-t', strtotime($awalBulan));
    $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ?", [$employee['pegawai_id'], $awalBulan, $akhirBulan, true])->result_array();
    $absences = $this->db->query("select * from tx_absensi where pegawai_id = ? and tanggal_absen between ? and ?", [$employee['pegawai_id'], $awalBulan, $akhirBulan])->result_array();
    foreach ($this->db->query("select * from allowance a join employee_allowance ea on a.allowance_id = ea.allowance_id where a.company_id = ? and ea.employee_id = ? and ea.payroll_period = ?", [$company, $employee['pegawai_id'], $awalBulan])->result_array() as $idx => $a) {
      if ($a['value'] > 0) {
        if ($a['period'] == 'monthly') {
          if ($a['foa']) {
            if (count(array_filter($recap, fn($r) => $r['isAlpha'] == 1)) < 1) {
              if ($a['fol']) {
                $hasil = array_filter($absences, function ($item) {
                  return $item['isLate'] == 1;
                });
                if (count($hasil) < 1) {
                  $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
                }
              } else {
                $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
              }
            }
          }
          if ($a['fol']) {
            $hasil = array_filter($absences, function ($item) {
              return $item['isLate'] == 1;
            });
            if (!$a['foa'] && count($hasil) < 1) {
              $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
            }
          }

          if (!$a['foa'] && !$a['fol']) {
            $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value']];
          }
        }
        if ($a['period'] == 'daily') {
          if ($a['boa']) {
            $alphaFilter = count(array_filter($recap, fn($r) => $r['isAlpha'] == 1));
            $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * (count($recap) - $alphaFilter)];
          } else {
            $employee['plus'][] = ['name' => $a['name'], 'value' => $a['value'] * count($recap)];
          }
        }
      }
    }

    $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    $akhirBulan = date('Y-m-t 23:59:59', strtotime($awalBulan));
    foreach ($this->db->query("select * from reimburse_claim where employee_id = ? and date between ? and ? and status = ?", [$employee['pegawai_id'], $awalBulan, $akhirBulan, 'approved'])->result_array() as $idx => $rmb) {
      $reimburse = $this->db->query("select * from reimburse where reimburse_id = ?", [$rmb['reimburse_id']])->row_array();
      $employee['plus'][] = ['name' => $reimburse['reimburse_name'], 'value' => $rmb['value']];
    }

    if (!isset($employee['plus'])) {
      $employee['plus'] = [];
    }
    if (!isset($employee['minus'])) {
      $employee['minus'] = [];
    }

    $bulan = $month; // 1-12
    $tahun = $year;
    $isFebruari = $bulan == 2;
    $isKabisat = checkdate(2, 29, $tahun);
    $awalBulan = date('Y-m-01', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    $akhirBulan = date('Y-m-t', strtotime($awalBulan));
    $recap = $this->db->query("select * from recap where employee_id = ? and date between ? and ? and required = ?", [$employee['pegawai_id'], $awalBulan, $akhirBulan, true])->num_rows();
    $basicIncome = $isFebruari ? ($isKabisat ? $employee['salary'] / 24 : $employee['salary'] / 26) : $employee['salary'] / 26;
    $income = $recap * $basicIncome;

    $employee['income'] = $income;


    $employee['totalPlus'] = array_sum(array_column($employee['plus'] ?? [], 'value')) + $income;
    $employee['totalMinus'] = array_sum(array_column($employee['minus'] ?? [], 'value'));


    $employee['totalIncome'] = $income + array_sum(array_column($employee['plus'] ?? [], 'value'));
    $employee['thp'] = ($income + array_sum(array_column($employee['plus'] ?? [], 'value'))) - array_sum(array_column($employee['minus'] ?? [], 'value'));

    $data['emp'] = $employee;
    $data['cmp'] = $this->db->query("select * from companies where id = ?", [$company])->row_array();
    $data['pst'] = $this->db->query("select * from position where id = ?", [$employee['position_id']])->row_array();

    $data['periode'] = $monthList[$month - 1] . ' ' . $tahun;

    if ($this->input->get('embed') === '1') {
      $data['batchEmbed'] = true;
      $this->load->view('templates/header', $data);
      echo '<body>';
      $this->load->view('module/salary_record/slip', $data);
      echo '</body></html>';
      return;
    }

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidemenu', $data);
    $this->load->view('templates/sidenav', $data);
    $this->load->view('module/salary_record/slip', $data);
    $this->load->view('templates/footer', $data);
    $this->load->view('templates/fscript-html-end', $data);
  }
}
