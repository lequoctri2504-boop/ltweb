<?php
// views/admin/layout/header.php 
// Đảm bảo chỉ admin mới truy cập
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'ADMIN') {
    header('Location: /login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?? 'Admin Panel' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ==================== STYLE TỪ ADMIN.HTML ==================== */
        /* Body */
        body { background: #f4f6f9; font-family: Arial; }
        /* SIDEBAR */
        #sidebar { 
            width: 240px; height: 100vh; background: #212529; position: fixed; 
            left: 0; top: 0; color: white; padding-top: 20px; 
        }
        #sidebar a { 
            display: block; padding: 12px 20px; color: #adb5bd; text-decoration: none; 
        }
        #sidebar a:hover, #sidebar a.active { 
            background: #343a40; color: white; 
        }
        /* CONTENT */
        #content { margin-left: 250px; padding: 20px; }
        .header-bar { 
            background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; 
            display: flex; justify-content: space-between; align-items: center;
        }
        .section { display: none; }
        .section.active { display: block; }
        /* ============================================================= */
    </style>
</head>

<body>
    <div id="content">

        <div class="header-bar">
            <h3>Trang quản trị</h3>
            <a href="/logout" class="btn btn-danger btn-sm">Đăng xuất</a>
        </div>