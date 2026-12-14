<?php
$books = [
    ["id" => "B01", "name" => "Lập trình PHP & MySQL căn bản", "author" => "Nguyễn Văn An", "price" => "115.000 đ"],
    ["id" => "B02", "name" => "Thực hành Git & GitHub Actions", "author" => "Trần Thị Bình", "price" => "140.000 đ"],
    ["id" => "B03", "name" => "Đóng gói ứng dụng với Docker", "author" => "Hàng Minh Thức", "price" => "165.000 đ"],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore - CI/CD GitHub Actions</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8f9fa; }
        h2 { color: #0d6efd; }
        table { border-collapse: collapse; width: 700px; background: #fff; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        th { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>
    <h2>Hệ thống Nhà Sách Bookstore (Phiên bản 1.0)</h2>
    <p>Deploy tự động từ GitHub repo: <b>hangthuc18-pixel/php-bookstore</b></p>
    <table>
        <tr>
            <th>Mã sách</th>
            <th>Tên sách</th>
            <th>Tác giả</th>
            <th>Giá bán</th>
        </tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= $book['id'] ?></td>
            <td><?= $book['name'] ?></td>
            <td><?= $book['author'] ?></td>
            <td><?= $book['price'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>