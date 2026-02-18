<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="dark" data-sidebar="dark" data-sidebar-size="lg"
    data-bs-theme="light" data-preloader="enable" data-sidebar-visibility="show"
    data-layout-style="default" data-layout-width="fluid" data-layout-position="fixed">

<head>
    <meta charset="utf-8" />
    <title>{{ config('app.name') }} | {{ $title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">
    
    <!-- CSS -->
    <link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/font-awesome-all.min.css') }}" rel="stylesheet" type="text/css" />
    
    <!-- DataTable CSS -->
    <link rel="stylesheet" href="{{ asset('admin/datatables/1.11.5/css/dataTables.bootstrap5.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/datatables/responsive/2.2.9/css/responsive.bootstrap.min.css') }}" />
    
    <script src="{{ asset('admin/js/layout.js') }}"></script>
    @stack('styles')
</head>

<body>
    <div id="layout-wrapper">
        <x-admin.header />
        <x-admin.sidebar />

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-transparent">
                                <h4 class="mb-sm-0">{{ $heading }}</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ route('products.index') }}">Dashboard</a>
                                        </li>
                                        <li class="breadcrumb-item {{ isset($subheading) ? '' : 'active' }}">
                                            {{ $heading }}
                                        </li>
                                        @if(isset($subheading))
                                            <li class="breadcrumb-item active">{{ $subheading }}</li>
                                        @endif
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{ $slot }}

                </div>
            </div>
            <x-admin.footer />
        </div>
    </div>

    <button onclick="topFunction()" class="btn btn-primary btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>

    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="{{ asset('admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
    
    <!-- DataTable JS -->
    <script src="{{ asset('admin/datatables/1.11.5/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/datatables/1.11.5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin/datatables/responsive/2.2.9/js/dataTables.responsive.min.js') }}"></script>

    <!-- Form Helpers -->
    <script>
        $(document).ready(function () {
            // Cancel button - hide forms
            $("#btnCancel").click(function () {
                $("#addContainer").slideUp();
                $("#editContainer").slideUp();
                $(this).hide();
                $("#addToTable").show();
            });

            // Add button - show add form
            $("#addToTable").click(function (e) {
                e.preventDefault();
                $("#addContainer").slideDown();
                $("#editContainer").slideUp();
                $("#btnCancel").show();
            });
        });

        // Reset validation errors
        function resetErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('[class$="_err"]').text('');
        }

        // Display validation errors
        function printErrMsg(msg) {
            $.each(msg, function (key, value) {
                var field = key.replace('[]', '');
                $('.' + field + '_err').text(value[0]);
                $("[name='" + field + "']").addClass('is-invalid');
            });
        }

        // Show edit form
        function editFormBehaviour() {
            $("#addContainer").slideUp();
            $("#btnCancel").show();
            $("#addToTable").hide();
            $("#editContainer").slideDown();
            $("html, body").animate({ scrollTop: 0 }, "slow");
        }

        // Page reload helper
        function reloadPage() {
            window.location.reload();
        }
    </script>

    @stack('scripts')

</body>

</html>