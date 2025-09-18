// Simple client-side validation for forms
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;
  let valid = true;
  form
    .querySelectorAll("input[required], textarea[required]")
    .forEach((input) => {
      if (!input.value.trim()) {
        input.classList.add("is-invalid");
        valid = false;
      } else {
        input.classList.remove("is-invalid");
      }
    });
  return valid;
}
