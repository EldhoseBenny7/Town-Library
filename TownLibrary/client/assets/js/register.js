document.addEventListener("DOMContentLoaded", function () {
  const formError = document.getElementById("form-error");

  // Show server error if present in URL (e.g., ?error=...)
  const params = new URLSearchParams(window.location.search);
  const errorMessage = params.get("error");

  if (errorMessage && formError) {
    formError.textContent = decodeURIComponent(errorMessage);
    formError.style.display = "block";
    formError.scrollIntoView({ behavior: "smooth" });

    const newUrl = window.location.origin + window.location.pathname;
    window.history.replaceState({}, document.title, newUrl);
  }
});


const form = document.querySelector("form");
const formError = document.getElementById("form-error");

form.addEventListener("submit", function (e) {
  let hasError = false;
  let messages = [];

  // First Name
  if (!namePattern.test(firstNameInput.value.trim())) {
    hasError = true;
    messages.push("First name should contain only letters.");
  }

  // Last Name
  if (!namePattern.test(lastNameInput.value.trim())) {
    hasError = true;
    messages.push("Last name should contain only letters.");
  }

  // Email
  const email = emailInput.value.trim();
  if (!email.includes("@") || email.length < 5) {
    hasError = true;
    messages.push("Invalid email format.");
  }

  // Password
  if (!passwordPattern.test(passwordInput.value)) {
    hasError = true;
    messages.push("Password must be 8+ characters with uppercase, lowercase, number, and symbol.");
  }

  if (hasError) {
    e.preventDefault(); // prevent form submission
    formError.style.display = "block";
    formError.innerHTML = messages.join("<br>");
    formError.scrollIntoView({ behavior: "smooth" });
  }
});


document.addEventListener("DOMContentLoaded", function () {
  const namePattern = /^[A-Za-z\s]+$/;
  const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

  const firstNameInput = document.querySelector("input[name='first_name']");
  const lastNameInput = document.querySelector("input[name='last_name']");
  const emailInput = document.querySelector("input[name='email']");
  const passwordInput = document.getElementById("password");

  const emailFeedback = document.getElementById("email-error");
  const passwordFeedback = document.getElementById("password-error");

  // Create and insert error containers for name fields
  const firstNameError = document.createElement("div");
  firstNameError.className = "text-danger mt-1";
  firstNameError.style.display = "none";
  firstNameInput.parentNode.appendChild(firstNameError);

  const lastNameError = document.createElement("div");
  lastNameError.className = "text-danger mt-1";
  lastNameError.style.display = "none";
  lastNameInput.parentNode.appendChild(lastNameError);

  // First name validation
  firstNameInput.addEventListener("input", function () {
    if (!namePattern.test(firstNameInput.value.trim())) {
      firstNameError.textContent = "Please use characters only.";
      firstNameError.style.display = "block";
    } else {
      firstNameError.style.display = "none";
    }
  });

  // Last name validation
  lastNameInput.addEventListener("input", function () {
    if (!namePattern.test(lastNameInput.value.trim())) {
      lastNameError.textContent = "Please use characters only.";
      lastNameError.style.display = "block";
    } else {
      lastNameError.style.display = "none";
    }
  });

  // Email availability + format check (AJAX)
  emailInput.addEventListener("input", function () {
    const email = emailInput.value.trim();

    if (!email.includes("@") || email.length < 5) {
      emailFeedback.style.display = "block";
      emailFeedback.textContent = "Please enter a valid email.";
      emailFeedback.classList.remove("text-success");
      emailFeedback.classList.add("text-danger");
      return;
    }

    fetch("../../server/controllers/check_email.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "email=" + encodeURIComponent(email),
    })
      .then(response => response.text())
      .then(data => {
        emailFeedback.style.display = "block";
        if (data === "exists") {
          emailFeedback.textContent = "This email is already registered.";
          emailFeedback.classList.remove("text-success");
          emailFeedback.classList.add("text-danger");
        } else {
          emailFeedback.textContent = "Email is available.";
          emailFeedback.classList.remove("text-danger");
          emailFeedback.classList.add("text-success");
        }
      });
  });

  // Password validation
  passwordInput.addEventListener("input", function () {
    if (!passwordPattern.test(passwordInput.value)) {
      passwordFeedback.style.display = "block";
      passwordFeedback.textContent = "Password must be 8+ chars with uppercase, lowercase, number, and special symbol.";
      passwordFeedback.classList.remove("text-success");
      passwordFeedback.classList.add("text-danger");
    } else {
      passwordFeedback.style.display = "block";
      passwordFeedback.textContent = "Password is strong.";
      passwordFeedback.classList.remove("text-danger");
      passwordFeedback.classList.add("text-success");
    }
  });
});
