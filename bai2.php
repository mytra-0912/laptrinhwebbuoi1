<?php
// ====== TẠO DỮ LIỆU GIẢ LẬP ======
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = [
        'ten_sach' => 'Tensach' . $i,
        'noi_dung' => 'Noidung' . $i
    ];
}

// ====== CẤU HÌNH PHÂN TRANG ======
$rows_per_page = 10; // số dòng mỗi trang
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

$total_pages = ceil(count($books) / $rows_per_page);
if ($current_page > $total_pages) $current_page = $total_pages;

$start_index = ($current_page - 1) * $rows_per_page;
$books_to_display = array_slice($books, $start_index, $rows_per_page);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>bài 2 </title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            padding: 5px 10px;
            border: 1px solid #000;
            margin: 0 3px;
            text-decoration: none;
            color: black;
        }
        .pagination a.active {
            background-color: #000;
            color: white;
        }
        .pagination a:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>


<table>
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>
    <?php foreach ($books_to_display as $index => $book): ?>
        <tr>
            <td><?php echo $start_index + $index + 1; ?></td>
            <td><?php echo $book['ten_sach']; ?></td>
            <td><?php echo $book['noi_dung']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="pagination">
    <?php if ($current_page > 1): ?>
        <a href="?page=<?php echo $current_page - 1; ?>">Trước</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a class="<?php echo ($i == $current_page) ? 'active' : ''; ?>" href="?page=<?php echo $i; ?>">
            <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <?php if ($current_page < $total_pages): ?>
        <a href="?page=<?php echo $current_page + 1; ?>">Sau</a>
    <?php endif; ?>
</div>

</body>
</html>
