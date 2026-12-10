<?php
require __DIR__ . '/../src/avisos.php';
$zona = new DateTimeZone('Europe/Madrid');
$ahora = new DateTimeImmutable('2026-03-28 12:00:00', $zona);
foreach ([-60=>'Vencido',0=>'Próximo',86400=>'Próximo',172800=>'Próximo',176400=>''] as $segundos => $esperada) {
    $fecha = $ahora->setTimestamp($ahora->getTimestamp() + $segundos)->format('Y-m-d H:i:s');
    if (etiquetaAviso($fecha, 'pendiente', $ahora) !== $esperada || etiquetaAviso($fecha, 'completado', $ahora) !== '') {
        throw new RuntimeException('Fallo en el límite ' . $segundos);
    }
}
echo 'Límites y cambio de hora de Madrid correctos.' . PHP_EOL;
