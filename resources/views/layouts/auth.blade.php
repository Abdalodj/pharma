<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('build/assets/') }}" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Authentication' }} - {{ config('app.name', 'PharmaStock') }}</title>

    <meta name="description" content="Système de gestion de stock pharmaceutique" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('build/assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/css/rtl/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/vendor/css/pages/page-auth.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('build/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('build/assets/js/config.js') }}"></script>

    <!-- Custom CSS for pharmacy theme -->
    <style>
        .auth-cover-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .pharmacy-brand {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .auth-card {
            box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        .pharma-icon {
            color: #667eea;
        }
    </style>
</head>

<body>
    <!-- Content -->
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-cover">
            <!-- Authentication Cover Background -->
            <div class="authentication-inner row m-0">
                <!-- Left Text -->
                <div class="d-none d-lg-flex col-lg-7 p-0">
                    <div class="auth-cover-bg d-flex justify-content-center align-items-center">
                        <img src="{{ asset('build/assets/img/illustrations/auth-login-illustration-light.png') }}"
                             alt="auth-login-cover"
                             class="img-fluid my-5 auth-illustration"
                             data-app-light-img="illustrations/auth-login-illustration-light.png"
                             data-app-dark-img="illustrations/auth-login-illustration-dark.png" />
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <h3 class="text-white mb-2">Système de Gestion Pharmaceutique</h3>
                            <p class="text-white-50 mb-0">Gestion moderne et sécurisée de votre stock pharmaceutique</p>
                        </div>
                    </div>
                </div>
                <!-- /Left Text -->

                <!-- Authentication Content -->
                <div class="d-flex col-12 col-lg-5 align-items-center authentication-bg p-sm-5 p-4">
                    <div class="w-px-400 mx-auto">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4">
                            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2 text-decoration-none">
                                <span class="app-brand-logo demo">
                                    <i class="bx bx-plus-medical fs-1 pharma-icon"></i>
                                </span>
                                <span class="app-brand-text demo text-body fw-bolder pharmacy-brand">PharmaStock</span>
                            </a>
                        </div>
                        <!-- /Logo -->

                        {{ $slot }}

                    </div>
                </div>
                <!-- /Authentication Content -->
            </div>
        </div>
    </div>
    <!-- /Content -->

    <!-- Core JS -->
    <script src="{{ asset('build/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('build/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('build/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('build/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    @stack('scripts')
</body>
</html>
