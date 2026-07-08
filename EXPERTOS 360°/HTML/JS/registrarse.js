const password = document.getElementById('regPassword');
const strengthBar = document.getElementById('strength-bar');
const strengthText = document.getElementById('strength-text');

password.addEventListener('input', () => {
    let val = password.value;
    let strength = 0;

    if (val.length > 4) strength = 33;
    if (val.length > 7) strength = 66;
    if (val.length > 10 && /[A-Z]/.test(val)) strength = 100;

    strengthBar.style.width = strength + "%";

    if (strength <= 33) {
        strengthBar.style.backgroundColor = "#f80505";
        strengthText.innerText = "Débil";
    } else if (strength <= 66) {
        strengthBar.style.backgroundColor = "#c9f505";
        strengthText.innerText = "Media";
    } else {
        strengthBar.style.backgroundColor = "#03fd3e";
        strengthText.innerText = "¡Fuerte!";
    }
});


document.getElementById('registerForm').addEventListener('submit', (e) => {
    e.preventDefault();

    const pass = password.value;
    const confirm = document.getElementById('confirmPassword').value;

    if (pass !== confirm) {
        alert("Las contraseñas no coinciden.");
    } else {
        alert("¡Bienvenido! Ya puedes iniciar sesión.");

        window.location.href = "ingreso.html";
    }
}); 