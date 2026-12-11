<?php
require_once __DIR__ . '/../src/autenticacion.php';
redirigir(empty($_SESSION['usuario']) ? '/login.php' : '/agenda.php');
