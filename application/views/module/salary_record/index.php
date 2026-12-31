<div class="min-h-screen bg-gray-100 p-6">
  <div class="mx-auto">
    
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-2 md:flex-row">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">
          Data Gaji Karyawan
        </h1>

        <p class="text-sm text-gray-500">
          Periode: <?= $period ?>
        </p>
      </div>
      <div class="ml-auto">
        <button type="submit" form="selectedSlipsForm" id="printSelectedSlips" disabled class="mr-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow disabled:cursor-not-allowed disabled:opacity-50">
          Cetak Slip Terpilih (<span id="selectedSlipCount">0</span>)
        </button>
        <select id="salaryMonth" onchange="filter()" class="rounded-md border border-gray-200 px-4 py-2 text-sm">
          <?php foreach($months as $month): ?>
            <option <?= $filter == $month['key'] ? 'selected' : '' ?> value="<?= $month['key'] ?>"><?= $month['month'] ?></option>
          <?php endforeach; ?>
        </select>
        <select id="salaryYear" onchange="filter()" class="rounded-md border border-gray-200 px-4 py-2 text-sm">
          <?php foreach($years as $availableYear): ?>
            <option value="<?= (int) $availableYear ?>" <?= (int) $year === (int) $availableYear ? 'selected' : '' ?>><?= (int) $availableYear ?></option>
          <?php endforeach; ?>
        </select>
        <button onclick="exportExcel()" class="rounded-md bg-black px-4 py-2 text-sm font-medium text-white shadow">
          Export Payroll
        </button>
      </div>
    </div>

    <form id="selectedSlipsForm" method="post" target="_blank" action="<?= base_url('salary_record/slip/'.$filter.'/selected?year='.$year) ?>"></form>

    <!-- Table -->
    <div class="overflow-x-auto rounded-md bg-white shadow">
      <table class="min-w-full border-collapse">
        
        <!-- Head -->
        <thead class="bg-gray-50">
          <tr class="border-b">
            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              <input type="checkbox" id="selectAllSlips" aria-label="Pilih semua slip">
            </th>
            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Karyawan
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Status
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Nik
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Alamat
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Masa kerja
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Gaji Pokok
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Pendapatan
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Potongan
            </th>

            <th class="px-4 py-4 text-left text-sm font-semibold text-gray-700">
              Total
            </th>

            <th class="px-4 py-4">
              ...
            </th>
          </tr>
        </thead>

        <!-- Body -->
        <tbody class="divide-y divide-gray-100">
          <?php foreach($employees as $index => $emp): ?>
            <tr>
              <td class="px-4 py-4">
                <input type="checkbox" class="slip-checkbox" name="employee_ids[]" value="<?= (int) $emp['pegawai_id'] ?>" form="selectedSlipsForm" aria-label="Pilih slip <?= html_escape($emp['nama_pegawai']) ?>">
              </td>
              <td class="px-4 py-4">
                <div>
                  <p class="font-semibold text-gray-800">
                    <?= $emp['nama_pegawai'] ?>
                  </p>

                  <p class="text-sm text-gray-500">
                    ID: <?= $emp['id_pegawai'] ?>
                  </p>
                </div>
              </td>
              <td class="px-4 py-4">
                <?= $emp['married'] ?>
              </td>
              <td class="px-4 py-4 cursor-pointer" title="Click to show/hide NIK" onclick="this.querySelector('.nik-hidden').classList.toggle('hidden'); this.querySelector('.nik-value').classList.toggle('hidden');">
                <span class="nik-hidden text-gray-400 select-none">******</span>
                <span class="nik-value hidden"><?= $emp['nik'] ?></span>
              </td>
              <td class="px-4 py-4">
                <?= $emp['address'] ?>
              </td>
              <?php if($emp['status_pegawai'] == 'contract'): ?>
                <td class="px-4 py-4">
                  <div class="space-y-1 text-sm">
                    <div class="flex justify-between gap-6">
                      <span class="text-gray-500">Mulai</span>
                      <span><?= $emp['contract_start_date'] ?></span>
                    </div>

                    <div class="flex justify-between gap-6">
                      <span class="text-gray-500">Berakhir</span>
                      <span><?= $emp['contract_end_date'] ?></span>
                    </div>
                  </div>
                </td>                  
              <?php else: ?>
                <td class="px-4 py-4">
                  <div class="space-y-1 text-sm">
                    <div class="flex justify-between gap-6">
                      <span class="text-gray-500">Mulai</span>
                      <span>-</span>
                    </div>

                    <div class="flex justify-between gap-6">
                      <span class="text-gray-500">Berakhir</span>
                      <span>-</span>
                    </div>
                  </div>
                </td>             
              <?php endif; ?>
              <td class="px-4 py-4">
                <?= number_format($emp['salary']) ?>
              </td>
              <td class="px-4 py-4">
                <div class="space-y-1 text-sm">
                  <?= $emp['income'] ?>
                </div>
              </td>
              <td class="px-4 py-4">
                <div class="space-y-1 text-sm">
                  <?= $emp['totalMinus'] ?>
                </div>
              </td>
              <td class="px-4 py-4">
                  <?= number_format($emp['thp']) ?>
              </td>
              <td class="px-4 py-4">
                <a href="<?= base_url('salary_record/slip/'.$filter.'/'.$emp['pegawai_id'].'?year='.$year) ?>" class="">
                  <i class="ti ti-checklist"></i>
                </a>
              </td>
            </tr>



          <?php endforeach; ?>
          <!-- ROW 1 -->


        </tbody>
      </table>
    </div>

  </div>
</div>

<script>
  const slipCheckboxes = Array.from(document.querySelectorAll('.slip-checkbox'));
  const selectAllSlips = document.getElementById('selectAllSlips');
  const printSelectedSlips = document.getElementById('printSelectedSlips');
  const selectedSlipCount = document.getElementById('selectedSlipCount');

  function updateSelectedSlips() {
    const selectedCount = slipCheckboxes.filter(checkbox => checkbox.checked).length;
    selectedSlipCount.textContent = selectedCount;
    printSelectedSlips.disabled = selectedCount === 0;
    selectAllSlips.checked = slipCheckboxes.length > 0 && selectedCount === slipCheckboxes.length;
    selectAllSlips.indeterminate = selectedCount > 0 && selectedCount < slipCheckboxes.length;
  }

  slipCheckboxes.forEach(checkbox => checkbox.addEventListener('change', updateSelectedSlips));
  selectAllSlips.addEventListener('change', () => {
    slipCheckboxes.forEach(checkbox => { checkbox.checked = selectAllSlips.checked; });
    updateSelectedSlips();
  });

  function filter(){
    let month = parseInt(document.getElementById('salaryMonth').value, 10);
    const year = parseInt(document.getElementById('salaryYear').value, 10);
    const currentYear = <?= (int) date('Y') ?>;
    const currentMonth = <?= (int) date('n') ?>;
    if (year === currentYear && (month < Math.max(1, currentMonth - 1) || month > currentMonth)) {
      month = currentMonth;
    }
    window.location.href = "<?= base_url('salary_record/filter/') ?>" + month + "/" + year;
  }
  function exportExcel(){
    const month = document.getElementById('salaryMonth').value;
    const year = document.getElementById('salaryYear').value;
    window.location.href = "<?= base_url('salary_record/filter/') ?>" + month + "/" + year + "?export=excel";
  }
</script>