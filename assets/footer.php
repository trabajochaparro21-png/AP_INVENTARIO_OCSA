</div> <!-- contenido -->
</div> <!-- ocensa-main -->
</div> <!-- ocensa-layout -->

<!-- =========================
     FOOTER FLOTANTE PREMIUM
========================= -->
<footer class="ocensa-dev-footer" aria-label="Créditos del sistema">

    <div class="dev-footer-content">

        <!-- Logo -->
        <div class="dev-logo-wrap">
            <img src="<?= BASE_URL ?>/assets/img/logo.png"
                 alt="Logo del sistema"
                 class="dev-footer-logo">
            <span class="dev-logo-glow"></span>
        </div>

        <!-- Texto -->
        <div class="dev-footer-text">
            <span class="dev-footer-label">Desarrollado por</span>
            <strong class="dev-footer-name">TALU</strong>
        </div>

    </div>

</footer>

<!-- =========================
     ESTILOS FOOTER
========================= -->
<style>
.ocensa-dev-footer {
    position: fixed;
    right: 18px;
    bottom: 18px;
    z-index: 9999;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    pointer-events: none; /* evita bloquear clics */
}

.dev-footer-content {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 18px;
    background: rgba(12, 18, 28, 0.88);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.08);
    box-shadow:
        0 10px 30px rgba(0,0,0,0.35),
        0 0 18px rgba(0,170,255,0.08);
    transition: all 0.3s ease;
    opacity: 0.92;
}

.dev-footer-content:hover {
    opacity: 1;
    transform: translateY(-2px);
}

.dev-logo-wrap {
    position: relative;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.dev-footer-logo {
    width: 42px;
    height: 42px;
    object-fit: contain;
    border-radius: 50%;
    padding: 4px;
    background: rgba(255,255,255,0.05);
}

.dev-logo-glow {
    position: absolute;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,183,255,0.2), transparent);
    animation: pulseGlow 2.5s infinite;
}

.dev-footer-text {
    display: flex;
    flex-direction: column;
}

.dev-footer-label {
    font-size: 11px;
    color: rgba(220,230,240,0.75);
    text-transform: uppercase;
}

.dev-footer-name {
    font-size: 14px;
    font-weight: 700;
    color: #ffffff;

    /* Gradiente */
    background: linear-gradient(90deg, #ffffff, #8ddcff);

    /* Compatibilidad */
    background-clip: text;
    -webkit-background-clip: text;

    /* Hace visible el gradiente */
    color: transparent;
    -webkit-text-fill-color: transparent;
}


/* Animación */
@keyframes pulseGlow {
    0%,100% { transform: scale(1); opacity: 0.7; }
    50% { transform: scale(1.1); opacity: 1; }
}

/* Responsive */
@media (max-width: 768px) {

    .ocensa-dev-footer {
        right: 10px;
        bottom: 10px;
    }

    .dev-footer-content {
        padding: 8px 10px;
    }

    .dev-footer-logo,
    .dev-logo-wrap {
        width: 34px;
        height: 34px;
    }

    .dev-footer-name {
        font-size: 12px;
    }
}
</style>

<!-- =========================
     SCRIPT GENERAL
========================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    // ===== Toggle Sidebar =====
    const toggleBtn = document.getElementById("toggleBtn");
    const sidebar = document.getElementById("sidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", function() {
            sidebar.classList.toggle("collapsed");
        });
    }

    // ===== Dropdown menú =====
    const toggles = document.querySelectorAll(".menu-toggle");

    toggles.forEach(function(toggle) {

        toggle.addEventListener("click", function(e) {

            e.preventDefault();

            // cerrar otros dropdowns
            document.querySelectorAll(".menu-dropdown")
                .forEach(menu => {
                    if (menu !== this.parentElement) {
                        menu.classList.remove("active");
                    }
                });

            this.parentElement.classList.toggle("active");
        });

    });

});
</script>

</body>
</html>