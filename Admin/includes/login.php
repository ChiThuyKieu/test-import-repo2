<?php 
session_start();
include 'connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin_account WHERE username = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if ($admin['status'] === 'locked') {
            echo "<h1 style='font-size: 200px; color: red; text-align: center;'>Tài khoản admin này đã bị khóa!</h1>";
        } elseif (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: ../pages/customer.php');
            exit();
        } else {
            echo "<h1 style='font-size: 200px; color: red; text-align: center;'>SAI PASSWORD!!!</h1>";
        }
    } else {
        echo "<h1 style='font-size: 200px; color: red; text-align: center;'>Tài khoản admin này không tồn tại trong cơ sở dữ liệu!</h1>";
    }
}
?>