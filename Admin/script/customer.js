console.log("customer.js loaded");
document
  .getElementById("modal-add-customer")
  .addEventListener("click", function () {
    document.getElementsByClassName("modal")[0].style.display = "flex";
  });

document
  .getElementsByClassName("close-btn")[0]
  .addEventListener("click", function () {
    document.getElementsByClassName("modal")[0].style.display = "none";
  });
