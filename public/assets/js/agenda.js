const listaAvisos = document.querySelector('#avisos');
const estadoAvisos = document.querySelector('#estado-avisos');

async function actualizarAvisos() {
    try {
        const respuesta = await fetch('/api/avisos.php', { cache: 'no-store' });
        if (!respuesta.ok) throw new Error('Consulta fallida');
        const avisos = await respuesta.json();
        const etiquetas = new Map(avisos.map(aviso => [String(aviso.id), aviso.etiqueta]));
        listaAvisos.replaceChildren();
        for (const aviso of avisos) {
            const elemento = document.createElement('li');
            elemento.textContent = aviso.etiqueta + ' · ' + aviso.titulo;
            listaAvisos.append(elemento);
        }
        for (const tarjeta of document.querySelectorAll('[data-evento]')) {
            tarjeta.querySelector('[data-aviso]').textContent = etiquetas.get(tarjeta.dataset.evento) || '';
        }
        estadoAvisos.textContent = avisos.length ? '' : 'No tienes avisos.';
    } catch {
        listaAvisos.replaceChildren();
        for (const etiqueta of document.querySelectorAll('[data-aviso]')) etiqueta.textContent = '';
        estadoAvisos.textContent = 'No se han podido actualizar los avisos. Se volverá a intentar en un minuto.';
    } finally {
        window.setTimeout(actualizarAvisos, 60000);
    }
}
window.setTimeout(actualizarAvisos, 60000);
