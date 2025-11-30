<?php
// views/404.php
// Dùng cho trường hợp Router không tìm thấy route nào.
http_response_code(404);
$pageTitle = "404 - Không tìm thấy trang";
include __DIR__ . '/layout/header.php';
?>

<div class="container text-center py-5">
    <h1 class="display-1 text-danger">404</h1>
    <h2>Ôi không! Trang bạn tìm không tồn tại.</h2>
    <p class="lead">Vui lòng kiểm tra lại đường dẫn hoặc quay về trang chủ.</p>
    <a href="/" class="btn btn-primary btn-large mt-3">Quay về Trang Chủ</a>
</div>

<?php
include __DIR__ . '/layout/footer.php';
?>