<?php 
session_start(); // để sử dụng $_SESSION
include 'includes/connect.php';

if (isset($_POST['login'])) {
    $username = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user_admin WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        header('Location: pages/1_overview.php');
        if ($admin['status'] === 'blocked') {
            echo "Admin bị khóa tài khoản rồi cưng ơi, bái bai!";
        } elseif (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: pages/1_overview.php');
            exit();
        } else {
            echo "Sai password rồi bạn ơi!";
        }
    } else {
        echo "Tài khoản admin này không tồn tại trong cơ sở dữ liệu!";
    }
}
?>
