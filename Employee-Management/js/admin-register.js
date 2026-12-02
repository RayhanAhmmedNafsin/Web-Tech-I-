function showError(id, msg) {
  document.getElementById(id + "Err").textContent = msg;
}

document.getElementById("regForm").addEventListener("submit", function (event) {
  event.preventDefault();

  const name = document.getElementById("fullname").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const password = document.getElementById("password").value.trim();
  const confirm = document.getElementById("confirm").value.trim();
  const empid = document.getElementById("empid").value.trim();
  const access = document.getElementById("access").value.trim();

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phonePattern = /^01[3-9]\d{8}$/;
  const namePattern = /^[A-Za-z ]+$/;
  const empidPattern = /^ADM-\d{4}$/;

  const fields = ["fullname", "email", "phone", "password", "confirm", "empid", "access"];

  fields.forEach(function (id) {
    showError(id, "");
  });

  document.getElementById("result").textContent = "";

  let valid = true;

  if (name === "") {
    showError("fullname", "Name is required");
    valid = false;
  } else if (!namePattern.test(name)) {
    showError("fullname", "Enter a valid name");
    valid = false;
  }

  if (email === "") {
    showError("email", "Email is required");
    valid = false;
  } else if (!emailPattern.test(email)) {
    showError("email", "Enter a valid email");
    valid = false;
  }

  if (phone === "") {
    showError("phone", "Phone number is required");
    valid = false;
  } else if (!phonePattern.test(phone)) {
    showError("phone", "Enter a valid phone number");
    valid = false;
  }

  if (password.length < 6) {
    showError("password", "Password must be at least 6 characters");
    valid = false;
  } else if (!/[A-Z]/.test(password)) {
    showError("password", "Add an uppercase letter");
    valid = false;
  } else if (!/[a-z]/.test(password)) {
    showError("password", "Add a lowercase letter");
    valid = false;
  } else if (!/[0-9]/.test(password)) {
    showError("password", "Add a number");
    valid = false;
  } 

  if (confirm === "") {
    showError("confirm", "Confirm your password");
    valid = false;
  } else if (password !== confirm) {
    showError("confirm", "Passwords do not match");
    valid = false;
  }

  if (empid === "") {
    showError("empid", "Enter your ID");
    valid = false;
  } else if (!empidPattern.test(empid)) {
    showError("empid", "Employee ID must look like ADM-1234");
    valid = false;
  }

  if (access === "") {
    showError("access", "Select an access level");
    valid = false;
  }

 if (valid) {
  console.log({ name, email, phone, empid, access });
  document.getElementById("result").textContent = "Registration Successful!";
}
});