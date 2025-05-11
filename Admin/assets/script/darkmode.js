// Tạo nút toggle dark mode
const toggleButton = document.createElement('button');
toggleButton.className = 'dark-mode-toggle';
toggleButton.innerHTML = '🌓';
toggleButton.setAttribute('aria-label', 'Toggle dark mode');
document.body.appendChild(toggleButton);

// Nếu đã lưu theme = dark thì thêm class dark-mode
if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.classList.add('dark-mode');
}

// Bắt sự kiện click để chuyển đổi theme
toggleButton.addEventListener('click', function () {
    document.documentElement.classList.toggle('dark-mode');

    // Lưu lựa chọn vào localStorage
    if (document.documentElement.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
});
