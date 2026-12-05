document.addEventListener("DOMContentLoaded", function () {
    // ==========================
    // MOSTRAR / OCULTAR PASSWORD
    // ==========================
    document.querySelectorAll(".toggle-pass").forEach(btn => {
        btn.addEventListener("click", function () {
            const targetId = this.getAttribute("data-target");
            const input = document.getElementById(targetId);
            const icon = this.querySelector("i");

            if (!input) return;

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        });
    });

    // ==========================
    // FUERZA DE CONTRASEÑA
    // ==========================
    const passInput = document.getElementById("password_nueva");
    const strengthFill = document.getElementById("strengthFill");
    const strengthText = document.getElementById("strengthText");

    if (passInput && strengthFill && strengthText) {
        passInput.addEventListener("input", function () {
            const value = this.value;
            let score = 0;

            if (value.length >= 8) score++;
            if (value.length >= 12) score++;
            if (/[A-Z]/.test(value)) score++;
            if (/[a-z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            let width = 0;
            let text = "Muy débil";
            let color = "#dc2626";

            if (score <= 2) {
                width = 20;
                text = "Muy débil";
                color = "#dc2626";
            } else if (score === 3) {
                width = 40;
                text = "Débil";
                color = "#ea580c";
            } else if (score === 4) {
                width = 60;
                text = "Aceptable";
                color = "#d97706";
            } else if (score === 5) {
                width = 80;
                text = "Buena";
                color = "#2563eb";
            } else if (score >= 6) {
                width = 100;
                text = "Muy segura";
                color = "#16a34a";
            }

            if (value.length === 0) {
                width = 0;
                text = "Seguridad de la contraseña";
                color = "#d1d5db";
            }

            strengthFill.style.width = width + "%";
            strengthFill.style.background = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        });
    }

    // ==========================
    // VALIDAR FORM PASSWORD
    // ==========================
    const formPassword = document.getElementById("formPassword");

    if (formPassword) {
        formPassword.addEventListener("submit", function (e) {
            const actual = document.getElementById("password_actual").value.trim();
            const nueva = document.getElementById("password_nueva").value.trim();
            const confirmar = document.getElementById("password_confirmar").value.trim();

            if (!actual || !nueva || !confirmar) {
                e.preventDefault();
                alert("Todos los campos de contraseña son obligatorios.");
                return;
            }

            if (nueva.length < 8) {
                e.preventDefault();
                alert("La nueva contraseña debe tener al menos 8 caracteres.");
                return;
            }

            if (nueva !== confirmar) {
                e.preventDefault();
                alert("La confirmación de la nueva contraseña no coincide.");
                return;
            }

            if (actual === nueva) {
                e.preventDefault();
                alert("La nueva contraseña no puede ser igual a la actual.");
                return;
            }
        });
    }

    // ==========================
    // VALIDAR FORM PERFIL
    // ==========================
    const formPerfil = document.getElementById("formPerfil");

    if (formPerfil) {
        formPerfil.addEventListener("submit", function (e) {
            const nombre = document.getElementById("nombre_completo").value.trim();
            const username = document.getElementById("username").value.trim();
            const cedula = document.getElementById("cedula").value.trim();

            const usernameRegex = /^[a-zA-Z0-9._-]{3,50}$/;

            if (!nombre) {
                e.preventDefault();
                alert("El nombre completo es obligatorio.");
                return;
            }

            if (!usernameRegex.test(username)) {
                e.preventDefault();
                alert("El nombre de usuario solo puede contener letras, números, puntos, guiones y guion bajo (3 a 50 caracteres).");
                return;
            }

            if (cedula.length > 20) {
                e.preventDefault();
                alert("La cédula no puede superar 20 caracteres.");
                return;
            }
        });
    }
});