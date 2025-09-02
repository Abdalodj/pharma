@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('build/assets/') }}" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Authentication' }} - {{ config('app.name', 'PharmaStock') }}</title>

    <meta name="description" content="Système de gestion de stock pharmaceutique" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom CSS for pharmacy theme -->
    <style>
        .auth-cover-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .auth-cover-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.5;
        }

        .pharmacy-brand {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .auth-card {
            box-shadow: 0 4px 25px 0 rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .pharma-icon {
            color: #667eea;
            text-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
        }

        .form-control {
            border: 2px solid #e7e7ff;
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .input-group-text {
            border: 2px solid #e7e7ff;
            border-left: none;
            background: transparent;
            cursor: pointer;
        }

        .auth-illustration {
            max-width: 300px;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.2));
        }

        .app-brand-link {
            transition: transform 0.3s ease;
        }

        .app-brand-link:hover {
            transform: scale(1.05);
        }

        .auth-cover-text {
            position: relative;
            z-index: 2;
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
                    <div class="auth-cover-bg d-flex justify-content-center align-items-center position-relative">
                        <div class="text-center auth-cover-text">
                            <div class="mb-4">
                                <i class="bx bx-plus-medical text-white" style="font-size: 4rem; opacity: 0.9;"></i>
                            </div>
                            <h2 class="text-white mb-3 fw-bold">Système de Gestion Pharmaceutique</h2>
                            <p class="text-white-50 fs-5 mb-4">Gestion moderne et sécurisée de votre stock pharmaceutique</p>
                            <div class="d-flex justify-content-center gap-4 text-white-50">
                                <div class="text-center">
                                    <i class="bx bx-shield-check fs-4 d-block mb-2"></i>
                                    <small>Sécurisé</small>
                                </div>
                                <div class="text-center">
                                    <i class="bx bx-trending-up fs-4 d-block mb-2"></i>
                                    <small>Performant</small>
                                </div>
                                <div class="text-center">
                                    <i class="bx bx-mobile fs-4 d-block mb-2"></i>
                                    <small>Responsive</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Left Text -->

                <!-- Authentication Content -->
                <div class="d-flex col-12 col-lg-5 align-items-center authentication-bg p-sm-5 p-4">
                    <div class="w-px-400 mx-auto auth-card p-4">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4">
                            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2 text-decoration-none">
                                <span class="app-brand-logo demo">
                                    <i class="bx bx-plus-medical fs-1 pharma-icon"></i>
                                </span>
                                <span class="app-brand-text demo text-body fw-bolder pharmacy-brand fs-3">PharmaStock</span>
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

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Page JS -->
    @stack('scripts')
</body>
</html>
