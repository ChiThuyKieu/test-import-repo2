// Utility function to open a modal
function openModal(modalSelector) {
    document.querySelector(modalSelector).style.display = "flex";
}

// Utility function to close a modal
function closeModal(modalSelector) {
    document.querySelector(modalSelector).style.display = "none";
}

// Modal Add Product
document
    .getElementById("modal-add-product-btn")
    .addEventListener("click", function () {
        openModal(".modal-add-product");
    });

document.querySelector(".close-btn-add").addEventListener("click", function () {
    closeModal(".modal-add-product");
});