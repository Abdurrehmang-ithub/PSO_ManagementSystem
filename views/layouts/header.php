<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . APP_NAME : APP_NAME; ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://www.psopk.com/favicon.ico">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom Spreadsheet Style -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<div id="wrapper">
    <!-- Sidebar -->
    <?php require_once __DIR__ . '/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div id="content">
        <!-- Header -->
        <div id="header">
            <div style="flex: 1;">
                <h1 class="page-title"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
            </div>
            
            <div class="text-center d-flex align-items-center justify-content-center" style="flex: 1;">
                <span class="fs-4 fw-bold me-3" style="font-family: 'Jameel Noori Nastaleeq', 'Noto Nastaliq Urdu', Arial, sans-serif;">ماشاءاللہ</span>
                <span class="badge bg-light text-dark border px-2 py-1"><i class="fas fa-calendar-alt me-1"></i> <?php echo CURRENT_DATE; ?></span>
            </div>
            
            <div class="user-info text-end" style="flex: 1;">
                <span class="me-3"><i class="fas fa-building me-1"></i> <?php echo $_SESSION['company_name'] ?? 'PSO'; ?></span>
                <span class="me-3"><i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?></span>
                <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-sm btn-outline-light rounded-0"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <!-- Main Body -->
        <div id="main-body">
