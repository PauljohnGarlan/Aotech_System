function getUsers() {
  return JSON.parse(localStorage.getItem("users")) || [];
}

document.getElementById("login-form").addEventListener("submit", function(e) {
  e.preventDefault(); 

 
  window.location.href = "index.html";

  const email = document.getElementById("login-email").value;
  const password = document.getElementById("login-password").value;
  const msg = document.getElementById("login-message");

  let users = getUsers();
  let user = users.find(u => u.email === email && u.password === password);

  if (user) {
    msg.textContent = "Login successful!";
    msg.style.color = "green";
    localStorage.setItem("currentUser", JSON.stringify(user));
    window.location.href = "order.html";
  } else {
    msg.textContent = "Invalid email or password!";
    msg.style.color = "red";
  }
});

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
