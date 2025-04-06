document.addEventListener("DOMContentLoaded", function () {
  const inputs = document.querySelectorAll(".form__input");

  inputs.forEach((input) => {
    // Check if input already has a value (e.g., from autocomplete)
    if (input.value) {
      input.classList.add("has-value");
    }

    // Add event listeners
    input.addEventListener("blur", function () {
      if (this.value) {
        this.classList.add("has-value");
      } else {
        this.classList.remove("has-value");
      }
    });
  });
});
