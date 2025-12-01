// Password toggle
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', () => {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    const icon = togglePassword.querySelector('i');
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
});

const password = document.querySelector('#password');
const password2 = document.querySelector('#password2');

password.addEventListener('input', () => {
    checkPasswordStrength(password.value);
})



// password strength checker
function checkPasswordStrength(password) {
  let strength = 0;

  if (password.length >= 8) strength++;               // Length
  if (/[a-z]/.test(password)) strength++;             // Lowercase
  if (/[A-Z]/.test(password)) strength++;             // Uppercase
  if (/[0-9]/.test(password)) strength++;             // Number
  if (/[^A-Za-z0-9]/.test(password)) strength++;      // Special character

  const fill = document.getElementById("strengthFill");
  const  strengthWapper = document.getElementById('strengthWapper');
  const message = document.getElementById("strengthMessage");

  let width = 0;
  let color = "red";
  let text = "Weak";

  switch (strength) {
    case 0:
    case 1:
    case 2:
      width = "33%";
      color = "red";
      text = "Weak";
      break;
    case 3:
    case 4:
      width = "66%";
      color = "orange";
      text = "Moderate";
      break;
    case 5:
      width = "100%";
      color = "green";
      text = "Strong";
      break;
  }

  console.log(strength);
  fill.style.width = width;
  fill.style.backgroundColor = color;
  message.textContent = text;
  strengthWapper.style.marginTop = '5px';
}
