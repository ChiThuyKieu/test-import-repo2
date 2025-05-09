<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once("../config.php");

// Kiểm tra xem người dùng đã đăng nhập chưa
$id = isset($_SESSION['id']) ? $_SESSION['id'] : "";

if (!empty($id)) {

    $query = $conn->prepare("
        SELECT 
            o.id, 
            o.name, 
            o.order_date, 
            o.shipping_address, 
            o.total_amount, 
            o.status, 
            SUM(oi.quantity) AS total_quantity
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.customer_account_id = ?
        GROUP BY o.id
    ");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="userpage.css">
        <link rel="stylesheet" href="orderhistory_reponsive.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap"
            rel="stylesheet">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HSH Store</title>

        <link rel="apple-touch-icon" sizes="57x57" href="../../assets/favicon/apple-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="60x60" href="../../favicon../../favicon/apple-icon-60x60.png">
        <link rel="apple-touch-icon" sizes="72x72" href="../../assets/favicon/apple-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="76x76" href="../../assets/favicon/apple-icon-76x76.png">
        <link rel="apple-touch-icon" sizes="114x114" href="../../assets/favicon/apple-icon-114x114.png">
        <link rel="apple-touch-icon" sizes="120x120" href="../../assets/favicon/apple-icon-120x120.png">
        <link rel="apple-touch-icon" sizes="144x144" href="../../assets/favicon/apple-icon-144x144.png">
        <link rel="apple-touch-icon" sizes="152x152" href="../../assets/favicon/apple-icon-152x152.png">
        <link rel="apple-touch-icon" sizes="180x180" href="../../assets/favicon/apple-icon-180x180.png">
        <link rel="icon" type="image/png" sizes="192x192" href="../../assets/favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="../../assets/favicon/../../favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="../../assets/favicon/../../favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="16x16" href="../../assets/favicon/../../favicon-16x16.png">
        <link rel="manifest" href="../../assets/favicon/manifest.json">
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="../../../favicon/ms-icon-144x144.png">
        <meta name="theme-color" content="#ffffff">
    </head>

    <body>
        <div class="box_top">
            <h1>PROTECT YOUR FEET | IMPROVE YOUR FASHION</h1>
        </div>

        <a href="../../index.php" class="container_logo">
            <img class="logo_position" src="../assets/IMG_VID/LOGO/white logo.PNG" alt="Logo">
        </a>
        <div class="container_history">
            <div class="orderhistory_table">
                <div class="title">ORDER HISTORY</div>
                <div class="sort-status" id="sortStatus">CLICK ON A COLUMN HEADER TO SORT</div>
                <table>
                    <thead>
                        <tr>
                            <th onclick="sortTable(0)">ID</th>
                            <th onclick="sortTable(1)">RECIPIENT'S NAME</th>
                            <th onclick="sortTable(2)">ORDER DATE</th>
                            <th onclick="sortTable(3)">DELIVERY DATE</th>
                            <th onclick="sortTable(4)">QUANTITY</th>
                            <th onclick="sortTable(5)">ADDRESS</th>
                            <th onclick="sortTable(6)">TOTAL</th>
                            <th onclick="sortTable(7)">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($id) && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): 
                                $deliveryDate = ($row['status'] === 'Delivered') 
                                    ? htmlspecialchars(date('Y-m-d', strtotime($row['order_date'] . ' + 10 days'))) 
                                    : 'Soon'; 
                            ?>
                            <tr onclick="window.location.href='order_detail.php?order_id=<?= $row['id'] ?>'">
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['order_date']) ?></td>
                                <td><?= $deliveryDate ?></td>
                                <td><?= htmlspecialchars($row['total_quantity']) ?></td>
                                <td><?= htmlspecialchars($row['shipping_address']) ?></td>
                                <td>$<?= htmlspecialchars($row['total_amount']) ?></td>
                                <td class="<?= $row['status'] === 'Cancelled' ? 'status-cancelled' : '' ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
                <a href="userpage.php">
                    <div class="back_button">BACK TO MENU</div>
                </a>
            </div>
        </div>
    </body>
    
    <script>
    function sortTable(columnIndex) {
        const table = document.querySelector(".orderhistory_table table");
        const tbody = table.querySelector("tbody");
        const rows = Array.from(tbody.rows); // Lấy tất cả các hàng trong tbody
        const isNumericColumn = !isNaN(rows[0].cells[columnIndex].innerText.trim()); // Kiểm tra cột có phải số không

        // Kiểm tra trạng thái sắp xếp hiện tại
        const currentSortOrder = table.getAttribute("data-sort-order");
        const currentSortedColumn = table.getAttribute("data-sorted-column");

        let sortOrder = "asc"; // Mặc định là tăng dần
        if (currentSortedColumn == columnIndex && currentSortOrder === "asc") {
            sortOrder = "desc"; // Nếu đã tăng dần, chuyển sang giảm dần
        }

        // Sắp xếp các hàng
        rows.sort((rowA, rowB) => {
            const cellA = rowA.cells[columnIndex].innerText.trim();
            const cellB = rowB.cells[columnIndex].innerText.trim();

            if (isNumericColumn) {
                return sortOrder === "asc"
                    ? parseFloat(cellA) - parseFloat(cellB) // Sắp xếp số tăng dần
                    : parseFloat(cellB) - parseFloat(cellA); // Sắp xếp số giảm dần
            } else {
                return sortOrder === "asc"
                    ? cellA.localeCompare(cellB) // Sắp xếp chữ tăng dần
                    : cellB.localeCompare(cellA); // Sắp xếp chữ giảm dần
            }
        });

        // Cập nhật trạng thái sắp xếp
        table.setAttribute("data-sorted-column", columnIndex);
        table.setAttribute("data-sort-order", sortOrder);

        // Gắn lại các hàng đã sắp xếp vào bảng
        rows.forEach(row => tbody.appendChild(row));

        // Cập nhật ghi chú trạng thái sắp xếp
        const sortStatus = document.getElementById("sortStatus");
        const columnNames = ["ID", "RECIPIENT'S NAME", "ORDER DATE", "DELIVERY DATE", "QUANTITY", "ADDRESS", "TOTAL", "STATUS"];
        sortStatus.innerText = `Sorted by ${columnNames[columnIndex]} (${sortOrder === "asc" ? "INCREASE" : "DECREASE"})`;
    }
 
    function sortTable(columnIndex) {
        const table = document.querySelector(".orderhistory_table table");
        const tbody = table.querySelector("tbody");
        const rows = Array.from(tbody.rows);
        const isNumericColumn = !isNaN(rows[0].cells[columnIndex].innerText.trim());

        const currentSortOrder = table.getAttribute("data-sort-order");
        const currentSortedColumn = table.getAttribute("data-sorted-column");

        let sortOrder = "asc";
        if (currentSortedColumn == columnIndex && currentSortOrder === "asc") {
            sortOrder = "desc";
        }

        rows.sort((rowA, rowB) => {
            const cellA = rowA.cells[columnIndex].innerText.trim();
            const cellB = rowB.cells[columnIndex].innerText.trim();

            if (isNumericColumn) {
                return sortOrder === "asc"
                    ? parseFloat(cellA) - parseFloat(cellB)
                    : parseFloat(cellB) - parseFloat(cellA);
            } else {
                return sortOrder === "asc"
                    ? cellA.localeCompare(cellB)
                    : cellB.localeCompare(cellA);
            }
        });

        table.setAttribute("data-sorted-column", columnIndex);
        table.setAttribute("data-sort-order", sortOrder);
        rows.forEach(row => tbody.appendChild(row));

        const sortStatus = document.getElementById("sortStatus");
        const columnNames = ["ID", "RECIPIENT'S NAME", "ORDER DATE", "DELIVERY DATE", "QUANTITY", "ADDRESS", "TOTAL", "STATUS"];
        sortStatus.innerText = `Sorted by ${columnNames[columnIndex]} (${sortOrder === "asc" ? "INCREASE" : "DECREASE"})`;

        // Lưu trạng thái sắp xếp vào LocalStorage
        localStorage.setItem("sortedColumn", columnIndex);
        localStorage.setItem("sortOrder", sortOrder);
    }
    window.onload = function () {
        const sortedColumn = localStorage.getItem("sortedColumn");
        const sortOrder = localStorage.getItem("sortOrder");

        if (sortedColumn !== null && sortOrder !== null) {
            sortTable(parseInt(sortedColumn));
            const table = document.querySelector(".orderhistory_table table");
            table.setAttribute("data-sort-order", sortOrder);
            table.setAttribute("data-sorted-column", sortedColumn);
        }
    };
    </script>


</html>