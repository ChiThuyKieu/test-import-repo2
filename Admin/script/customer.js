// modal add customer
document
  .getElementById("modal-add-customer")
  .addEventListener("click", function () {
    document.getElementsByClassName("modal-add")[0].style.display = "flex";
  });

document
  .getElementsByClassName("close-btn-add")[0]
  .addEventListener("click", function () {
    document.getElementsByClassName("modal-add")[0].style.display = "none";
  });

// modal edit customer
document.querySelectorAll(".modal-edit-customer").forEach((button) => {
  button.addEventListener("click", function () {
    let customerId = this.getAttribute("data-id");
    let firstName = this.getAttribute("data-firstname");
    let lastName = this.getAttribute("data-lastname");
    let phone = this.getAttribute("data-phone");
    let status = this.getAttribute("data-status");

    document.getElementById("edit-id").value = customerId;
    document.getElementById("edit-firstname").value = firstName;
    document.getElementById("edit-lastname").value = lastName;
    document.getElementById("edit-phone").value = phone;
    document.getElementById("edit-status").value = status;

    document.querySelector(".modal-edit").style.display = "flex";
  });
});

document
  .querySelector(".close-btn-edit")
  .addEventListener("click", function () {
    document.querySelector(".modal-edit").style.display = "none";
  });
