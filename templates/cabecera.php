<?php
function inicio(string $titulo): void
{
    ?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= texto($titulo) ?> · Agenda Aula</title><link rel="stylesheet" href="/assets/css/estilos.css"></head><body>
    <a class="salto" href="#contenido">Saltar al contenido</a>
    <header><nav aria-label="Principal"><a class="marca" href="/">Agenda Aula</a>
    <?php if (!empty($_SESSION['usuario'])): ?><a href="/logout.php">Cerrar sesión</a><?php endif; ?></nav></header><main id="contenido">
    <?php if (isset($_SESSION['mensaje'])): ?><p role="status" class="mensaje"><?= texto($_SESSION['mensaje']) ?></p><?php unset($_SESSION['mensaje']); endif;
}
function entrada(string $campo, string $etiqueta, array $datos, array $errores, string $tipo, int $maximo = 0): void
{
    ?><label for="<?= $campo ?>"><?= texto($etiqueta) ?></label>
    <input id="<?= $campo ?>" type="<?= $tipo ?>" name="<?= $campo ?>" value="<?= texto($datos[$campo] ?? '') ?>" required <?= $maximo ? 'maxlength="'.$maximo.'"' : '' ?> <?= isset($errores[$campo]) ? 'aria-invalid="true" aria-describedby="error-'.$campo.'"' : '' ?>>
    <?php if (isset($errores[$campo])): ?><small class="error" id="error-<?= $campo ?>"><?= texto($errores[$campo]) ?></small><?php endif;
}
