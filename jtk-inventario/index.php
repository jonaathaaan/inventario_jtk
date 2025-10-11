<?php
  ob_start();
  require_once('includes/load.php');
  if($session->isUserLoggedIn(true)) { redirect('home.php', false);}
?>
<?php include_once('layouts/header.php'); ?>

<body class="login-bg">

    <div class="login-wrapper">
        <div class="login-card">
            <div class="brand">
                <h1>Bienvenido</h1>
                <p>Iniciar sesión</p>
            </div>

            <?php echo display_msg($msg); ?>

            <form method="post" action="auth.php" class="clearfix">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Usuario">
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Contraseña">
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn_login_mod">Entrar</button>
                </div>
            </form>

            <div class="card-footer">
                <span>¿No recuerdas tu contraseña?</span>
                <a href="#" class="forgot-link" id="openForgot">Olvidé mi contraseña</a>
            </div>
        </div>
    </div>

    <!-- Modal de recuperación -->
    <div class="forgot-modal-overlay" id="forgotModal">
        <div class="forgot-modal">
            <h3>Recuperar contraseña</h3>
            <p>Ingresa tu correo electrónico para recibir un enlace de restablecimiento.</p>
            <form method="post" action="forgot_password.php">
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="ejemplo@correo.com"
                        required>
                </div>
                <div class="btn-row">
                    <button type="button" class="btn-ghost" id="closeForgot">Cancelar</button>
                    <button type="submit" class="btn-primary">Enviar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Control de apertura/cierre del modal de recuperación
    const openForgot = document.getElementById('openForgot');
    const forgotModal = document.getElementById('forgotModal');
    const closeForgot = document.getElementById('closeForgot');

    openForgot.addEventListener('click', (e) => {
        e.preventDefault();
        forgotModal.classList.add('active');
    });

    closeForgot.addEventListener('click', () => {
        forgotModal.classList.remove('active');
    });

    // Cerrar al hacer click fuera del modal
    forgotModal.addEventListener('click', (e) => {
        if (e.target === forgotModal) forgotModal.classList.remove('active');
    });
    document.addEventListener('DOMContentLoaded', function() {
        // Selector de la alerta (Bootstrap)
        const alertEl = document.querySelector('.alert');
        const loginCard = document.querySelector('.login-card');
        const firstInput = document.querySelector(
            '.login-card input[name="username"], .login-card input[type="text"]');

        if (!alertEl || !loginCard) return;

        // Si no está dentro del login-card, moverla al principio del card (antes del form)
        if (!loginCard.contains(alertEl)) {
            loginCard.insertBefore(alertEl, loginCard.querySelector('form'));
        }

        // Aseguramos que no quede "open" por defecto (para animar entrada suave)
        alertEl.classList.remove('collapsed'); // en caso la tuviese

        // Forzar reflow y animar si quieres (entrada suave)
        void alertEl.offsetWidth;

        // Si quieres auto-hide (desactivar para que el usuario cierre manualmente)
        const AUTO_HIDE = false; // poner true si quieres ocultar automáticamente
        const AUTO_HIDE_MS = 4500;

        if (AUTO_HIDE) {
            setTimeout(() => {
                alertEl.classList.add('collapsed');
                setTimeout(() => {
                    if (alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
                }, 360);
            }, AUTO_HIDE_MS);
        }

        // Poner foco en el primer input para corregir credenciales
        if (firstInput) {
            firstInput.focus();
            // Opcional: seleccionar el contenido si tenía texto
            try {
                firstInput.select();
            } catch (e) {}
        }

        // Si tu alerta tiene un botón de cierre con data-dismiss o .close, controlar su eliminación sin dejar hueco
        const closeBtn = alertEl.querySelector('[data-dismiss="alert"], .close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                alertEl.classList.add('collapsed');
                setTimeout(() => {
                    if (alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
                }, 320);
            });
        }

    });
    </script>

</body>

<?php include_once('layouts/footer.php'); ?>