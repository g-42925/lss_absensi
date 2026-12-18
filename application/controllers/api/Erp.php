<?php

class Erp extends CI_Controller{
  public $email;
  public $session;
  public $form_validation;
  public $upload;
  public $pagination;

  function __construct() {
    parent::__construct();
    header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Methods: PUT, GET, POST, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Origin, Content-Type, Authorization, Accept, X-Requested-With, x-xsrf-token");
    header("Content-Type: application/json; charset=utf-8");
  }

  function emp($erpId){
    $query = "select * from companies c join m_pegawai mp on c.id = mp.company_id where c.erpId = ? and mp.is_del = 'n'";
    $employeeList = $this->db->query($query,[$erpId])->result_array();
    echo json_encode($employeeList);
  }


public function payroll($month, $erpId) {
  $year = (int) date('Y');
  $month = (int) $month;

  if ($month < 1 || $month > 12) {
    show_error('Invalid payroll month', 400);
    return;
  }

  $awalBulan = sprintf('%04d-%02d-01', $year, $month);
  $akhirBulan = date('Y-m-t', strtotime($awalBulan));

  $data['filter'] = $month;
  $data['period'] = date('F Y', strtotime($awalBulan));

  $data['months'] = [
    ['key' => 1, 'month' => 'january'],
    ['key' => 2, 'month' => 'february'],
    ['key' => 3, 'month' => 'march'],
    ['key' => 4, 'month' => 'april'],
    ['key' => 5, 'month' => 'may'],
    ['key' => 6, 'month' => 'june'],
    ['key' => 7, 'month' => 'july'],
    ['key' => 8, 'month' => 'august'],
    ['key' => 9, 'month' => 'september'],
    ['key' => 10, 'month' => 'october'],
    ['key' => 11, 'month' => 'november'],
    ['key' => 12, 'month' => 'december'],
  ];

  // Company
  $company = $this->db->query(
    "SELECT * FROM companies WHERE erpId = ?",
    [$erpId]
  )->row_array();

  if (!$company) {
    show_error('Company not found', 404);
    return;
  }

  $companyId = $company['company_id'];

  // Employees
  $employees = $this->db->query(
    "SELECT * FROM m_pegawai
     WHERE company_id = ?
       AND startWorkingAt <= ?
       AND (endWorkingAt IS NULL OR endWorkingAt >= ?)",
    [$companyId, $akhirBulan, $awalBulan]
  )->result_array();

  $thpGrandTotal = 0;

  // Default employee data
  foreach ($employees as $index => $emp) {
    $employees[$index]['plus'] = [];
    $employees[$index]['minus'] = [];
  }

  // Stop here if there are no employees
  if (empty($employees)) {
    $data['employees'] = [];
    $data['thpGrandTotal'] = 0;

    if ($this->input->get('export') == 'excel') {
      $this->load->view('module/salary_record/excel', $data);
      return;
    }

    echo json_encode($data);
    return;
  }

  // Employee IDs and query placeholders
  $employeeIds = array_column($employees, 'pegawai_id');
  $placeholders = implode(',', array_fill(0, count($employeeIds), '?'));

  // Group query results by employee ID
  $groupByEmployee = function ($rows, $field = 'employee_id') {
    $result = [];

    foreach ($rows as $row) {
      $result[$row[$field]][] = $row;
    }

    return $result;
  };

  // =====================================================
  // 1. SALARY DEDUCTIONS
  // =====================================================

  $deductions = $this->db->query(
    "SELECT * FROM salary_deduction
     WHERE employee_id IN ($placeholders)
       AND date BETWEEN ? AND ?",
    array_merge($employeeIds, [$awalBulan, $akhirBulan])
  )->result_array();

  $deductionsByEmployee = $groupByEmployee($deductions);

  // =====================================================
  // 2. WARNINGS / PENALTIES
  // =====================================================

  $penalties = $this->db->query(
    "SELECT * FROM warning
     WHERE employeeId IN ($placeholders)
       AND (
         YEAR(expired) > ?
         OR (YEAR(expired) = ? AND MONTH(expired) >= ?)
       )",
    array_merge($employeeIds, [$year, $year, $month])
  )->result_array();

  $penaltiesByEmployee = $groupByEmployee($penalties, 'employeeId');

  // =====================================================
  // 3. EMPLOYEE BENEFITS
  // =====================================================

  $benefits = $this->db->query(
    "SELECT b.*, eb.employee_id
     FROM benefit b
     JOIN employee_benefit eb
       ON b.benefit_id = eb.benefit_id
     WHERE b.company_id = ?
       AND eb.employee_id IN ($placeholders)",
    array_merge([$companyId], $employeeIds)
  )->result_array();

  $benefitsByEmployee = $groupByEmployee($benefits);

  // =====================================================
  // 4. RECAP
  // =====================================================

  $recaps = $this->db->query(
    "SELECT * FROM recap
     WHERE employee_id IN ($placeholders)
       AND date BETWEEN ? AND ?
       AND required = 1",
    array_merge($employeeIds, [$awalBulan, $akhirBulan])
  )->result_array();

  $recapsByEmployee = $groupByEmployee($recaps);

  // =====================================================
  // 5. ATTENDANCE
  // =====================================================

  $absences = $this->db->query(
    "SELECT * FROM tx_absensi
     WHERE pegawai_id IN ($placeholders)
       AND tanggal_absen BETWEEN ? AND ?",
    array_merge($employeeIds, [$awalBulan, $akhirBulan])
  )->result_array();

  $absencesByEmployee = $groupByEmployee($absences, 'pegawai_id');

  // =====================================================
  // 6. ALLOWANCES
  // =====================================================

  $allowances = $this->db->query(
    "SELECT a.*, ea.employee_id
     FROM allowance a
     JOIN employee_allowance ea
       ON a.allowance_id = ea.allowance_id
     WHERE a.company_id = ?
       AND ea.employee_id IN ($placeholders)
       AND ea.payroll_period = ?",
    array_merge([$companyId], $employeeIds, [$awalBulan])
  )->result_array();

  $allowancesByEmployee = $groupByEmployee($allowances);

  // =====================================================
  // 7. REIMBURSEMENTS
  // =====================================================

  $reimbursements = $this->db->query(
    "SELECT rc.*, r.reimburse_name
     FROM reimburse_claim rc
     JOIN reimburse r
       ON r.reimburse_id = rc.reimburse_id
     WHERE rc.employee_id IN ($placeholders)
       AND DATE(rc.date) BETWEEN ? AND ?
       AND rc.status = ?",
    array_merge($employeeIds, [$awalBulan, $akhirBulan, 'approved'])
  )->result_array();

  $reimbursementsByEmployee = $groupByEmployee($reimbursements);

  // =====================================================
  // 8. PAYROLL CALCULATION
  // =====================================================

  foreach ($employees as $index => $emp) {
    $employeeId = $emp['pegawai_id'];

    $employeeDeductions = $deductionsByEmployee[$employeeId] ?? [];
    $employeePenalties = $penaltiesByEmployee[$employeeId] ?? [];
    $employeeBenefits = $benefitsByEmployee[$employeeId] ?? [];
    $employeeRecaps = $recapsByEmployee[$employeeId] ?? [];
    $employeeAbsences = $absencesByEmployee[$employeeId] ?? [];
    $employeeAllowances = $allowancesByEmployee[$employeeId] ?? [];
    $employeeReimbursements = $reimbursementsByEmployee[$employeeId] ?? [];

    // -------------------------------------------------
    // 8.1 Deduction calculation
    // -------------------------------------------------

    $deductionTotals = [
      'clockout_late' => 0,
      'clockout_forget' => 0,
      'alpha-2' => 0,
      'late_penalty' => 0,
      'sick' => 0,
      'penalty' => 0,
    ];

    $deductionTypes = [
      'clockout late penalty' => 'clockout_late',
      'clockout forget' => 'clockout_forget',
      'alpha-2' => 'alpha-2',
      'late penalty' => 'late_penalty',
      'denda sakit' => 'sick',
    ];

    foreach ($employeeDeductions as $d) {
      $type = $d['deduction_type'];

      if (isset($deductionTypes[$type])) {
        $key = $deductionTypes[$type];
        $deductionTotals[$key] += (float) $d['amount'];
      }
    }

    foreach ($employeePenalties as $p) {
      $deductionTotals['penalty'] += (float) $p['penalty'];
    }

    $deductionLabels = [
      'clockout_late' => 'Clockout Late Penalty',
      'clockout_forget' => 'Clockout Forget',
      'alpha-2' => 'Alpha-2',
      'late_penalty' => 'Late Penalty',
      'sick' => 'Denda sakit',
      'penalty' => 'Penalty',
    ];

    foreach ($deductionTotals as $key => $value) {
      $employees[$index]['minus'][] = [
        'name' => $deductionLabels[$key],
        'value' => $value,
      ];
    }

    // -------------------------------------------------
    // 8.2 Employee benefits
    // -------------------------------------------------

    foreach ($employeeBenefits as $b) {
      if ((float) $b['value'] > 0) {
        $employees[$index]['minus'][] = [
          'name' => $b['benefit_name'],
          'value' => (float) $b['value'],
        ];
      }
    }

    // -------------------------------------------------
    // 8.3 Attendance statistics
    // -------------------------------------------------

    $alphaCount = count(array_filter(
      $employeeRecaps,
      fn($r) => $r['isAlpha'] == 1
    ));

    $lateCount = count(array_filter(
      $employeeAbsences,
      fn($a) => $a['isLate'] == 1
    ));

    $recapCount = count($employeeRecaps);

    // -------------------------------------------------
    // 8.4 Allowance calculation
    // -------------------------------------------------

    foreach ($employeeAllowances as $a) {
      $value = (float) $a['value'];

      if ($value <= 0) {
        continue;
      }

      // Monthly allowance
      if ($a['period'] == 'monthly') {
        $eligible = true;

        if ($a['foa'] && $alphaCount > 0) {
          $eligible = false;
        }

        if ($a['fol'] && $lateCount > 0) {
          $eligible = false;
        }

        if ($eligible) {
          $employees[$index]['plus'][] = [
            'name' => $a['name'],
            'value' => $value,
          ];
        }
      }

      // Daily allowance
      if ($a['period'] == 'daily') {
        $eligibleDays = $recapCount;

        if ($a['boa']) {
          $eligibleDays -= $alphaCount;
        }

        $employees[$index]['plus'][] = [
          'name' => $a['name'],
          'value' => $value * $eligibleDays,
        ];
      }
    }

    // -------------------------------------------------
    // 8.5 Reimbursements
    // -------------------------------------------------

    foreach ($employeeReimbursements as $rmb) {
      $employees[$index]['plus'][] = [
        'name' => $rmb['reimburse_name'],
        'value' => (float) $rmb['value'],
      ];
    }

    // -------------------------------------------------
    // 8.6 Basic income
    // -------------------------------------------------

    $isFebruary = $month == 2;
    $isLeapYear = checkdate(2, 29, $year);

    $divisor = $isFebruary
      ? ($isLeapYear ? 24 : 25)
      : 25;

    $basicIncome = (float) $emp['salary'] / $divisor;

    // -------------------------------------------------
    // 8.7 Total income and deductions
    // -------------------------------------------------

    $totalPlus = array_sum(
      array_column($employees[$index]['plus'], 'value')
    );

    $totalMinus = array_sum(
      array_column($employees[$index]['minus'], 'value')
    );

    $income = ($recapCount * $basicIncome) + $totalPlus;

    $thp = $income - $totalMinus;

    $employees[$index]['totalPlus'] = $totalPlus;
    $employees[$index]['totalMinus'] = $totalMinus;
    $employees[$index]['income'] = $income;
    $employees[$index]['thp'] = $thp;

    $thpGrandTotal += $thp;
  }

  // =====================================================
  // 9. RESPONSE
  // =====================================================

  $data['employees'] = $employees;
  $data['thpGrandTotal'] = $thpGrandTotal;

  if ($this->input->get('export') == 'excel') {
    $this->load->view('module/salary_record/excel', $data);
    return;
  }

  echo json_encode($data);
}

}