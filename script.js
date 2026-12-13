/* =====================================================
   1. MENÚ HAMBURGUESA
   ===================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const hamburguesa = document.getElementById('btn-hambur');
    const navmenu = document.querySelector('.navmenu');
    const navLinks = document.querySelectorAll('.navmenu a');

    // Abrir y cerrar el menú al hacer clic en el botón hamburguesa
    hamburguesa.addEventListener('click', () => {
        hamburguesa.classList.toggle('active');
        navmenu.classList.toggle('active');
    });

    // Cerrar el menú cuando el usuario hace clic en cualquier enlace
    navLinks.forEach((enlace) => {
        enlace.addEventListener('click', () => {
            hamburguesa.classList.remove('active');
            navmenu.classList.remove('active');
        });
    });

    // Cerrar el menú al hacer clic fuera de la navegación
    document.addEventListener('click', (e) => {
        if (!hamburguesa.contains(e.target) && !navmenu.contains(e.target)) {
            hamburguesa.classList.remove('active');
            navmenu.classList.remove('active');
        }
    });
});


/* =====================================================
   2. VENTANA PARA CONFIRMAR LA DESCARGA DE LOS PDF
   (solo con sesión iniciada)
   ===================================================== */
(() => {
    const modal = document.getElementById('modal-descarga');
    const campoNombre = document.getElementById('modal-nombre');
    const botonAceptar = document.getElementById('modal-aceptar');
    const botonCancelar = document.getElementById('modal-cancelar');
    let rutaPdf = '';

    function abrirModal(ruta) {
        rutaPdf = ruta;
        // El nombre sugerido sale del parámetro "archivo", sin ".pdf"
        const nombreArchivo = decodeURIComponent((ruta.split('archivo=')[1] || ruta).split('&')[0].split('/').pop());
        campoNombre.value = nombreArchivo.replace(/\.pdf$/i, '');
        modal.classList.add('abierto');
        modal.setAttribute('aria-hidden', 'false');
        campoNombre.focus();
        campoNombre.select();
    }

    function cerrarModal() {
        modal.classList.remove('abierto');
        modal.setAttribute('aria-hidden', 'true');
    }

    function descargar() {
        // Quita caracteres que no se permiten en nombres de archivo
        const nombre = campoNombre.value.trim().replace(/[\\/:*?"<>|]/g, '') || 'documento';
        const enlace = document.createElement('a');
        enlace.href = rutaPdf;
        enlace.download = nombre + '.pdf';
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();
        cerrarModal();
    }

    // Los botones "Descargar PDF" abren la ventana (si hay sesión)
    // o mandan al formulario de inicio de sesión (si no la hay)
    document.querySelectorAll('.btn-descarga').forEach((boton) => {
        boton.addEventListener('click', (e) => {
            e.preventDefault();
            if (!window.SESION_ACTIVA) {
                window.location.href = 'sesion/formularios.php?aviso=pdf';
                return;
            }
            abrirModal(boton.getAttribute('href'));
        });
    });

    botonAceptar.addEventListener('click', descargar);
    botonCancelar.addEventListener('click', cerrarModal);

    // Cerrar al hacer clic fuera de la caja
    modal.addEventListener('click', (e) => {
        if (e.target === modal) cerrarModal();
    });

    // Enter descarga y Escape cancela
    campoNombre.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') descargar();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('abierto')) cerrarModal();
    });
})();


/* =====================================================
   3. BARRAS DE HABILIDADES
   Se llenan cada vez que la sección entra en pantalla
   ===================================================== */
(() => {
    const seccion = document.getElementById('Habilidades');
    if (!seccion) return;

    // Si el navegador no soporta IntersectionObserver, las barras se ven llenas siempre
    if (!('IntersectionObserver' in window)) return;

    // Esta clase hace que las barras arranquen vacías (ver CSS)
    document.documentElement.classList.add('js');

    const observador = new IntersectionObserver((entradas) => {
        const e = entradas[0];
        if (e.intersectionRatio >= 0.3) {
            seccion.classList.add('visible');       // Entra: las barras se llenan
        } else if (!e.isIntersecting) {
            seccion.classList.remove('visible');    // Sale por completo: se vacían para la próxima vez
        }
    }, { threshold: [0, 0.3] });

    observador.observe(seccion);
})();


/* =====================================================
   4. VISOR DEL CURRÍCULUM (solo con sesión iniciada)
   ===================================================== */
(() => {
    const visor = document.getElementById('visor-cv');
    const marco = document.getElementById('visor-marco');
    const botonVer = document.getElementById('btn-ver-cv');
    const botonCerrar = document.getElementById('visor-cerrar');
    if (!visor || !botonVer) return;

    function abrirVisor() {
        if (!window.SESION_ACTIVA) {
            window.location.href = 'sesion/formularios.php?aviso=pdf';
            return;
        }
        marco.src = botonVer.dataset.pdf;           // El PDF se carga solo al abrir
        visor.classList.add('abierto');
        visor.setAttribute('aria-hidden', 'false');
        botonCerrar.focus();
    }

    function cerrarVisor() {
        visor.classList.remove('abierto');
        visor.setAttribute('aria-hidden', 'true');
        marco.src = 'about:blank';
        botonVer.focus();
    }

    botonVer.addEventListener('click', abrirVisor);
    botonCerrar.addEventListener('click', cerrarVisor);

    // Cerrar al hacer clic fuera de la caja
    visor.addEventListener('click', (e) => {
        if (e.target === visor) cerrarVisor();
    });

    // Escape cierra el visor
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && visor.classList.contains('abierto')) cerrarVisor();
    });
})();


/* =====================================================
   5. AÑO AUTOMÁTICO EN EL FOOTER
   ===================================================== */
(() => {
    const anio = document.getElementById('anio');
    if (anio) anio.textContent = new Date().getFullYear();
})();


/* =====================================================
   6. FORMULARIO DE CONTACTO (Web3Forms)
   ===================================================== */
(() => {
    const formulario = document.getElementById('form-contacto');
    const aviso = document.getElementById('form-aviso');
    if (!formulario) return;

    formulario.addEventListener('submit', async (e) => {
        e.preventDefault();

        const boton = formulario.querySelector('.btn-enviar');
        const textoOriginal = boton.innerHTML;
        boton.disabled = true;
        boton.textContent = 'Enviando...';
        aviso.className = 'form-aviso';
        aviso.textContent = '';

        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: new FormData(formulario)
            });
            const datos = await respuesta.json();

            if (respuesta.ok && String(datos.success) === 'true') {
                formulario.reset();
                aviso.textContent = '¡Mensaje enviado! Te responderé pronto.';
                aviso.classList.add('exito');
            } else {
                throw new Error(datos.message || 'Error al enviar');
            }
        } catch (error) {
            aviso.textContent = 'No se pudo enviar. Inténtalo de nuevo o escríbeme a diazaryana33@gmail.com.';
            aviso.classList.add('error');
        } finally {
            boton.disabled = false;
            boton.innerHTML = textoOriginal;
        }
    });
})();