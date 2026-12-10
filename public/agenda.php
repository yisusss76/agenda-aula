<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../templates/cabecera.php';
exigirUsuario();
inicio('Mi agenda');
?><h1>Mi agenda</h1><a href="/evento.php">Añadir evento</a>
<?php require __DIR__ . '/../templates/pie.php'; ?>
