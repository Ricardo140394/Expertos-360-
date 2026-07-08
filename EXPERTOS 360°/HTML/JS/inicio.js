document.getElementById('loginForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const user = document.getElementById('username').value;


    alert('Iniciando sesión como: ' + user);


    window.location.href = "panel de usuario.html";
}); 