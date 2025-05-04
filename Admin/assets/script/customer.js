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
    let firstName = this.getAttribute("data-firstName");
    let lastName = this.getAttribute("data-lastName");
    let phone = this.getAttribute("data-phone");
    let email = this.getAttribute("data-email");
    let birth = this.getAttribute("data-birth");
    let country = this.getAttribute("data-country");
    let ward = this.getAttribute("data-ward");
    let district = this.getAttribute("data-district");
    let city = this.getAttribute("data-city");
    let sex = this.getAttribute("data-sex");
    let status = this.getAttribute("data-status");

    document.getElementById("edit-id").value = customerId;
    document.getElementById("edit-firstName").value = firstName;
    document.getElementById("edit-lastName").value = lastName;
    document.getElementById("edit-phone").value = phone;
    document.getElementById("edit-email").value = email;
    document.getElementById("edit-date-birth").value = birth;
    document.getElementById("edit-country").value = country;
    document.getElementById("edit-ward").value = ward;
    document.getElementById("edit-district").value = district;
    document.getElementById("edit-city").value = city;
    document.getElementById("edit-sex").value = sex;
    document.getElementById("edit-status").value = status;

    document.querySelector(".modal-edit").style.display = "flex";
  });
});

document
  .querySelector(".close-btn-edit")
  .addEventListener("click", function () {
    document.querySelector(".modal-edit").style.display = "none";
  });
