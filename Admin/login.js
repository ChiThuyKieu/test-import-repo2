function checkLogin(event) {
  event.preventDefault(); // Ngăn form tự động submit

  const defaultEmail = "demo"; // Email mặc định
  const defaultPassword = "123"; // Mật khẩu mặc định

  const emailInput = document.getElementById("email").value;
  const passwordInput = document.getElementById("password").value;

  // Kiểm tra nếu đúng email và mật khẩu
  if (emailInput === defaultEmail && passwordInput === defaultPassword) {
    window.location.href = "dashboard/dashboard_admin.html"; // Chuyển hướng đến trang khác
  } else {
    alert("Email hoặc mật khẩu không đúng!");
  }
}  