function showError(id, msg) {
  document.getElementById(id + "Err").textContent = msg;
}

document.getElementById("login").addEventListener("submit", function (event) {
  event.preventDefault();

  const role = document.getElementById("role").value.trim();
  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value;

  const fields = ["role", "email", "password"];

  fields.forEach(function (id) {
    showError(id, "");
  });

  document.getElementById("result").textContent = "";

  let valid = true;

  if (role === "") {
    showError("role", "Select your role");
    valid = false;
  }

  if (email === "") {
    showError("email", "Enter your email");
    valid = false;
  }

  if (password === "") {
    showError("password", "Enter your password");
    valid = false;
  }

  if (valid) {
    document.getElementById("result").textContent = "Form is valid.";
  }
});