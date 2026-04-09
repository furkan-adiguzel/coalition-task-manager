<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Task Manager')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }
        a { color: inherit; text-decoration: none; }
        .container {
            width: min(1100px, calc(100% - 32px));
            margin: 40px auto;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: end;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .page-header h1 {
            margin: 0 0 6px;
            font-size: 32px;
        }
        .page-header p {
            margin: 0;
            color: #6b7280;
        }
        .grid-two {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
            align-items: start;
        }
        .panel {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }
        .panel h2 {
            margin: 0 0 16px;
            font-size: 20px;
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }
        .field label {
            font-weight: 600;
        }
        .field input,
        .field select {
            width: 100%;
            min-height: 44px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            background: #fff;
        }
        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        .btn-secondary {
            background: #fff;
            border-color: #d1d5db;
            color: #111827;
        }
        .btn-secondary:hover {
            background: #f9fafb;
        }
        .btn-danger {
            background: #dc2626;
            color: #fff;
        }
        .btn-danger:hover {
            background: #b91c1c;
        }
        .btn-sm {
            min-height: 36px;
            padding: 0 12px;
            font-size: 14px;
        }
        .inline-form {
            display: inline;
        }
        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .error {
            color: #b91c1c;
            font-size: 13px;
            font-weight: 600;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        th {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6b7280;
        }
        .priority-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 52px;
            min-height: 32px;
            padding: 0 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
        }
        .drag-cell {
            width: 52px;
            color: #6b7280;
            cursor: move;
            user-select: none;
            font-size: 18px;
            font-weight: 700;
        }
        .draggable-row {
            background: #fff;
        }
        .draggable-row.is-dragging {
            opacity: 0.55;
        }
        .empty-state {
            padding: 24px;
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            text-align: center;
            color: #6b7280;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }
        .hint {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #2563eb;
            font-weight: 700;
        }
        @media (max-width: 900px) {
            .grid-two {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    @yield('content')
</div>

@stack('scripts')
</body>
</html>
