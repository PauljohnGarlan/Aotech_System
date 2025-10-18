function getUsers() {
  return JSON.parse(localStorage.getItem("users")) || [];
}
function saveUsers(users) {
  localStorage.setItem("users", JSON.stringify(users));
}

// REGISTER
document.getElementById("register-form").addEventListener("submit", function(e) {
  e.preventDefault(); // para hindi mag-refresh lang yung page
  window.location.href = "login.html"; // redirect to login page
});
document.getElementById("register-form").addEventListener("submit", e => {
  e.preventDefault();
  const name = document.getElementById("register-name").value;
  const email = document.getElementById("register-email").value;
  const password = document.getElementById("register-password").value;
  const confirm = document.getElementById("register-confirm-password").value;

  const msg = document.getElementById("register-message");

  if (password !== confirm) {
    msg.textContent = "Passwords do not match!";
    msg.style.color = "red";
    return;
  }

  let users = getUsers();
  if (users.some(u => u.email === email)) {
    msg.textContent = "Email already registered!";
    msg.style.color = "red";
    return;
  }

  users.push({ name, email, password });
  saveUsers(users);

  msg.textContent = "Account created! Redirecting...";
  msg.style.color = "green";

  setTimeout(() => {
    window.location.href = "login.html";
  }, 1500);
});

// Password Strength Checker
const registerPassword = document.getElementById("register-password");
if (registerPassword) {
  registerPassword.addEventListener("input", () => {
    const val = registerPassword.value;
    const checks = {
      length: val.length >= 8,
      uppercase: /[A-Z]/.test(val),
      lowercase: /[a-z]/.test(val),
      number: /[0-9]/.test(val),
      special: /[!@#$%^&*(),.?":{}|<>]/.test(val)
    };

    for (let id in checks) {
      const el = document.getElementById(id);
      if (checks[id]) el.classList.replace("unmet", "met");
      else el.classList.replace("met", "unmet");
    }
  });
}

// Toggle password visibility
document.querySelectorAll(".password-toggle").forEach(btn => {
  btn.addEventListener("click", () => {
    const input = btn.previousElementSibling;
    input.type = input.type === "password" ? "text" : "password";
    btn.innerHTML = input.type === "password"
      ? '<i class="fas fa-eye"></i>'
      : '<i class="fas fa-eye-slash"></i>';
  });
});
