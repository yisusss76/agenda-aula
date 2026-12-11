<?php
function etiquetaAviso(string $fechaHora, string $estado, DateTimeImmutable $ahora): string
{
    if ($estado === 'completado') {
        return '';
    }
    $fecha = new DateTimeImmutable($fechaHora, new DateTimeZone('Europe/Madrid'));
    $segundos = $fecha->getTimestamp() - $ahora->getTimestamp();
    if ($segundos < 0) {
        return 'Vencido';
    }
    return $segundos <= 48 * 3600 ? 'Próximo' : '';
}
function avisosDeEventos(array $eventos, DateTimeImmutable $ahora): array
{
    $avisos = [];
    foreach ($eventos as $evento) {
        $etiqueta = etiquetaAviso($evento['fecha_hora'], $evento['estado'], $ahora);
        if ($etiqueta !== '') {
            $avisos[] = ['id'=>(int)$evento['id'], 'titulo'=>$evento['titulo'], 'etiqueta'=>$etiqueta];
        }
    }
    return $avisos;
}
