document.addEventListener("DOMContentLoaded", function () {
    const editButtons = document.querySelectorAll(".edit-button");
    const detailBox = document.querySelector(".order-details");
    const closeBtn = document.querySelector(".close-button");

    const detailId = document.getElementById("detail-id");
    const detailName = document.getElementById("detail-name");
    const detailPhone = document.getElementById("detail-phone");
    const detailDate = document.getElementById("detail-date");

    const inputOrderId = document.getElementById("form-order-id");
    const selectStatus = document.getElementById("form-order-status");

    editButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const phone = this.dataset.phone;
            const date = this.dataset.orderDate;
            const currentStatus = this.dataset.status;

            // Gán dữ liệu vào popup
            detailBox.style.display = "block";
            detailId.textContent = id;
            detailName.textContent = name;
            detailPhone.textContent = phone;
            detailDate.textContent = date;
            inputOrderId.value = id;

            // Gán trạng thái đơn hàng hiện tại vào select
            Array.from(selectStatus.options).forEach(option => {
                option.selected = option.value === currentStatus;
            });
        });
    });

    closeBtn.addEventListener("click", () => {
        detailBox.style.display = "none";
    });
});
