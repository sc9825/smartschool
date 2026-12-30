<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Admin') ?> | Smart School</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .crud-toolbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:20px;}
        .crud-card{background:#fff;border:1px solid var(--border);border-radius:15px;overflow:hidden;box-shadow:0 4px 15px rgba(15,23,42,.03);}
        .crud-card-header{padding:18px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:15px;}
        .crud-card-header h3{font-size:15px;margin:0;}
        .crud-card-body{padding:20px;}
        .crud-table-wrap{overflow-x:auto;}
        .crud-table{width:100%;border-collapse:collapse;min-width:760px;}
        .crud-table th{text-align:left;font-size:11px;color:var(--muted);font-weight:600;padding:12px 10px;background:#fafbff;border-bottom:1px solid var(--border);}
        .crud-table td{padding:13px 10px;font-size:12px;border-bottom:1px solid var(--border);vertical-align:middle;}
        .crud-table tr:last-child td{border-bottom:none;}
        .action-buttons{display:flex;gap:7px;white-space:nowrap;}
        .crud-btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:8px 12px;font-size:12px;font-weight:600;text-decoration:none;cursor:pointer;transition:.2s;}
        .crud-btn-primary{background:linear-gradient(90deg,#4f46e5,#6366f1);color:#fff;box-shadow:0 5px 15px rgba(79,70,229,.2);}
        .crud-btn-primary:hover{color:#fff;transform:translateY(-1px);}
        .crud-btn-edit{background:#fffbeb;color:#b45309;}
        .crud-btn-delete{background:#fef2f2;color:#dc2626;}
        .crud-btn-secondary{background:#f1f5f9;color:#475569;}
        .crud-btn:hover{filter:brightness(.97);}
        .crud-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;}
        .crud-field{display:flex;flex-direction:column;gap:7px;}
        .crud-field.full{grid-column:1/-1;}
        .crud-field label{font-size:12px;font-weight:600;color:var(--text);}
        .crud-field input,.crud-field select,.crud-field textarea{width:100%;border:1px solid var(--border);border-radius:10px;padding:11px 12px;font-size:13px;color:var(--text);background:#fff;outline:none;transition:.2s;}
        .crud-field textarea{min-height:110px;resize:vertical;}
        .crud-field input:focus,.crud-field select:focus,.crud-field textarea:focus{border-color:#818cf8;box-shadow:0 0 0 3px rgba(99,102,241,.1);}
        .crud-actions{display:flex;gap:10px;margin-top:22px;}
        .crud-alert{padding:12px 15px;border-radius:10px;margin-bottom:18px;font-size:13px;}
        .crud-alert-success{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;}
        .crud-alert-danger{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;}
        .empty-state{text-align:center;padding:45px 20px;color:var(--muted);font-size:13px;}
        @media(max-width:800px){.crud-form-grid{grid-template-columns:1fr}.crud-field.full{grid-column:auto}.crud-toolbar{align-items:flex-start;flex-direction:column}.topbar{padding:0 18px}.topbar-user .user-info{display:none}.dashboard-content{padding:20px}}
    </style>
</head>
<body>
<div class="dashboard-wrapper">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="main-content">
<?php include __DIR__ . '/topbar.php'; ?>
<section class="dashboard-content">
