/**
 * Client-Side Form Validation
 * Works alongside PHP server-side validation (defense in depth).
 */

(function () {
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const PHONE_RE = /^01[3-9][0-9]{8}$/;
  const NAME_RE = /^[A-Za-z ]{3,100}$/;
  const EMPID_RE = /^([A-Z]{3}-\d{4}|2[3-6]-\d{5}-[1-3])$/;
  const DEPT_CODE_RE = /^[A-Z0-9_-]{2,15}$/;

  function setError(id, message) {
    const el = document.getElementById(id);
    if (el) {
      el.textContent = message;
    }
  }

  function clearErrors(ids) {
    ids.forEach((id) => setError(id, ""));
  }

  function val(id) {
    const el = document.getElementById(id);
    return el ? el.value.trim() : "";
  }

  function isStrongPassword(pass) {
    return pass.length >= 8 && /[A-Z]/.test(pass) && /[0-9]/.test(pass);
  }

  // Login Form Validation
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
      clearErrors(["roleErr", "emailErr", "passwordErr"]);
      let valid = true;

      const role = val("role");
      const email = val("email");
      const password = (document.getElementById("password") || {}).value || "";

      if (!role) {
        setError("roleErr", "Please select a role.");
        valid = false;
      } else if (!["admin", "manager", "employee", "user"].includes(role)) {
        setError("roleErr", "Please select a valid role.");
        valid = false;
      }

      if (!email) {
        setError("emailErr", "Email is required.");
        valid = false;
      } else if (!EMAIL_RE.test(email)) {
        setError("emailErr", "Enter a valid email address.");
        valid = false;
      }

      if (!password) {
        setError("passwordErr", "Password is required.");
        valid = false;
      } else if (password.length < 6) {
        setError("passwordErr", "Password must be at least 6 characters.");
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  // Multi-Role Registration Form Validation
  const regForm = document.getElementById("regForm");
  if (regForm) {
    regForm.addEventListener("submit", function (e) {
      clearErrors(["roleErr", "nameErr", "emailErr", "phoneErr", "empIdErr", "genderErr", "deptErr", "passErr", "confirmErr", "fileErr"]);
      let valid = true;

      const role = val("role");
      const name = val("name");
      const email = val("email");
      const phone = val("phone");
      const empId = val("emp_id").toUpperCase();
      const dept = val("department_id");
      const password = (document.getElementById("password") || {}).value || "";
      const confirm = (document.getElementById("confirm") || {}).value || "";
      const genderChecked = regForm.querySelector('input[name="gender"]:checked');
      const photoInput = document.getElementById("photo");

      if (!role || !["admin", "manager", "employee", "user"].includes(role)) {
        setError("roleErr", "Please select a role.");
        valid = false;
      }

      if (!name) {
        setError("nameErr", "Full name is required.");
        valid = false;
      } else if (!NAME_RE.test(name)) {
        setError("nameErr", "Name must contain only letters and spaces (3–100 chars).");
        valid = false;
      }

      if (!email) {
        setError("emailErr", "Email is required.");
        valid = false;
      } else if (!EMAIL_RE.test(email)) {
        setError("emailErr", "Enter a valid email address.");
        valid = false;
      }

      if (!phone) {
        setError("phoneErr", "Phone number is required.");
        valid = false;
      } else if (!PHONE_RE.test(phone)) {
        setError("phoneErr", "Enter a valid 11-digit BD number (e.g., 01712345678).");
        valid = false;
      }

      if (!empId) {
        setError("empIdErr", "Employee ID is required.");
        valid = false;
      } else if (!EMPID_RE.test(empId)) {
        setError("empIdErr", "Use format ADM-1234 or 23-12345-1.");
        valid = false;
      }

      if (!genderChecked) {
        setError("genderErr", "Please select your gender.");
        valid = false;
      }

      if (role !== "user" && !dept) {
        setError("deptErr", "Please select a department.");
        valid = false;
      }

      if (!password) {
        setError("passErr", "Password is required.");
        valid = false;
      } else if (!isStrongPassword(password)) {
        setError("passErr", "At least 8 characters with 1 uppercase letter and 1 number.");
        valid = false;
      }

      if (!confirm) {
        setError("confirmErr", "Please confirm your password.");
        valid = false;
      } else if (password !== confirm) {
        setError("confirmErr", "Passwords do not match.");
        valid = false;
      }

      if (photoInput && photoInput.files && photoInput.files[0]) {
        const file = photoInput.files[0];
        if (file.size > 2 * 1024 * 1024) {
          setError("fileErr", "Photo must be 2 MB or smaller.");
          valid = false;
        }
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  // Employee Add / Edit Form Validation
  const empForm = document.getElementById("employeeForm");
  if (empForm) {
    empForm.addEventListener("submit", function (e) {
      clearErrors(["empIdErr", "nameErr", "emailErr", "phoneErr", "designationErr", "salaryErr", "passErr"]);
      let valid = true;

      const isEdit = empForm.dataset.mode === "edit";
      const empId = val("emp_id").toUpperCase();
      const name = val("name");
      const email = val("email");
      const phone = val("phone");
      const designation = val("designation");
      const salary = val("salary");
      const password = (document.getElementById("password") || {}).value || "";

      if (!empId || !EMPID_RE.test(empId)) {
        setError("empIdErr", "Use format EMP-1234, ADM-1234, or 23-12345-1.");
        valid = false;
      }
      if (!name || !NAME_RE.test(name)) {
        setError("nameErr", "Enter a valid full name (letters and spaces, 3–100 chars).");
        valid = false;
      }
      if (!email || !EMAIL_RE.test(email)) {
        setError("emailErr", "Enter a valid email address.");
        valid = false;
      }
      if (!phone || !PHONE_RE.test(phone)) {
        setError("phoneErr", "Enter a valid 11-digit BD number (e.g., 01712345678).");
        valid = false;
      }
      if (!designation) {
        setError("designationErr", "Designation is required.");
        valid = false;
      }
      if (salary === "" || isNaN(Number(salary)) || Number(salary) < 0) {
        setError("salaryErr", "Enter a valid non-negative salary.");
        valid = false;
      }
      if (!isEdit && !isStrongPassword(password)) {
        setError("passErr", "At least 8 characters with 1 uppercase letter and 1 number.");
        valid = false;
      } else if (isEdit && password !== "" && !isStrongPassword(password)) {
        setError("passErr", "New password needs 8+ chars, 1 uppercase letter, and 1 number.");
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  // Department Form Validation
  const deptForm = document.getElementById("departmentForm");
  if (deptForm) {
    deptForm.addEventListener("submit", function (e) {
      clearErrors(["codeErr", "nameErr"]);
      let valid = true;

      const code = val("code").toUpperCase();
      const name = val("name");

      if (!code || !DEPT_CODE_RE.test(code)) {
        setError("codeErr", "Code must be 2–15 uppercase letters/numbers.");
        valid = false;
      }
      if (name.length < 2) {
        setError("nameErr", "Department name must be at least 2 characters.");
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  // Password Change Form Validation
  const passForm = document.getElementById("passwordForm");
  if (passForm) {
    passForm.addEventListener("submit", function (e) {
      clearErrors(["currentPassErr", "newPassErr", "confirmPassErr"]);
      let valid = true;

      const currentPass = (document.getElementById("current_password") || {}).value || "";
      const newPass = (document.getElementById("new_password") || {}).value || "";
      const confirmPass = (document.getElementById("confirm_password") || {}).value || "";

      if (!currentPass) {
        setError("currentPassErr", "Enter your current password.");
        valid = false;
      }
      if (!isStrongPassword(newPass)) {
        setError("newPassErr", "At least 8 characters with 1 uppercase letter and 1 number.");
        valid = false;
      }
      if (confirmPass !== newPass) {
        setError("confirmPassErr", "New passwords do not match.");
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  }
})();
