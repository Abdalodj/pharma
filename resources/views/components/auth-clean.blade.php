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

    <!-- Custom CSS for clean auth pages like Sneat template -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Public Sans', sans-serif !important;
            margin: 0;
            padding: 0;
        }

        .authentication-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="smallGrid" width="8" height="8" patternUnits="userSpaceOnUse"><path d="M 8 0 L 0 0 0 8" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23smallGrid)"/></svg>');
            padding: 2rem 1rem;
        }

        .authentication-inner {
            max-width: 400px;
            width: 100%;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .app-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
        }

        .app-brand-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #696cff 0%, #8b5cf6 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .app-brand-logo::before {
            content: '💊';
            font-size: 18px;
        }

        .app-brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #384551;
            margin: 0;
        }

        .auth-title {
            font-size: 1.375rem;
            font-weight: 600;
            color: #384551;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .auth-subtitle {
            color: #a8aaae;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .form-label {
            font-size: 0.8125rem;
            font-weight: 500;
            color: #384551;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            border: 1px solid #d9dee3;
            border-radius: 6px;
            padding: 0.6875rem 0.875rem;
            font-size: 0.875rem;
            transition: all 0.15s ease;
            background: white;
            height: auto;
            width: 100%;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 0.125rem rgba(105, 108, 255, 0.25);
            outline: none;
        }

        .form-control::placeholder {
            color: #a8aaae;
            font-size: 0.875rem;
        }

        .btn-primary {
            background: linear-gradient(270deg, #696cff 0%, #8b5cf6 100%);
            border: none;
            border-radius: 6px;
            padding: 0.6875rem 1.375rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.15s ease;
            color: white;
            width: 100%;
            height: 38px;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(105, 108, 255, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .form-check-input {
            width: 1rem;
            height: 1rem;
            border: 1px solid #d9dee3;
            border-radius: 3px;
            margin-right: 0.5rem;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: #696cff;
            border-color: #696cff;
        }

        .form-check-label {
            font-size: 0.8125rem;
            color: #6f6b7d;
            margin-bottom: 0;
        }

        .text-primary {
            color: #696cff !important;
            text-decoration: none;
        }

        .text-primary:hover {
            color: #5a5fef !important;
            text-decoration: underline;
        }

        .text-muted {
            color: #a8aaae !important;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }

        .text-center {
            text-align: center !important;
        }

        .d-grid {
            display: grid !important;
        }

        .w-100 {
            width: 100% !important;
        }

        .fw-medium {
            font-weight: 500 !important;
        }

        .text-decoration-none {
            text-decoration: none !important;
        }

        .d-flex {
            display: flex !important;
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        .align-items-center {
            align-items: center !important;
        }

        .alert-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border-color: #badbcc;
            border: 1px solid transparent;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
        }

        .form-text {
            margin-top: 0.25rem;
            font-size: 0.75rem;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        /* Password toggle styles */
        .form-password-toggle {
            position: relative;
        }

        .form-password-toggle .input-group {
            position: relative;
        }

        .form-password-toggle .input-group-text {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            border: none;
            background: transparent;
            color: #a8aaae;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 0 0.875rem;
            z-index: 5;
        }

        .form-password-toggle .form-control {
            padding-right: 2.5rem;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .authentication-wrapper {
                padding: 1rem;
            }

            .auth-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Content -->
    <div class="authentication-wrapper">
        <div class="authentication-inner">
            <div class="auth-card">
                <!-- Logo -->
                <div class="app-brand">
                    <div class="app-brand-logo"></div>
                    <h1 class="app-brand-text">PharmaStock</h1>
                </div>
                <!-- /Logo -->

                {{ $slot }}

            </div>
        </div>
    </div>
    <!-- /Content -->

    <!-- Page JS -->
    @stack('scripts')
</body>
</html>
