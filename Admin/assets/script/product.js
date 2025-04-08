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

// Modal Edit Product
document.querySelectorAll(".modal-edit-product-btn").forEach((button) => {
  button.addEventListener("click", function () {
    // let productId = this.getAttribute("data-id");
    // let productName = this.getAttribute("data-name");
    // let productPrice = this.getAttribute("data-price");
    // let productCategory = this.getAttribute("data-category");

    // document.getElementById("edit-id").value = productId;
    // document.getElementById("edit-name").value = productName;
    // document.getElementById("edit-price").value = productPrice;
    // document.getElementById("edit-category").value = productCategory;

    openModal(".modal-edit-product");
  });
});

document
  .querySelector(".close-btn-edit")
  .addEventListener("click", function () {
    closeModal(".modal-edit-product");
  });

// Modal Delete Product
// document.querySelectorAll(".modal-delete-product-btn").forEach((button) => {
//   button.addEventListener("click", function () {
//     // let productId = this.getAttribute("data-id");

//     // document.getElementById("delete-id").value = productId;

//     openModal(".modal-delete-product");
//   });
// });

document
  .querySelector(".close-btn-delete")
  .addEventListener("click", function () {
    closeModal(".modal-delete-product");
  });
