const formulario = document.querySelector('[data-listado]');
const resultados = document.getElementById('resultados-productos');
const estado = document.getElementById('estado-listado');
let temporizador;
let solicitud;

function cancelar() {
    clearTimeout(temporizador);
    solicitud?.abort();
    solicitud = null;
    resultados.removeAttribute('aria-busy');
}

function urlDelFormulario() {
    const url = new URL(formulario.action);
    for (const [campo, valor] of new FormData(formulario)) {
        if (valor !== '') {
            url.searchParams.set(campo, valor);
        }
    }
    return url;
}

function sincronizarFormulario(url) {
    for (const [campo, valor] of Object.entries({q: '', estado: 'activos', fecha_desde: '', fecha_hasta: '', per_page: '15'})) {
        formulario.elements[campo].value = url.searchParams.get(campo) ?? valor;
    }
}

async function cargar(url, historial = 'pushState') {
    cancelar();
    const actual = new AbortController();
    solicitud = actual;
    resultados.setAttribute('aria-busy', 'true');
    estado.textContent = 'Cargando resultados…';

    try {
        const respuesta = await fetch(url, {
            signal: actual.signal,
            credentials: 'same-origin',
            headers: {'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html'},
        });
        if (solicitud !== actual) return;
        if (respuesta.redirected || respuesta.status === 401 || respuesta.status === 419) {
            estado.textContent = 'La sesión expiró. Recargue la página para iniciar sesión.';
            return;
        }
        if (!respuesta.ok || !respuesta.headers.get('content-type')?.includes('text/html')) {
            throw new Error('No se pudo actualizar el listado. Revise los filtros e intente de nuevo.');
        }
        const html = await respuesta.text();
        if (solicitud !== actual) return;
        resultados.innerHTML = html;
        if (historial && url.href !== location.href) window.history[historial](null, '', url);
        estado.textContent = 'Resultados actualizados.';
    } catch (error) {
        if (solicitud === actual) estado.textContent = error.message;
    } finally {
        if (solicitud === actual) {
            solicitud = null;
            resultados.removeAttribute('aria-busy');
        }
    }
}

formulario.addEventListener('submit', evento => {
    evento.preventDefault();
    cargar(urlDelFormulario());
});

formulario.addEventListener('input', evento => {
    if (evento.target.name !== 'q') return;
    cancelar();
    estado.textContent = '';
    temporizador = setTimeout(() => cargar(urlDelFormulario(), 'replaceState'), 300);
});

formulario.addEventListener('change', evento => {
    if (evento.target.name !== 'q') cargar(urlDelFormulario());
});

document.addEventListener('click', evento => {
    const enlace = evento.target.closest('a[data-pagina], a[data-limpiar]');
    if (!enlace || evento.button !== 0 || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) return;
    const url = new URL(enlace.href);
    if (url.origin !== location.origin) return;

    evento.preventDefault();
    sincronizarFormulario(url);
    cargar(url);
});

window.addEventListener('popstate', () => {
    const url = new URL(location.href);
    sincronizarFormulario(url);
    cargar(url, null);
});
