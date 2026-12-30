<!DOCTYPE html>
<?php 
  if (isset($htmlclasstemp)) {
    $htmlclasstemp = $htmlclasstemp;
  } else {
    $htmlclasstemp = 'layout-navbar-fixed layout-menu-fixed';
  }
?>
<html
  lang="en"
  class="light-style <?=$htmlclasstemp;?>"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?=base_url('assets/temp/');?>assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <?php if(strpos(base_url(), 'https://') !== false): ?>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
    <?php endif; ?>
    <title><?=$title;?></title>

    <meta name="author" content="https://carvellonic.com">
    <meta name="description" content="Sistem Manajemen Absensi Karyawan - LSS Absensi" />

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#696cff" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="apple-mobile-web-app-title" content="LSS Absensi" />
    <link rel="manifest" href="<?=base_url('manifest.json');?>" />
    <link rel="apple-touch-icon" href="<?=base_url('favicon.png');?>" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?=base_url('assets/temp/');?>assets/logo/favicon.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <!-- Icons -->
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/rtl/custom.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/swiper/swiper.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/formvalidation/dist/css/formValidation.min.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/tagify/tagify.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-select-bs5/select.bootstrap5.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/datatables-fixedheader-bs5/fixedheader.bootstrap5.css" />

    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/jquery-timepicker/jquery-timepicker.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/pickr/pickr-themes.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/pages/app-calendar.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/pages/page-auth.css" />
    <link rel="stylesheet" href="<?=base_url('assets/temp/');?>assets/vendor/css/pages/cards-advance.css" />
    <!-- Helpers -->
    <script src="<?=base_url('assets/temp/');?>assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <!-- <script src="<?=base_url('assets/temp/');?>assets/vendor/js/template-customizer.js"></script> -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="<?=base_url('assets/temp/');?>assets/vendor/libs/jquery/jquery.js"></script>
    <script src="<?=base_url('assets/temp/');?>assets/js/config.js"></script>
    <?php if (empty($htmlpagejs) || $htmlpagejs != 'auth'): ?>
    <script>
      tailwind.config = {
        corePlugins: {
          preflight: false,
        }
      }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php endif; ?>

    <style type="text/css">
      .customselectinput .select2-selection.select2-selection--single{
        border-radius: 0.375rem 0px 0px 0.375rem !important;
      }
      .customselectinput .bootstrap-select.noperex {
        width: 75px !important;
      }
      .customselectinput button {
        height: 38px !important;
        line-height: 22px !important;
        border-radius: 0.375rem 0px 0px 0.375rem !important;
      }

      .text-overflow-ellips {
        text-overflow: ellipsis;  
        white-space: nowrap;
        overflow: hidden;
      }

      .inner-htmlinfo,
      .inner-html-det {
        width: 100% !important;
      }

      .inner-htmlinfo img,
      .inner-html-det img {
        border-radius: 5px !important;
        width: 100%;
      }

      .inner-htmlinfo,
      .inner-html-det {
        margin-bottom: 10px !important;
        color: #333;
      }

      .inner-htmlinfo {
        max-height: 100px;
        overflow: hidden;
      }

      .inner-htmlinfo p {
        margin-bottom: 10px !important;
      }

      .inner-html-det p,
      .inner-html-det ul,
      .inner-html-det ol {
        font-weight: 500;
        color: #333;
      }

      .inner-html-det h1,
      .inner-html-det h1 strong,
      .inner-html-det strong h1 {
        font-size: 22px;
        font-weight: 600;
      }

      .inner-html-det h2,
      .inner-html-det h2 strong,
      .inner-html-det strong h2 {
        font-size: 20px;
        font-weight: 600;
      }

      .inner-html-det h3,
      .inner-html-det h3 strong,
      .inner-html-det strong h3 {
        font-size: 18px;
        font-weight: 600;
      }

      .inner-html-det h4,
      .inner-html-det h5,
      .inner-html-det h6,
      .inner-html-det h4 strong,
      .inner-html-det h5 strong,
      .inner-html-det h6 strong,
      .inner-html-det strong h4,
      .inner-html-det strong h5,
      .inner-html-det strong h6 {
        font-size: 16px;
        font-weight: 600;
      }

      .inner-html-det p,
      .inner-html-det h1,
      .inner-html-det h2,
      .inner-html-det h3,
      .inner-html-det h4,
      .inner-html-det h5,
      .inner-html-det h6,
      .inner-html-det ul,
      .inner-html-det ol {  
        margin-bottom: 10px !important;
      }

      .inner-htmlinfo table {
        width: 100% !important;
        margin-top:5px !important;
        margin-bottom:5px !important;
      }

      .inner-html-det table {
        width: 100% !important;
        margin-top:5px !important;
        margin-bottom:10px !important;
      }

      .inner-htmlinfo td,
      .inner-htmlinfo th,
      .inner-htmlinfo tr,
      .inner-html-det td,
      .inner-html-det th,
      .inner-html-det tr {
        padding-right:5px !important;
        padding-left:5px !important;
      }

      .inner-htmlinfo ol,
      .inner-html-det ol {
        padding-left: 25px !important;
      }


      .inner-htmlinfo ol li ul,
      .inner-html-det ol li ul {
        padding-left: 15px !important;
      }

      .inner-htmlinfo table tr td,
      .inner-html-det table tr td {
        padding: 5px !important;
      }
    </style>

    <!-- Mobile / responsive UX layer -->
    <style id="mobile-ux-layer">
      /* Cegah scroll horizontal global di layar kecil */
      html,
      body {
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
      }
      body {
        padding-left: env(safe-area-inset-left);
        padding-right: env(safe-area-inset-right);
      }
      .layout-page,
      .content-wrapper,
      .container-xxl,
      .container-p-y {
        max-width: 100%;
        min-width: 0;
      }
      .row > [class*="col-"] {
        min-width: 0;
      }
      .card,
      .card-body,
      .table-responsive,
      .dataTables_wrapper {
        min-width: 0;
        max-width: 100%;
      }

      /* Tablet & ponsel: menu, tombol sentuh, form */
      @media (max-width: 1199.98px) {
        .menu-item .menu-link,
        .menu-item a.menu-link {
          min-height: 44px;
          display: flex;
          align-items: center;
        }
        .menu-inner {
          padding-bottom: calc(1rem + env(safe-area-inset-bottom));
        }
      }

      @media (max-width: 991.98px) {
        .container-p-y {
          padding-left: 0.75rem !important;
          padding-right: 0.75rem !important;
          padding-top: 1rem !important;
          padding-bottom: 1rem !important;
        }
        .card-header,
        .card-body,
        .card-footer {
          padding-left: 1rem;
          padding-right: 1rem;
        }
        .btn {
          min-height: 42px;
        }
        .btn-sm {
          min-height: 38px;
        }
        .btn-icon,
        .btn.p-1 {
          min-width: 42px;
          min-height: 42px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
        }
        .input-group-text {
          min-height: 42px;
        }
        .form-control,
        .form-select,
        .select2-container .select2-search__field,
        .select2-selection--single .select2-selection__rendered,
        .tagify__input,
        .tagify__tag-text {
          font-size: 16px !important;
        }
        .form-control,
        .form-select {
          min-height: 44px;
        }
        textarea.form-control {
          min-height: 96px;
        }
        .select2-container--default .select2-selection--single {
          min-height: 44px;
          display: flex;
          align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
          line-height: 1.4;
          width: 100%;
        }
        .select2-container--default .select2-selection--multiple {
          min-height: 44px;
        }
        .select2-container {
          width: 100% !important;
          max-width: 100%;
        }
        .select2-dropdown {
          max-width: 100vw;
        }
        .form-check {
          min-height: 44px;
          display: flex;
          align-items: center;
          gap: 0.5rem;
        }
        .form-check-input {
          margin-top: 0;
          flex-shrink: 0;
        }
        .table {
          font-size: 0.8125rem;
        }
        .table th {
          white-space: nowrap;
        }
        .table td,
        .table th {
          vertical-align: middle;
          padding: 0.6rem 0.65rem;
        }
        .table td .text-truncate {
          white-space: normal !important;
          max-width: 100% !important;
        }
        .table-responsive,
        .card-datatable,
        .dataTables_wrapper,
        .dt-container {
          overflow-x: auto;
          -webkit-overflow-scrolling: touch;
        }
        .card-header .select2-container,
        .card-body .select2-container {
          max-width: 100%;
        }
        .card-body form.d-flex > .form-select,
        .card-body form.d-flex > .form-control,
        .card-body form.d-flex > .btn,
        .card-body form.d-flex > .form-check {
          flex: 1 1 100%;
          width: 100% !important;
          max-width: 100%;
        }
        .content-footer {
          padding-top: 1rem;
          padding-bottom: 1rem;
        }
        .footer-link {
          display: inline-block;
          padding: 0.5rem;
        }
      }

      @media (max-width: 767.98px) {
        /* Header card & baris filter: jangan berjejal dalam satu baris */
        .card-header.d-flex,
        .card-header.flex {
          flex-wrap: wrap;
          gap: 0.5rem;
        }
        .card-header.flex.flex-row,
        .card-header .flex.flex-row {
          flex-wrap: wrap;
        }
        .card-header form.flex.flex-row {
          flex-direction: column;
          align-items: stretch;
        }
        .card-header form.flex.flex-row > *,
        .card-header form.flex.flex-row > * > input,
        .card-header form.flex.flex-row > * > select {
          width: 100% !important;
          max-width: 100%;
          min-width: 0;
        }
        .card-header form.flex.flex-row button,
        .card-header form.flex.flex-row .btn {
          width: 100%;
        }
        .card-header .btn,
        .card-header a.btn {
          white-space: normal;
        }
        .card-header .btn {
          min-height: 42px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
        }
        .card-title {
          font-size: 1.05rem;
        }
        .card-header + .card,
        .card .card {
          border-radius: 0.75rem;
        }
        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6 {
          word-break: break-word;
        }
        .text-nowrap {
          white-space: normal !important;
        }
        .layout-navbar.navbar {
          padding-left: 0.75rem;
          padding-right: 0.75rem;
        }
        .navbar-dropdown .dropdown-menu {
          min-width: min(20rem, calc(100vw - 1.5rem));
          max-width: calc(100vw - 1.5rem);
        }
        .dropdown-menu {
          max-width: calc(100vw - 1rem);
        }
        .flatpickr-calendar {
          max-width: calc(100vw - 16px);
        }
        .flatpickr-calendar.open {
          left: 8px !important;
          right: 8px !important;
          margin: 0 auto;
        }
        .alert {
          padding: 0.75rem 1rem;
        }
      }

      @media (max-width: 575.98px) {
        /* Modal: nyaris full-width, bisa di-scroll, tombol aksi full-width */
        .modal-dialog {
          width: calc(100vw - 1rem) !important;
          max-width: calc(100vw - 1rem) !important;
          margin: 0.5rem auto !important;
        }
        .modal-dialog.modal-fullscreen {
          width: 100vw !important;
          max-width: 100vw !important;
          margin: 0 !important;
        }
        .modal-content {
          max-height: calc(100dvh - 1rem);
          overflow-y: auto;
          -webkit-overflow-scrolling: touch;
          overscroll-behavior: contain;
          border-radius: 0.85rem;
        }
        .modal-dialog.modal-fullscreen .modal-content {
          height: 100dvh;
          max-height: 100dvh;
          border-radius: 0;
        }
        .modal-body {
          padding: 1rem !important;
        }
        .modal-header,
        .modal-footer {
          padding: 0.75rem 1rem;
        }
        .modal-footer {
          position: sticky;
          bottom: 0;
          z-index: 2;
          flex-wrap: wrap;
          gap: 0.5rem;
          background-color: var(--bs-modal-bg, var(--bs-body-bg, #fff));
          border-top: 1px solid var(--bs-border-color, rgba(0, 0, 0, 0.12));
        }
        .modal-footer > * {
          margin: 0 !important;
          flex: 1 1 100%;
        }
        .modal-footer .btn {
          width: 100%;
        }
        .modal-header .btn-close {
          min-width: 44px;
          min-height: 44px;
          padding: 0.75rem;
          background-size: 0.9rem;
          margin: -0.5rem -0.5rem -0.5rem auto;
        }
        .modal-content.p-3,
        .modal-content.p-md-5 {
          padding: 1rem !important;
        }
        #photoViewerImg {
          max-width: 100% !important;
          max-height: 80dvh !important;
        }
        #photoViewerModal .modal-body {
          padding: 0 !important;
        }

        /* DataTables: kontrol menumpuk rapi */
        .dataTables_wrapper .row > div,
        .dt-container .row > div {
          width: 100% !important;
          flex: 1 1 100% !important;
          max-width: 100% !important;
        }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dt-length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dt-search {
          text-align: left !important;
          margin-bottom: 0.5rem;
        }
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dt-search label {
          width: 100%;
          display: block;
        }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dt-search input {
          width: 100% !important;
          margin-left: 0 !important;
          min-height: 42px;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dt-info {
          text-align: center !important;
          white-space: normal !important;
          padding: 0.75rem 0 0.25rem;
        }
        .dataTables_wrapper .dataTables_paginate,
        .dataTables_wrapper .dt-paging {
          text-align: center !important;
          padding-bottom: 0.5rem;
        }
        .dataTables_wrapper .dataTables_paginate .pagination,
        .dataTables_wrapper .dt-paging .pagination {
          flex-wrap: wrap;
          justify-content: center;
          gap: 2px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button,
        .dataTables_wrapper .dt-paging .paginate_button {
          min-width: 40px;
          min-height: 40px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          padding: 6px 10px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
          min-width: auto;
        }

        /* Halaman autentikasi */
        .authentication-wrapper .card-body {
          padding: 1.25rem 1rem !important;
        }
        .authentication-wrapper .app-brand-link {
          flex-wrap: wrap;
          justify-content: center;
          text-align: center;
        }
        .authentication-wrapper .app-brand-link span {
          font-size: 1.35rem !important;
        }

        /* Banner install PWA aman dari safe-area */
        #pwa-install-banner {
          width: calc(100% - 24px) !important;
          max-width: calc(100% - 24px) !important;
          bottom: calc(12px + env(safe-area-inset-bottom)) !important;
          padding: 12px 14px !important;
          gap: 10px !important;
        }
      }

      @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
          animation-duration: 0.01ms !important;
          animation-iteration-count: 1 !important;
          transition-duration: 0.01ms !important;
          scroll-behavior: auto !important;
        }
      }
    </style>
    
  </head>
