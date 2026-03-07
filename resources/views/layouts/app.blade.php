<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TuyenDung.vn') — Cổng Nghề Nghiệp</title>
    <meta name="description" content="@yield('meta_description', 'Nền tảng kết nối ứng viên và doanh nghiệp thông minh với AI')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/js/app.js'])

    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --accent-soft: rgba(59, 130, 246, 0.1);
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --surface-3: #f1f5f9;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --info: #0ea5e9;
            --danger: #ef4444;
            --radius: 16px;
            --radius-sm: 10px;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --gradient-primary: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            --gradient-accent: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--surface-2);
            color: var(--text);
            line-height: 1.6;
            font-size: 15px;
            min-height: 100vh;
        }

        /* ─── Navbar ─── */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(12px);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 4px 0;
            box-shadow: var(--shadow-sm);
        }

        .navbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 22px;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.5px;
        }

        .logo i {
            color: var(--accent);
            font-size: 24px;
        }

        .logo span {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-group {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-links a {
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14.5px;
            font-weight: 600;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-links a:hover {
            color: var(--accent);
            background: var(--accent-soft);
        }

        .nav-links a.active {
            color: var(--accent);
            background: var(--accent-soft);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* ─── Buttons ─── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .18s;
            white-space: nowrap;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: #c73350;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(233, 69, 96, .3);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--surface-3);
            border-color: var(--text-muted);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
        }

        .btn-ghost:hover {
            background: var(--surface-3);
            color: var(--text);
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 13px;
        }

        .btn-lg {
            padding: 12px 28px;
            font-size: 15px;
            border-radius: var(--radius);
        }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-success:hover {
            background: #15803d;
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-warning {
            background: var(--warning);
            color: #fff;
        }

        .btn-dark {
            background: var(--primary);
            color: #fff;
        }

        .btn-dark:hover {
            background: #2d2d4e;
        }

        /* ─── Layout ─── */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .page-body {
            padding: 32px 0 64px;
        }

        .page-header {
            padding: 28px 0 24px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
            background: var(--surface);
        }

        .page-header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .page-title {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 4px;
        }

        /* ─── Cards ─── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        /* ─── Grid ─── */
        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .grid-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        .grid-12 {
            grid-template-columns: repeat(12, 1fr);
        }

        /* ─── Stat boxes ─── */
        .stat-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.1;
        }

        .stat-desc {
            font-size: 12px;
            color: var(--text-light);
        }

        .stat-box.accent-border {
            border-left: 3px solid var(--accent);
        }

        .stat-box.success-border {
            border-left: 3px solid var(--success);
        }

        .stat-box.info-border {
            border-left: 3px solid var(--info);
        }

        .stat-box.warning-border {
            border-left: 3px solid var(--warning);
        }

        /* ─── Job cards ─── */
        .job-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: all .2s;
        }

        .job-card:hover {
            border-color: var(--accent);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .job-card-header {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .company-logo {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: var(--surface-3);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
            flex-shrink: 0;
            overflow: hidden;
        }

        .company-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .job-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.3;
        }

        .job-title a {
            text-decoration: none;
            color: inherit;
        }

        .job-title a:hover {
            color: var(--accent);
        }

        .job-company {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .job-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: var(--surface-3);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .tag.accent {
            background: rgba(233, 69, 96, .08);
            color: var(--accent);
            border-color: rgba(233, 69, 96, .2);
        }

        .tag.success {
            background: rgba(22, 163, 74, .08);
            color: var(--success);
            border-color: rgba(22, 163, 74, .2);
        }

        .tag.info {
            background: rgba(8, 145, 178, .08);
            color: var(--info);
            border-color: rgba(8, 145, 178, .2);
        }

        .tag.warning {
            background: rgba(217, 119, 6, .08);
            color: var(--warning);
            border-color: rgba(217, 119, 6, .2);
        }

        .tag.danger {
            background: rgba(220, 38, 38, .08);
            color: var(--danger);
            border-color: rgba(220, 38, 38, .2);
        }

        .job-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .job-salary {
            font-size: 14px;
            font-weight: 600;
            color: var(--success);
        }

        .job-location {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ─── Forms ─── */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
        }

        .form-label .required {
            color: var(--accent);
        }

        .form-control {
            width: 100%;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: var(--surface);
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(233, 69, 96, .1);
        }

        .form-control::placeholder {
            color: var(--text-light);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-hint {
            font-size: 12px;
            color: var(--text-muted);
        }

        .form-error {
            font-size: 12px;
            color: var(--danger);
        }

        /* ─── Alerts ─── */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(22, 163, 74, .08);
            color: #15803d;
            border: 1px solid rgba(22, 163, 74, .2);
        }

        .alert-danger {
            background: rgba(220, 38, 38, .08);
            color: #b91c1c;
            border: 1px solid rgba(220, 38, 38, .2);
        }

        .alert-warning {
            background: rgba(217, 119, 6, .08);
            color: #b45309;
            border: 1px solid rgba(217, 119, 6, .2);
        }

        .alert-info {
            background: rgba(8, 145, 178, .08);
            color: #0e7490;
            border: 1px solid rgba(8, 145, 178, .2);
        }

        /* ─── Table ─── */
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--surface);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--text-muted);
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 13px 16px;
            font-size: 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: var(--surface-2);
        }

        /* ─── Status badges ─── */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            display: inline-block;
        }

        .status-pending {
            color: var(--warning);
            background: rgba(217, 119, 6, .1);
        }

        .status-approved,
        .status-accepted {
            color: var(--success);
            background: rgba(22, 163, 74, .1);
        }

        .status-rejected {
            color: var(--danger);
            background: rgba(220, 38, 38, .1);
        }

        .status-reviewing {
            color: var(--info);
            background: rgba(8, 145, 178, .1);
        }

        .status-closed {
            color: var(--text-muted);
            background: var(--surface-3);
        }

        .status-active {
            color: var(--success);
            background: rgba(22, 163, 74, .1);
        }

        .status-locked {
            color: var(--danger);
            background: rgba(220, 38, 38, .1);
        }

        /* ─── Sidebar layout ─── */
        .layout-sidebar {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 24px;
            align-items: start;
        }

        .sidebar {
            position: sticky;
            top: 80px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px;
        }

        .sidebar-nav {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            transition: all .15s;
        }

        .sidebar-nav a:hover {
            background: var(--surface-3);
            color: var(--text);
        }

        .sidebar-nav a.active {
            background: rgba(233, 69, 96, .08);
            color: var(--accent);
        }

        .sidebar-section-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-light);
            padding: 12px 12px 4px;
        }

        /* ─── AI suggestion card ─── */
        .ai-card {
            position: relative;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            overflow: hidden;
            transition: all .2s;
        }

        .ai-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), #7c3aed);
        }

        .ai-card:hover {
            border-color: rgba(233, 69, 96, .3);
            box-shadow: var(--shadow-md);
        }

        .ai-score {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            font-weight: 700;
            color: var(--accent);
        }

        .score-bar {
            width: 100%;
            height: 4px;
            background: var(--surface-3);
            border-radius: 2px;
            overflow: hidden;
            margin: 8px 0;
        }

        .score-fill {
            height: 100%;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--accent), #f97316);
            transition: width 1s ease;
        }

        .ai-reason {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.5;
            border-left: 2px solid var(--border);
            padding-left: 10px;
            margin-top: 10px;
        }

        /* ─── Empty state ─── */
        .empty-state {
            text-align: center;
            padding: 56px 24px;
            color: var(--text-muted);
        }

        .empty-state-icon {
            font-size: 40px;
            margin-bottom: 12px;
            opacity: .4;
        }

        .empty-state h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* ─── Divider ─── */
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }

        /* ─── Pagination ─── */
        .pagination-container {
            padding: 24px 0;
            display: flex;
            justify-content: center;
        }

        .pagination-container nav {
            width: 100%;
        }

        /* Ẩn phần tử xem trên điện thoại có dòng "Previous, Next" */
        .pagination-container .d-sm-none {
            display: none !important;
        }

        /* Ẩn thẻ div chứa text "Showing 1 to..." */
        .pagination-container .d-sm-flex>div:first-child {
            display: none !important;
        }

        /* Đẩy phần phân trang ra chính giữa */
        .pagination-container .d-sm-flex {
            justify-content: center !important;
            width: 100%;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
            justify-content: center;
            list-style: none;
            margin: 0;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link,
        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: var(--radius-sm) !important;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-muted);
            text-decoration: none;
            transition: all .15s;
            margin: 0 !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
        }

        .pagination .page-link:hover,
        .pagination a:hover {
            background: var(--surface-3);
            color: var(--text);
            border-color: var(--text-muted);
        }

        .pagination .active .page-link,
        .pagination .active span {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
            box-shadow: 0 4px 10px rgba(233, 69, 96, 0.25);
        }

        .pagination .disabled .page-link,
        .pagination .disabled span {
            opacity: 0.5;
            background: var(--surface-2);
            pointer-events: none;
        }

        /* ─── Footer ─── */
        footer {
            background: var(--primary);
            color: rgba(255, 255, 255, .6);
            padding: 40px 0 24px;
            margin-top: auto;
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .footer-brand {
            font-family: 'Sora', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px;
        }

        .footer-brand span {
            color: var(--accent);
        }

        .footer-copy {
            font-size: 13px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        /* ─── Misc ─── */
        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--surface-3);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            color: var(--accent);
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 180px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-md);
            padding: 6px;
            display: none;
            z-index: 200;
        }

        .dropdown:hover .dropdown-menu,
        .dropdown.open .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            display: block;
            padding: 8px 12px;
            font-size: 14px;
            color: var(--text);
            text-decoration: none;
            border-radius: 6px;
            transition: background .12s;
        }

        .dropdown-item:hover {
            background: var(--surface-3);
        }

        .dropdown-item.danger {
            color: var(--danger);
        }

        .dropdown-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 4px 0;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
        }

        .user-role {
            font-size: 11px;
            color: var(--text-muted);
        }

        .flex {
            display: flex;
        }

        .flex-col {
            flex-direction: column;
        }

        .items-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .gap-2 {
            gap: 8px;
        }

        .gap-3 {
            gap: 12px;
        }

        .gap-4 {
            gap: 16px;
        }

        .mt-1 {
            margin-top: 4px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .mt-3 {
            margin-top: 12px;
        }

        .mt-4 {
            margin-top: 16px;
        }

        .mb-4 {
            margin-bottom: 16px;
        }

        .mb-6 {
            margin-bottom: 24px;
        }

        .text-muted {
            color: var(--text-muted);
        }

        .text-sm {
            font-size: 13px;
        }

        .text-xs {
            font-size: 12px;
        }

        .font-semibold {
            font-weight: 600;
        }

        .font-medium {
            font-weight: 500;
        }

        .col-span-8 {
            grid-column: span 8;
        }

        .col-span-4 {
            grid-column: span 4;
        }

        @media (max-width: 768px) {
            .layout-sidebar {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .grid-3,
            .grid-4 {
                grid-template-columns: 1fr 1fr;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {

            .grid-3,
            .grid-4,
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <div class="nav-group">
                <a href="{{ route('home') }}" class="logo">
                    <i class="fas fa-rocket"></i> Tuyen<span>Dung</span>.vn
                </a>

                <ul class="nav-links">
                    <li><a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">Tìm việc làm</a></li>
                    <li><a href="#">Công ty</a></li>
                    @auth
                    @if(auth()->user()->isCandidate())
                    <li><a href="{{ route('candidate.dashboard') }}" class="{{ request()->routeIs('candidate.*') ? 'active' : '' }}">Cá nhân</a></li>
                    @elseif(auth()->user()->isCompany())
                    <li><a href="{{ route('company.dashboard') }}" class="{{ request()->routeIs('company.*') ? 'active' : '' }}">Tuyển dụng</a></li>
                    @elseif(auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Quản trị</a></li>
                    @endif
                    @endauth
                </ul>
            </div>

            <div class="nav-actions">
                @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Đăng nhập</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Đăng ký</a>
                @else
                <div class="dropdown">
                    <button style="display:flex;align-items:center;gap:10px;background:none;border:1px solid var(--border);border-radius:8px;padding:5px 12px 5px 6px;cursor:pointer;">
                        <div class="avatar">
                            @if(auth()->user()->avatar)
                            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="">
                            @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <div style="text-align:left">
                            <div class="user-name">{{ Str::limit(auth()->user()->name, 16) }}</div>
                            <div class="user-role">{{ match(auth()->user()->role) { 'candidate' => 'Ứng viên', 'company' => 'Doanh nghiệp', 'admin' => 'Quản trị viên', default => '' } }}</div>
                        </div>
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="color:var(--text-muted)">
                            <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div class="dropdown-menu">
                        @if(auth()->user()->isCandidate())
                        <a class="dropdown-item" href="{{ route('candidate.profile.edit') }}">Hồ sơ của tôi</a>
                        <a class="dropdown-item" href="{{ route('candidate.dashboard') }}">Dashboard</a>
                        @elseif(auth()->user()->isCompany())
                        <a class="dropdown-item" href="{{ route('company.dashboard') }}">Dashboard</a>
                        <a class="dropdown-item" href="{{ route('company.jobs.index') }}">Tin tuyển dụng</a>
                        @elseif(auth()->user()->isAdmin())
                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                        @endif
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger" style="width:100%;text-align:left;cursor:pointer;font-family:inherit;border:none;">Đăng xuất</button>
                        </form>
                    </div>
                </div>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    @if(session('success'))
    <div style="max-width:1200px;margin:16px auto 0;padding:0 24px">
        <div class="alert alert-success">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5" />
                <path d="M5 8l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div style="max-width:1200px;margin:16px auto 0;padding:0 24px">
        <div class="alert alert-danger">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5" />
                <path d="M8 5v4M8 11v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            </svg>
            {{ session('error') }}
        </div>
    </div>
    @endif

    @yield('content')

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-info">
                    <a href="/" class="logo" style="margin-bottom: 20px;">
                        <i class="fas fa-briefcase"></i> Tuyen<span>Dung</span>.vn
                    </a>
                    <p class="footer-desc">Nền tảng Tuyển dụng & Kết nối việc làm hàng đầu, tích hợp trí tuệ nhân tạo (AI) giúp tối ưu hóa quá trình ứng tuyển cho hàng triệu người dùng.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4 class="footer-title">Ứng viên</h4>
                    <ul>
                        <li><a href="#">Việc làm mới nhất</a></li>
                        <li><a href="#">Việc làm từ xa</a></li>
                        <li><a href="#">Tạo CV chuyên nghiệp</a></li>
                        <li><a href="#">Cẩm nang nghề nghiệp</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4 class="footer-title">Doanh nghiệp</h4>
                    <ul>
                        <li><a href="#">Đăng tin tuyển dụng</a></li>
                        <li><a href="#">Tìm kiếm nhân tài</a></li>
                        <li><a href="#">Giải pháp nhân sự</a></li>
                        <li><a href="#">Báo cáo thị trường</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4 class="footer-title">Hỗ trợ</h4>
                    <ul>
                        <li><a href="#">Trung tâm trợ giúp</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Điều khoản sử dụng</a></li>
                        <li><a href="#">Liên hệ chúng tôi</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} TuyenDung.vn — Bản quyền thuộc về Đội ngũ Phát triển. Kết nối tương lai từ hôm nay.</p>
            </div>
        </div>
    </footer>

    <style>
        .main-footer {
            background: var(--primary);
            color: #fff;
            padding: 80px 0 40px;
            margin-top: 80px;
        }

        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-info .logo {
            color: #fff;
        }

        .footer-desc {
            color: var(--text-light);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: all 0.2s;
            text-decoration: none;
        }

        .social-links a:hover {
            background: var(--accent);
            transform: translateY(-3px);
        }

        .footer-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 24px;
            color: #fff;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 14.5px;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--accent);
        }

        .footer-bottom {
            padding-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }

        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }
    </style>

    <script>
        // Navbar Scrolled Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            document.querySelectorAll('.dropdown').forEach(d => {
                if (!d.contains(e.target)) d.classList.remove('open');
            });
        });
        document.querySelectorAll('.dropdown button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                this.closest('.dropdown').classList.toggle('open');
            });
        });
        // Animate score bars
        document.querySelectorAll('.score-fill').forEach(bar => {
            const target = bar.dataset.score || 0;
            setTimeout(() => {
                bar.style.width = target + '%';
            }, 100);
        });

        // Toast Notification System
        window.showToast = function(title, message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.style.cssText = `
                background: var(--surface);
                border-left: 4px solid ${type === 'success' ? 'var(--success)' : 'var(--accent)'};
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                padding: 16px 20px;
                border-radius: var(--radius-sm);
                margin-top: 10px;
                transform: translateX(120%);
                transition: transform 0.3s ease;
                min-width: 300px;
            `;
            toast.innerHTML = `
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: var(--text)">${title}</div>
                <div style="font-size: 13px; color: var(--text-muted)">${message}</div>
            `;
            container.appendChild(toast);

            // trigger animation
            setTimeout(() => toast.style.transform = 'translateX(0)', 10);

            setTimeout(() => {
                toast.style.transform = 'translateX(120%)';
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        };
    </script>

    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column;"></div>

    @auth
    <script type="module">
        document.addEventListener('DOMContentLoaded', () => {
            const userRole = '{{ auth()->user()->role }}';
            const userId = '{{ auth()->id() }}';

            if (window.Echo) {
                if (userRole === 'candidate') {
                    window.Echo.private(`candidate.${userId}`)
                        .listen('ApplicationStatusChanged', (e) => {
                            const statusMap = {
                                'accepted': 'chấp nhận phỏng vấn',
                                'rejected': 'từ chối',
                                'reviewing': 'đang xem xét'
                            };
                            let statusText = statusMap[e.status] || 'cập nhật';
                            let type = e.status === 'rejected' ? 'error' : 'success';

                            showToast('Cập nhật trạng thái ứng tuyển',
                                `Hồ sơ của bạn tại <b>${e.company_name}</b> đã chuyển sang: ${statusText}`,
                                type
                            );
                        });
                } else if (userRole === 'company') {
                    window.Echo.private(`company.${userId}`)
                        .listen('NewApplicationReceived', (e) => {
                            showToast('Ứng viên mới',
                                `<b>${e.candidate_name}</b> vừa ứng tuyển vào vị trí <b>${e.job_title}</b>`,
                                'info'
                            );
                        });
                }
            }
        });
    </script>
    @endauth

    @stack('scripts')
</body>

</html>