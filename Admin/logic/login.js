// Tài khoản mặc định
const defaultUser = {
    username: 'admin',
    password: '123456'
};

// Hàm xử lý đăng nhập
function handleLogin(e) {
    e.preventDefault(); // Ngăn form reload trang

    // Lấy giá trị từ các trường nhập
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    // Kiểm tra thông tin đăng nhập
    if (username === defaultUser.username && password === defaultUser.password) {
        alert('Đăng nhập thành công!');
        window.location.href = 'pages/1_overview.html'; // Chuyển hướng nếu thành công
    } else {
        alert('Sai tên đăng nhập hoặc mật khẩu!'); // Hiển thị thông báo nếu thất bại
    }
}