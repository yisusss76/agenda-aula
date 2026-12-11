<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../templates/cabecera.php';
$cabecera = 'Crear cuenta';
inicio($cabecera);
?>
<h1>Crear cuenta</h1>
<form method="post" action="/acciones/registro.php">
    <?= campoToken() ?>
    <?php entrada('nombre', 'Nombre', $datos ?? [], $errores ?? [], 'text', 80); ?>
    <?php entrada('correo', 'Correo electrónico', $datos ?? [], $errores ?? [], 'email', 254); ?>
    <?php entrada('clave', 'Contraseña (mínimo 12 caracteres)', [], $errores ?? [], 'password'); ?>
    <?php entrada('confirmacion', 'Repite la contraseña', [], $errores ?? [], 'password'); ?>
    <button>Crear cuenta</button>
</form>
<p><a href="/login.php">Ya tengo cuenta</a></p>
<?php require __DIR__ . '/../templates/pie.php'; ?>
