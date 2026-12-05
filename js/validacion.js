function validarLogin() {
    const username = document.getElementById("username");
    const password = document.getElementById("password");

    if (!username || !password) {
        return false;
    }

    const user = username.value.trim();
    const pass = password.value.trim();

    if (user === "") {
        alert("Por favor, ingrese su usuario.");
        username.focus();
        return false;
    }

    if (pass === "") {
        alert("Por favor, ingrese su contraseña.");
        password.focus();
        return false;
    }

    return true;
}