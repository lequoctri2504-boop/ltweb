<?php
// views/layout/header.php
// $pageTitle và $activeNav được truyền từ Controller
$pageTitle = $pageTitle ?? 'PhoneShop';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-content">
                    <div class="header-right">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất (<?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>)</a>
                            <?php if ($_SESSION['user_role'] === 'ADMIN'): ?>
                                <a href="/admin"><i class="fas fa-tools"></i> Admin</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="/login" id=""><i class="fas fa-user"></i> Đăng nhập</a> 
                        <?php endif; ?>
                        <a href="/tra_cuu_dh.html"><i class="fas fa-receipt"></i> Tra cứu đơn hàng</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            </div>
        
        <nav class="navbar">
            <div class="container">
                </div>
        </nav>
    </header>
    
    <main>