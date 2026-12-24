<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SD Negeri 6 Lengkong</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1a6fc4;
            --primary-dark: #124e8a;
            --primary-light: #4f9dde;
            --primary-pale: #e8f2fb;
            --secondary: #f5a623;
            --accent: #27ae60;
            --dark: #1a2d45;
            --dark-medium: #2c4060;
            --medium: #4a6080;
            --light: #8aa3bb;
            --bg-body: #f4f8fc;
            --white: #ffffff;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --success: #16a34a;
            --success-bg: #f0fdf4;
            --font-heading: 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Nunito', sans-serif;
            --radius-md: 0.75rem;
            --radius-lg: 1.25rem;
            --shadow-sm: 0 2px 8px rgba(26, 111, 196, 0.06);
            --shadow-card: 0 4px 20px rgba(26, 111, 196, 0.08);
            --shadow-hover: 0 8px 30px rgba(26, 111, 196, 0.16);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-body);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        /* Top Header Navbar */
        .dash-nav {
            background: var(--white);
            border-bottom: 1px solid #dce8f4;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .dash-nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--dark);
        }

        .brand-logo-icon {
            width: 44px;
            height: 44px;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(26, 111, 196, 0.12);
            padding: 3px;
        }

        .brand-logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--dark);
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 600;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background: var(--primary-pale);
            padding: 0.45rem 0.85rem;
            border-radius: 2rem;
            border: 1px solid #d0e3f5;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .user-name {
            font-family: var(--font-heading);
            font-size: 0.825rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        .user-role-tag {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .role-admin { color: #d97706; }
        .role-guru { color: #0284c7; }
        .role-kepala_sekolah { color: #7c3aed; }
        .role-siswa { color: #16a34a; }

        .btn-view-site {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.85rem;
            background: #ffffff;
            border: 1px solid #d1d9e2;
            border-radius: var(--radius-md);
            color: var(--dark-medium);
            text-decoration: none;
            font-size: 0.825rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-view-site:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-pale);
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.9rem;
            background: var(--danger-bg);
            border: 1px solid #fecaca;
            border-radius: var(--radius-md);
            color: var(--danger);
            font-family: var(--font-heading);
            font-size: 0.825rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        /* Main Container */
        .main-container {
            max-width: 1200px;
            width: 100%;
            margin: 2rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* Banner Welcome */
        .dash-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: var(--radius-lg);
            padding: 2rem 2.25rem;
            color: var(--white);
            box-shadow: var(--shadow-card);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .dash-banner::after {
            content: '';
            position: absolute;
            right: -30px;
            bottom: -50px;
            width: 220px;
            height: 220px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }

        .banner-content {
            position: relative;
            z-index: 1;
        }

        .banner-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            padding: 0.35rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
        }

        .banner-title {
            font-family: var(--font-heading);
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 0.5rem;
        }

        .banner-sub {
            font-size: 0.95rem;
            opacity: 0.9;
            max-width: 600px;
        }

        /* Flash Alerts */
        .alert {
            padding: 0.85rem 1.25rem;
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid #bbf7d0;
            color: var(--success);
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid #fecaca;
            color: var(--danger);
        }

        /* Stat Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-card);
            border: 1px solid #e2edf7;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon.blue { background: #e0f2fe; color: #0284c7; }
        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.amber { background: #fef3c7; color: #d97706; }
        .stat-icon.purple { background: #f3e8ff; color: #7c3aed; }

        .stat-label {
            font-size: 0.825rem;
            color: var(--medium);
            font-weight: 600;
        }

        .stat-value {
            font-family: var(--font-heading);
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }

        /* Card Section */
        .dash-card {
            background: var(--white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            border: 1px solid #e2edf7;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
        }

        .card-header-dash {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid #e8f0f8;
        }

        .card-title-dash {
            font-family: var(--font-heading);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        .dash-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .dash-table th {
            text-align: left;
            padding: 0.75rem 1rem;
            background: var(--bg-body);
            color: var(--medium);
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .dash-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #edf2f7;
            color: var(--dark);
        }

        .dash-table tr:last-child td {
            border-bottom: none;
        }

        .dash-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .dash-table tbody tr:hover {
            background-color: #f8fbfe;
        }

        .role-pill {
            display: inline-block;
            padding: 0.25rem 0.65rem;
            border-radius: 1rem;
            font-size: 0.725rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-pill.admin { background: #fef3c7; color: #b45309; }
        .role-pill.guru { background: #e0f2fe; color: #0369a1; }
        .role-pill.kepala_sekolah { background: #f3e8ff; color: #6d28d9; }
        .role-pill.siswa { background: #dcfce7; color: #15803d; }

        /* Custom Pagination */
        .custom-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            padding-top: 1.25rem;
        }

        .pagination-info {
            font-size: 0.85rem;
            color: var(--medium);
            font-family: var(--font-body);
        }

        .pagination-bold {
            font-weight: 700;
            color: var(--dark);
        }

        .pagination-nav {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            background: var(--white);
            border: 1px solid #d1d9e2;
            border-radius: var(--radius-md);
            color: var(--dark-medium);
            font-family: var(--font-heading);
            font-size: 0.825rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .page-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-pale);
        }

        .page-btn-disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background: #f1f5f9;
            color: var(--light);
            border-color: #e2e8f0;
            box-shadow: none;
        }

        .page-btn-disabled:hover {
            border-color: #e2e8f0;
            color: var(--light);
            background: #f1f5f9;
        }

        .page-numbers {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .page-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 0.5rem;
            background: var(--white);
            border: 1px solid #d1d9e2;
            border-radius: var(--radius-md);
            color: var(--dark-medium);
            font-family: var(--font-heading);
            font-size: 0.825rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .page-number:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-pale);
        }

        .page-number-active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(26, 111, 196, 0.25);
        }

        .page-number-active:hover {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        .page-dots {
            border: none;
            background: transparent;
            color: var(--light);
            cursor: default;
        }

        /* Global SVG protection for pagination & nav */
        .pagination svg,
        nav[role="navigation"] svg,
        .custom-pagination svg {
            width: 1rem !important;
            height: 1rem !important;
            max-width: 16px;
            max-height: 16px;
            flex-shrink: 0;
            display: inline-block;
            vertical-align: middle;
        }

        @media (max-width: 640px) {
            .custom-pagination {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .pagination-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* Footer */
        .dash-footer {
            background: var(--white);
            border-top: 1px solid #dce8f4;
            padding: 1.25rem 1.5rem;
            text-align: center;
            font-size: 0.825rem;
            color: var(--medium);
            margin-top: auto;
        }

        /* Form Controls & Buttons */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.45rem;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1px solid #d1d9e2;
            border-radius: var(--radius-md);
            font-family: var(--font-body);
            font-size: 0.9rem;
            color: var(--dark);
            background-color: var(--white);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 111, 196, 0.15);
        }

        .form-control.is-invalid {
            border-color: var(--danger) !important;
            background-color: #fff8f8;
        }

        .invalid-feedback {
            display: block;
            color: var(--danger);
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.35rem;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            border: none;
            border-radius: var(--radius-md);
            padding: 0.75rem 1.75rem;
            font-family: var(--font-heading);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(26, 111, 196, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(26, 111, 196, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 768px) {
            .dash-nav-container {
                flex-direction: column;
                align-items: flex-start;
            }
            .nav-actions {
                width: 100%;
                justify-content: space-between;
                flex-wrap: wrap;
            }
            .dash-banner {
                flex-direction: column;
                align-items: flex-start;
                padding: 1.5rem;
            }
        }

        /* Layout Grid with Sidebar */
        .dash-layout-grid {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 1.75rem;
            align-items: start;
            width: 100%;
        }

        .dash-sidebar {
            background: var(--white);
            border-radius: var(--radius-md);
            border: 1px solid #dce8f4;
            box-shadow: var(--shadow-sm);
            padding: 1.25rem 1rem;
            position: sticky;
            top: 5rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .sidebar-user-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0.85rem;
            background: linear-gradient(135deg, #f0f7fe 0%, #e8f2fc 100%);
            border-radius: var(--radius-md);
            margin-bottom: 0.75rem;
            border: 1px solid #d4e4f5;
        }

        .sidebar-user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 1rem;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(26, 111, 196, 0.2);
        }

        .sidebar-user-meta {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        .sidebar-user-name {
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-group-title {
            display: block;
            font-size: 0.675rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: var(--light);
            margin: 0.5rem 0 0.35rem 0.5rem;
            text-transform: uppercase;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.85rem;
            border-radius: var(--radius-md);
            color: var(--dark-medium);
            text-decoration: none;
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
        }

        .sidebar-nav-item:hover {
            background: var(--primary-pale);
            color: var(--primary);
        }

        .sidebar-nav-item.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(26, 111, 196, 0.25);
        }

        .sidebar-nav-item svg {
            flex-shrink: 0;
        }

        .sidebar-badge {
            margin-left: auto;
            font-size: 0.65rem;
            background: #dcfce7;
            color: #15803d;
            padding: 0.15rem 0.5rem;
            border-radius: 1rem;
            font-weight: 700;
        }

        .sidebar-nav-item.active .sidebar-badge {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .sidebar-sub-menu {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            margin: 0.15rem 0 0.5rem 1rem;
            padding-left: 0.65rem;
            border-left: 2px solid #e0ecf8;
        }

        .sidebar-sub-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.6rem;
            border-radius: 0.4rem;
            font-size: 0.8rem;
            color: var(--medium);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .sidebar-sub-item:hover {
            color: var(--primary);
            background: #f0f7fd;
        }

        .sidebar-sub-item.sub-active {
            color: var(--primary);
            font-weight: 700;
            background: var(--primary-pale);
        }

        .sub-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--light);
            flex-shrink: 0;
        }

        .sidebar-sub-item.sub-active .sub-dot {
            background: var(--primary);
        }

        .dash-content-area {
            min-width: 0;
            width: 100%;
        }

        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            width: 100%;
            padding: 0.6rem 0.85rem;
            border-radius: var(--radius-md);
            color: var(--danger);
            background: transparent;
            border: 1px solid transparent;
            font-family: var(--font-heading);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            margin-top: 0.25rem;
            transition: all 0.2s ease;
        }

        .sidebar-logout-btn:hover {
            background: var(--danger-bg);
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .sidebar-logout-btn svg {
            flex-shrink: 0;
        }

        .btn-dash {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border-radius: var(--radius-md);
            font-family: var(--font-heading);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-dash-outline {
            background: #ffffff;
            border: 1px solid #d1d9e2;
            color: var(--dark-medium);
        }

        .btn-dash-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-pale);
        }

        .btn-dash-primary {
            background: var(--primary);
            border: 1px solid var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(26, 111, 196, 0.2);
        }

        .btn-dash-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #ffffff;
        }

        @media (min-width: 1024px) {
            .admin-stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 960px) {
            .dash-layout-grid {
                grid-template-columns: 1fr;
            }
            .dash-sidebar {
                position: static;
                margin-bottom: 1.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $isAdminDashboard = View::hasSection('isAdminDashboard') || request()->routeIs('admin.dashboard');
@endphp

    {{-- Top Navbar --}}
    <nav class="dash-nav">
        <div class="dash-nav-container">
            <a href="{{ route('home') }}" class="brand-link">
                <div class="brand-logo-icon">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SDN 6 Lengkong">
                </div>
                <div class="brand-text">
                    <span class="brand-name">SD Negeri 6 Lengkong</span>
                    <span class="brand-sub">Portal Sistem Akademik &amp; Administrasi</span>
                </div>
            </a>

            <div class="nav-actions">
                <div class="user-badge">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->nama }}</span>
                        <span class="user-role-tag role-{{ Auth::user()->role }}">
                            {{ str_replace('_', ' ', Auth::user()->role) }}
                        </span>
                    </div>
                </div>

                @if(!$isAdminDashboard)
                <a href="{{ route('dashboard') }}" class="btn-view-site" style="{{ request()->routeIs('*.dashboard') ? 'background: var(--primary-pale); border-color: var(--primary); color: var(--primary); font-weight:700;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    Dashboard
                </a>

                {{-- Menu E-Course pada Header (Guru & Siswa) --}}
                @if(Auth::user() && in_array(Auth::user()->role, ['guru', 'siswa'], true))
                <a href="{{ Auth::user()->role === 'guru' ? route('guru.ecourse.index') : route('siswa.ecourse.index') }}" 
                   class="btn-view-site" 
                   id="headerECourseBtn"
                   style="{{ request()->routeIs('*.ecourse.*') ? 'background: var(--primary-pale); border-color: var(--primary); color: var(--primary); font-weight:700;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                        <path d="M4.25 10.518V13.5a1.25 1.25 0 00.75 1.152l4.5 1.8a1.25 1.25 0 001 0l4.5-1.8a1.25 1.25 0 00.75-1.152v-2.982l-4.5 2.11a2.25 2.25 0 01-1.996 0l-4.504-2.11z" />
                    </svg>
                    E-Course
                </a>
                @endif

                @if(Auth::user() && Auth::user()->role !== 'siswa')
                <a href="{{ route('arsip.index') }}" class="btn-view-site" style="{{ request()->routeIs('arsip.*') ? 'background: var(--primary-pale); border-color: var(--primary); color: var(--primary); font-weight:700;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path d="M2 3a1 1 0 011-1h10a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V3z" />
                        <path fill-rule="evenodd" d="M13 6H3v10a2 2 0 002 2h6a2 2 0 002-2V6zm-5 3a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 018 9zm3 0a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0111 9z" clip-rule="evenodd" />
                    </svg>
                    Arsip Dokumen
                </a>
                @endif

                @if(Auth::user() && Auth::user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="btn-view-site" style="{{ request()->routeIs('admin.users.*') ? 'background: var(--primary-pale); border-color: var(--primary); color: var(--primary); font-weight:700;' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                    </svg>
                    Manajemen Akun
                </a>
                @endif

                <a href="{{ route('home') }}" class="btn-view-site">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                        <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 002 4.25v11.5A2.25 2.25 0 004.25 18h11.5A2.25 2.25 0 0018 15.75V4.25A2.25 2.25 0 0015.75 2H4.25zm4.03 6.28a.75.75 0 00-1.06-1.06L4.97 9.47a.75.75 0 000 1.06l2.25 2.25a.75.75 0 001.06-1.06L6.56 10l1.72-1.72zm3.44-1.06a.75.75 0 111.06 1.06L14.44 10l-1.72 1.72a.75.75 0 11-1.06-1.06L13.38 10l-1.66-1.78z" clip-rule="evenodd" />
                    </svg>
                    Website Utama
                </a>

                {{-- Form Logout --}}
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout" id="logoutBtn" title="Keluar dari sistem">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16">
                            <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 015.25 2h5.5A2.25 2.25 0 0113 4.25v2a.75.75 0 01-1.5 0v-2a.75.75 0 00-.75-.75h-5.5a.75.75 0 00-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 00.75-.75v-2a.75.75 0 011.5 0v2A2.25 2.25 0 0110.75 18h-5.5A2.25 2.25 0 013 15.75V4.25z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M19 10a.75.75 0 00-.75-.75H8.704l1.048-.943a.75.75 0 10-1.004-1.114l-2.5 2.25a.75.75 0 000 1.114l2.5 2.25a.75.75 0 101.004-1.114l-1.048-.943h9.546A.75.75 0 0019 10z" clip-rule="evenodd"/>
                        </svg>
                        Logout
                    </button>
                </form>
                @endif
            </div>
        </div>
    </nav>

    {{-- Main Container with Sidebar --}}
    <main class="main-container">
        <div class="dash-layout-grid">
            {{-- Sidebar Navigasi Dashboard --}}
            <aside class="dash-sidebar" id="dashSidebar">
                <div class="sidebar-user-card">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                    </div>
                    <div class="sidebar-user-meta">
                        <span class="sidebar-user-name" title="{{ Auth::user()->nama }}">{{ Auth::user()->nama }}</span>
                        <span class="user-role-tag role-{{ Auth::user()->role }}">
                            {{ str_replace('_', ' ', Auth::user()->role) }}
                        </span>
                    </div>
                </div>

                <div class="sidebar-menu-group">
                    <span class="sidebar-group-title">MENU UTAMA</span>
                    <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('*.dashboard') && !request()->routeIs('*.ecourse.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    {{-- Menu E-Course pada Sidebar --}}
                    @if(Auth::user() && in_array(Auth::user()->role, ['guru', 'siswa'], true))
                    <div class="sidebar-ecourse-section">
                        <a href="{{ Auth::user()->role === 'guru' ? route('guru.ecourse.index') : route('siswa.ecourse.index') }}" 
                           class="sidebar-nav-item {{ request()->routeIs('*.ecourse.*') ? 'active' : '' }}"
                           id="sidebarECourseBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a10.99 10.99 0 011.665-2.6 1 1 0 011.442.27 1 1 0 01-.27 1.443 8.98 8.98 0 00-1.42 2.213L10 10.878l5.333-2.501a8.98 8.98 0 00-1.42-2.213 1 1 0 01-.27-1.443 1 1 0 011.442-.27 10.99 10.99 0 011.665 2.6l2.644-1.24a1 1 0 000-1.84l-7-3z" />
                                <path d="M4.25 10.518V13.5a1.25 1.25 0 00.75 1.152l4.5 1.8a1.25 1.25 0 001 0l4.5-1.8a1.25 1.25 0 00.75-1.152v-2.982l-4.5 2.11a2.25 2.25 0 01-1.996 0l-4.504-2.11z" />
                            </svg>
                            <span>E-Course</span>
                            <span class="sidebar-badge">Portal</span>
                        </a>

                        @if(Auth::user()->role === 'guru')
                        <div class="sidebar-sub-menu">
                            <a href="{{ route('guru.ecourse.materi.index') }}" class="sidebar-sub-item {{ request()->routeIs('guru.ecourse.materi.*') ? 'sub-active' : '' }}">
                                <span class="sub-dot"></span>
                                <span>Materi Pembelajaran</span>
                            </a>
                            <a href="{{ route('guru.ecourse.tugas.index') }}" class="sidebar-sub-item {{ request()->routeIs('guru.ecourse.tugas.*') || request()->routeIs('guru.ecourse.pengumpulan.*') ? 'sub-active' : '' }}">
                                <span class="sub-dot"></span>
                                <span>Tugas &amp; Penilaian</span>
                            </a>
                        </div>
                        @else
                        <div class="sidebar-sub-menu">
                            <a href="{{ route('siswa.ecourse.materi.index') }}" class="sidebar-sub-item {{ request()->routeIs('siswa.ecourse.materi.*') ? 'sub-active' : '' }}">
                                <span class="sub-dot"></span>
                                <span>Materi Kelas Saya</span>
                            </a>
                            <a href="{{ route('siswa.ecourse.tugas.index') }}" class="sidebar-sub-item {{ request()->routeIs('siswa.ecourse.tugas.*') ? 'sub-active' : '' }}">
                                <span class="sub-dot"></span>
                                <span>Tugas Kelas Saya</span>
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if(Auth::user() && Auth::user()->role !== 'siswa')
                    <a href="{{ route('arsip.index') }}" class="sidebar-nav-item {{ request()->routeIs('arsip.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                            <path d="M2 3a1 1 0 011-1h10a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V3z" />
                            <path fill-rule="evenodd" d="M13 6H3v10a2 2 0 002 2h6a2 2 0 002-2V6zm-5 3a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 018 9zm3 0a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0111 9z" clip-rule="evenodd" />
                        </svg>
                        <span>Arsip Dokumen</span>
                    </a>
                    @endif

                    @if(Auth::user() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dokumentasi.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.dokumentasi.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                            <path fill-rule="evenodd" d="M1 5.25A2.25 2.25 0 013.25 3h13.5A2.25 2.25 0 0119 5.25v9.5A2.25 2.25 0 0116.75 17H3.25A2.25 2.25 0 011 14.75v-9.5zm1.5 5.81v3.69c0 .414.336.75.75.75h13.5a.75.75 0 00.75-.75v-3.69l-5.28-4.399a.75.75 0 00-.96 0L8.5 8.924l-2.28-1.9a.75.75 0 00-.96 0L2.5 11.06z" clip-rule="evenodd" />
                        </svg>
                        <span>Dokumentasi Sekolah</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
                        </svg>
                        <span>Manajemen Akun</span>
                    </a>
                    @endif
                </div>

                <div class="sidebar-menu-group" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #e8f0f8;">
                    <span class="sidebar-group-title">SISTEM &amp; TAUTAN</span>
                    <a href="{{ route('home') }}" class="sidebar-nav-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                            <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 002 4.25v11.5A2.25 2.25 0 004.25 18h11.5A2.25 2.25 0 0018 15.75V4.25A2.25 2.25 0 0015.75 2H4.25zm4.03 6.28a.75.75 0 00-1.06-1.06L4.97 9.47a.75.75 0 000 1.06l2.25 2.25a.75.75 0 001.06-1.06L6.56 10l1.72-1.72zm3.44-1.06a.75.75 0 111.06 1.06L14.44 10l-1.72 1.72a.75.75 0 11-1.06-1.06L13.38 10l-1.66-1.78z" clip-rule="evenodd" />
                        </svg>
                        <span>Website Utama</span>
                    </a>

                    @if($isAdminDashboard)
                    {{-- Form Logout pada Sidebar (Khusus Dashboard Admin) --}}
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn" id="logoutBtn" title="Keluar dari sistem">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18">
                                <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 015.25 2h5.5A2.25 2.25 0 0113 4.25v2a.75.75 0 01-1.5 0v-2a.75.75 0 00-.75-.75h-5.5a.75.75 0 00-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 00.75-.75v-2a.75.75 0 011.5 0v2A2.25 2.25 0 0110.75 18h-5.5A2.25 2.25 0 013 15.75V4.25z" clip-rule="evenodd"/>
                                <path fill-rule="evenodd" d="M19 10a.75.75 0 00-.75-.75H8.704l1.048-.943a.75.75 0 10-1.004-1.114l-2.5 2.25a.75.75 0 000 1.114l2.5 2.25a.75.75 0 101.004-1.114l-1.048-.943h9.546A.75.75 0 0019 10z" clip-rule="evenodd"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                    @endif
                </div>
            </aside>

            {{-- Area Konten Utama --}}
            <section class="dash-content-area">
                @if (session('success'))
                    <div class="alert alert-success">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" style="flex-shrink:0;">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" style="flex-shrink:0;">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" style="align-items: flex-start;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="20" height="20" style="flex-shrink:0; margin-top:2px;">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <strong style="display:block; margin-bottom:0.35rem; font-family:var(--font-heading); font-size:0.95rem;">
                                Periksa kembali isian formulir:
                            </strong>
                            <ul style="margin:0; padding-left:1.25rem; font-size:0.875rem;">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </section>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="dash-footer">
        &copy; {{ date('Y') }} SD Negeri 6 Lengkong. Sistem Informasi Sekolah Terintegrasi.
    </footer>

    @stack('scripts')
</body>
</html>
