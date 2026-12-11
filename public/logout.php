<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../templates/cabecera.php';
exigirUsuario();
inicio('Cerrar sesión');
?><h1>Cerrar sesión</h1><form action="/acciones/salida.php" method="post"><?= campoToken() ?><button>Cerrar sesión</button></form><a href="/agenda.php">Volver a mi agenda</a>
<?php require __DIR__ . '/../templates/pie.php'; ?>
