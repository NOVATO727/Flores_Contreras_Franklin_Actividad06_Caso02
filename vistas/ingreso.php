<section class="acceso">
    <div>
        <h1>Pedidos mayoristas</h1>
        <p>Ingresa con la cuenta de tu sede.</p>
        <details class="cuentas">
            <summary>Usuarios de prueba</summary>
            <div class="tabla">
                <table>
                    <thead><tr><th>Perfil</th><th>Centro</th><th>Sur</th></tr></thead>
                    <tbody>
                    <tr><td>Recolector</td><td><code>recolector_centro</code></td><td><code>recolector_sur</code></td></tr>
                    <tr><td>Empacador</td><td><code>empacador_centro</code></td><td><code>empacador_sur</code></td></tr>
                    <tr><td>Auditoría</td><td><code>auditoria_centro</code></td><td><code>auditoria_sur</code></td></tr>
                    </tbody>
                </table>
            </div>
            <p>Contraseña de prueba <code>123456789</code></p>
        </details>
    </div>
    <form class="panel campos" method="post" action="./">
        <h2>Iniciar sesión</h2>
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <label>Usuario<input name="usuario" autocomplete="username" required maxlength="40"></label>
        <label>Contraseña<input type="password" name="clave" autocomplete="current-password" required></label>
        <button class="boton" name="accion" value="entrar">Ingresar</button>
    </form>
</section>
