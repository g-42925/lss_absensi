<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($title) ?></title>
  <style>
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; font-family: Arial, sans-serif; color: #111827; }
    .toolbar { padding: 16px; display: flex; align-items: center; gap: 12px; }
    .toolbar button { border: 0; border-radius: 6px; padding: 10px 16px; color: white; background: #2563eb; cursor: pointer; }
    .toolbar .hint { color: #4b5563; font-size: 14px; }
    .print-sheet {
      width: 297mm;
      height: 210mm;
      display: grid;
      grid-template-columns: 148.5mm 148.5mm;
      overflow: hidden;
      background: white;
      break-after: page;
      page-break-after: always;
    }
    .print-sheet:last-child { break-after: auto; page-break-after: auto; }
    .slip-frame, .empty-slot { width: 148.5mm; height: 210mm; border: 0; }
    .slip-frame:first-child { border-right: 1px dashed #9ca3af; }
    @page { size: A4 landscape; margin: 0; }
    @media print {
      html, body { width: 297mm; margin: 0; padding: 0; }
      .toolbar { display: none !important; }
      .print-sheet { margin: 0; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <button id="printButton" type="button" onclick="window.print()" disabled>Cetak <?= count($slipUrls) ?> Slip</button>
    <span class="hint">Dua slip per lembar A4 landscape. Atur orientasi printer ke Landscape dan skala 100%.</span>
  </div>

  <?php foreach (array_chunk($slipUrls, 2) as $pageSlips): ?>
    <section class="print-sheet">
      <?php foreach ($pageSlips as $url): ?>
        <iframe class="slip-frame" src="<?= html_escape($url) ?>" title="Slip gaji"></iframe>
      <?php endforeach; ?>
      <?php if (count($pageSlips) === 1): ?>
        <div class="empty-slot"></div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>

  <script>
    const slipFrames = Array.from(document.querySelectorAll('.slip-frame'));
    let loadedFrames = 0;

    function markFrameLoaded(frame) {
      if (frame.dataset.loaded === 'true') return;
      frame.dataset.loaded = 'true';
      loadedFrames += 1;
      if (loadedFrames === slipFrames.length) {
        document.getElementById('printButton').disabled = false;
      }
    }

    slipFrames.forEach(frame => {
      frame.addEventListener('load', () => {
        markFrameLoaded(frame);
      }, { once: true });
      try {
        if (frame.contentDocument && frame.contentDocument.readyState === 'complete') {
          markFrameLoaded(frame);
        }
      } catch (error) {
        // Frame belum selesai atau tidak dapat diakses; event load akan menangani.
      }
    });
  </script>
</body>
</html>
