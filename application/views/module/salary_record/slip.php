<style>
  /* Lembar slip: setengah A4 (A5) = 148mm x 210mm potret.
     Ukuran & font memakai satuan nyata (mm/pt) agar hasil cetak
     sama dengan tampilan. */
  .slip-sheet {
    width: 148mm;
    height: 210mm;
    overflow: hidden;
    padding: 8mm 9mm;
    background: #fff;
    color: #111827;
    font-size: 8.5pt;
    line-height: 1.35;
  }

  #slipContent { width: 100%; }

  .slip-header       { display: flex; align-items: center; justify-content: center; gap: 4mm; }
  .slip-logo         { width: 18mm; height: 18mm; flex: none; object-fit: contain; }
  .slip-company-info { text-align: left; }
  .slip-company   { font-size: 13pt; font-weight: 700; line-height: 1.15; }
  .slip-address   { font-size: 7pt; color: #6b7280; }
  .slip-title     { font-size: 10pt; font-weight: 700; letter-spacing: 0.12em; }
  .slip-sub       { font-size: 7.5pt; color: #6b7280; }
  .slip-label     { font-size: 7pt; color: #6b7280; }
  .slip-value     { font-size: 8.5pt; font-weight: 600; }
  .slip-section   { font-size: 8pt; font-weight: 700; letter-spacing: 0.06em; }
  .slip-row       { font-size: 8.5pt; padding: 1pt 0; }
  .slip-total     { font-size: 8.5pt; font-weight: 700; }
  .slip-thp-label { font-size: 8pt; font-weight: 600; letter-spacing: 0.04em; }
  .slip-thp       { font-size: 14pt; font-weight: 700; }
  .slip-num       { font-variant-numeric: tabular-nums; }

  <?php if (!empty($batchEmbed)): ?>
  html, body { width: 148mm; min-width: 148mm; margin: 0; padding: 0; overflow: hidden; }
  .container-xxl { width: 148mm !important; max-width: 148mm !important; margin: 0 !important; padding: 0 !important; }
  .slip-sheet { margin: 0 !important; border-radius: 0 !important; box-shadow: none !important; }
  .no-print { display: none !important; }
  <?php endif; ?>

  @media screen and (max-width: 640px) {
    .container-xxl .mx-auto { max-width: 100% !important; }
    .slip-sheet {
      width: 100%;
      height: auto;
      min-height: 0;
      padding: 5mm 4mm;
    }
    .slip-sheet .flex.gap-4 { gap: 0.75rem; }
  }

  @media print {
    @page {
      size: <?= !empty($batchEmbed) ? 'auto' : '148mm 210mm' ?>; /* A5 untuk cetak tunggal */
      margin: 0;
    }

    html, body {
      width: 148mm;
      background: #fff !important;
    }

    body * {
      visibility: hidden;
    }

    #printArea, #printArea * {
      visibility: visible;
    }

    #printArea {
      position: absolute;
      left: 0;
      top: 0;
      width: 148mm;
      height: 210mm;
      overflow: hidden;
      margin: 0;
      padding: 8mm 9mm;
      border-radius: 0 !important;
      box-shadow: none !important;
    }

    .no-print {
      display: none !important;
    }
  }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mx-auto" style="max-width: 148mm;">
    <div class="flex justify-end mb-4 no-print">
      <button onclick="window.print()"
          class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
        Cetak / Print
      </button>
    </div>

    <div class="slip-sheet rounded-2xl shadow mx-auto" id="printArea">
      <div id="slipContent">
      <!-- Header -->
      <div class="text-center border-b-2 border-gray-900 pb-2 mb-2">
        <div class="slip-header">
          <img class="slip-logo" src="<?= base_url('assets/temp/assets/logo/client/logo_5.png'); ?>" alt="Logo perusahaan">
          <div class="slip-company-info">
            <div class="slip-company"><?= $cmp['company_name'] ?></div>
            <div class="slip-address"><?= $cmp['address'] ?></div>
          </div>
        </div>
      </div>

      <!-- Judul -->
      <div class="text-center mb-3">
        <div class="slip-title">SLIP GAJI KARYAWAN</div>
        <div class="slip-sub">Periode: <?= $periode ?></div>
      </div>

      <!-- Employee Info -->
      <div class="grid grid-cols-2 gap-x-4 gap-y-1 border border-gray-300 rounded p-2 mb-3">
        <div class="flex gap-1">
          <span class="slip-label" style="width: 58pt;">Nama</span>
          <span class="slip-value flex-1 min-w-0"><?= $emp['nama_pegawai'] ?></span>
        </div>
        <div class="flex gap-1">
          <span class="slip-label" style="width: 58pt;">NIK</span>
          <span class="slip-value flex-1 min-w-0"><?= $emp['nik'] ?></span>
        </div>
        <div class="flex gap-1">
          <span class="slip-label" style="width: 58pt;">Jabatan</span>
          <span class="slip-value flex-1 min-w-0"><?= $pst['name'] ?></span>
        </div>
        <div class="flex gap-1">
          <span class="slip-label" style="width: 58pt;">No. Pegawai</span>
          <span class="slip-value flex-1 min-w-0"><?= $emp['nomor_pegawai'] ?></span>
        </div>
      </div>

      <!-- Earnings & Deductions -->
      <div class="flex gap-4 mb-3">
        <!-- Earnings -->
        <div class="w-1/2">
          <div class="slip-section">PENGHASILAN</div>
          <div class="border-t border-gray-800 mt-1 mb-1"></div>
          <table class="w-full">
            <tbody>
              <tr class="slip-row align-top">
                <td>Gaji Pokok</td>
                <td class="text-right slip-num whitespace-nowrap"><?= number_format($emp['income'], 2) ?></td>
              </tr>
              <?php foreach ($emp['plus'] as $i): ?>
                <tr class="slip-row align-top">
                  <td><?= $i['name'] ?></td>
                  <td class="text-right slip-num whitespace-nowrap"><?= number_format($i['value'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr class="slip-total border-t border-gray-400">
                <td style="padding-top: 3pt;">TOTAL (A)</td>
                <td class="text-right slip-num whitespace-nowrap" style="padding-top: 3pt;"><?= number_format($emp['totalPlus'], 2) ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Deductions -->
        <div class="w-1/2">
          <div class="slip-section">POTONGAN</div>
          <div class="border-t border-gray-800 mt-1 mb-1"></div>
          <table class="w-full">
            <tbody>
              <?php foreach ($emp['minus'] as $b): ?>
                <tr class="slip-row align-top">
                  <td><?= $b['name'] ?></td>
                  <td class="text-right slip-num whitespace-nowrap"><?= number_format($b['value'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr class="slip-total border-t border-gray-400">
                <td style="padding-top: 3pt;">TOTAL (B)</td>
                <td class="text-right slip-num whitespace-nowrap" style="padding-top: 3pt;"><?= number_format($emp['totalMinus'], 2) ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Take Home Pay -->
      <div class="bg-gray-900 text-white rounded flex justify-between items-center px-3 py-2 mb-4">
        <span class="slip-thp-label">PENERIMAAN BERSIH (A - B)</span>
        <span class="slip-thp slip-num"><?= number_format($emp['thp'], 2) ?></span>
      </div>

      <!-- Signature -->
      <div class="flex justify-between items-end mt-6">
        <div class="text-center">
          <div class="slip-label mb-10">Penerima</div>
          <div class="border-b border-gray-400" style="width: 40mm;"></div>
          <div class="slip-value" style="font-size: 8pt;"><?= $emp['nama_pegawai'] ?></div>
        </div>
      </div>
      </div>
    </div>
  </div>
</div>

<script>
  /* Pastikan isi slip (termasuk tanda tangan) selalu muat di lembar
     setengah A4: kalau lebih tinggi dari area cetak, isi disusutkan. */
  (function () {
    function fitSlip() {
      var sheet = document.getElementById('printArea');
      var content = document.getElementById('slipContent');
      if (!sheet || !content) return;
      content.style.zoom = '';
      var cs = window.getComputedStyle(sheet);
      var avail = sheet.clientHeight
        - parseFloat(cs.paddingTop || 0)
        - parseFloat(cs.paddingBottom || 0);
      var needed = content.scrollHeight;
      if (avail > 0 && needed > avail) {
        content.style.zoom = Math.max(0.5, avail / needed).toFixed(3);
      }
    }
    window.addEventListener('load', fitSlip);
    window.addEventListener('resize', fitSlip);
    window.addEventListener('beforeprint', fitSlip);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitSlip);
  })();
</script>
