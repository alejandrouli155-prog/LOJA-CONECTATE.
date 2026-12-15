/* Loja Conecta · interacciones de interfaz */
(function () {
    "use strict";

    /* Menú móvil */
    const boton = document.getElementById("botonMenu");
    const nav = document.getElementById("menuPrincipal");

    if (boton && nav) {
        boton.addEventListener("click", function () {
            const abierto = nav.classList.toggle("nav--abierto");
            boton.setAttribute("aria-expanded", abierto ? "true" : "false");
        });
    }

    /* Cerrar el menú de usuario al hacer clic fuera */
    document.addEventListener("click", function (evento) {
        document.querySelectorAll("details.menu-usuario[open]").forEach(function (detalle) {
            if (!detalle.contains(evento.target)) {
                detalle.removeAttribute("open");
            }
        });
    });

    /* Vista previa de la fotografía */
    const inputFoto = document.getElementById("inputFoto");
    const preview = document.getElementById("fotoPreview");

    if (inputFoto && preview) {
        inputFoto.addEventListener("change", function () {
            const archivo = inputFoto.files && inputFoto.files[0];
            const imagen = preview.querySelector("img");

            if (!archivo) {
                preview.style.display = "none";
                return;
            }

            const lector = new FileReader();
            lector.onload = function (evento) {
                imagen.src = evento.target.result;
                preview.style.display = "block";
            };
            lector.readAsDataURL(archivo);

            const etiqueta = document.getElementById("nombreFoto");
            if (etiqueta) {
                etiqueta.textContent = archivo.name + " · " + Math.round(archivo.size / 1024) + " KB";
            }
        });
    }

    /* Contador de caracteres */
    document.querySelectorAll("[data-contador]").forEach(function (campo) {
        const destino = document.querySelector(campo.dataset.contador);
        if (!destino) {
            return;
        }

        const actualizar = function () {
            destino.textContent = campo.value.length + " caracteres";
        };

        campo.addEventListener("input", actualizar);
        actualizar();
    });

    /* Aviso flotante: se oculta solo */
    const toast = document.getElementById("toast");
    if (toast) {
        window.setTimeout(function () {
            toast.style.transition = "opacity .4s ease, transform .4s ease";
            toast.style.opacity = "0";
            toast.style.transform = "translateY(10px)";
            window.setTimeout(function () {
                toast.remove();
            }, 400);
        }, 6000);
    }

    /* Copiar enlace del reporte */
    document.querySelectorAll("[data-copiar]").forEach(function (boton) {
        boton.addEventListener("click", function () {
            const enlace = boton.dataset.copiar;
            const textoOriginal = boton.textContent;

            const confirmar = function () {
                boton.textContent = "✅ Enlace copiado";
                window.setTimeout(function () {
                    boton.textContent = textoOriginal;
                }, 2200);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(enlace).then(confirmar).catch(function () {
                    window.prompt("Copia el enlace de este reporte:", enlace);
                });
            } else {
                window.prompt("Copia el enlace de este reporte:", enlace);
            }
        });
    });

    /* Confirmación simple para acciones delicadas */
    document.querySelectorAll("[data-confirmar]").forEach(function (formulario) {
        formulario.addEventListener("submit", function (evento) {
            if (!window.confirm(formulario.dataset.confirmar)) {
                evento.preventDefault();
            }
        });
    });
})();
