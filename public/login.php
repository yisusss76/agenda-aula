<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../templates/cabecera.php';
inicio('Iniciar sesión');
?>
<section class="acceso"><h1>Tu agenda de clase</h1><p>Consulta tus próximos exámenes y entregas.</p>
<form method="post" action="/acciones/acceso.php">
    <?= campoToken() ?>
    <?php entrada('correo', 'Correo electrónico', $datos ?? [], $errores ?? [], 'email', 254); ?>
    <?php entrada('clave', 'Contraseña', [], [], 'password'); ?>
    <button>Iniciar sesión</button>
</form>
<p><a href="/registro.php">Crear cuenta</a></p></section>
<?php require __DIR__ . '/../templates/pie.php'; ?>
