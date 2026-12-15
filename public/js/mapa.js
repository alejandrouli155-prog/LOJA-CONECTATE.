/* Loja Conecta · mapas con Leaflet + OpenStreetMap */
(function () {
    "use strict";

    const CENTRO_LOJA = [-3.9931, -79.2042];
    const COLORES = {
        pendiente: "#d99a00",
        en_proceso: "#2b7fc4",
        resuelto: "#0d7f5c",
        rechazado: "#c94b3f"
    };

    function crearMapa(elemento, zoom) {
        const mapa = L.map(elemento, {
            center: CENTRO_LOJA,
            zoom: zoom || 13,
            scrollWheelZoom: false
        });

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(mapa);

        return mapa;
    }

    function escapar(texto) {
        const div = document.createElement("div");
        div.textContent = texto == null ? "" : String(texto);
        return div.innerHTML;
    }

    window.LojaConectaMapas = {
        /* Mapa con todos los reportes del explorador */
        iniciarReportes: function (elemento) {
            if (!elemento || typeof L === "undefined") {
                return;
            }

            const mapa = crearMapa(elemento, 13);
            let marcadores = [];

            try {
                marcadores = JSON.parse(elemento.dataset.marcadores || "[]");
            } catch (error) {
                marcadores = [];
            }

            const capa = L.featureGroup().addTo(mapa);

            marcadores.forEach(function (reporte) {
                const color = COLORES[reporte.estado_clase] || "#0d7f5c";
                const marcador = L.circleMarker([reporte.lat, reporte.lng], {
                    radius: 8,
                    color: "#ffffff",
                    weight: 2,
                    fillColor: color,
                    fillOpacity: 0.95
                }).addTo(capa);

                marcador.bindPopup(
                    '<span class="popup-reporte__titulo">' + escapar(reporte.titulo) + "</span>" +
                    '<span class="popup-reporte__meta">' + escapar(reporte.categoria) + " · " + escapar(reporte.barrio) + "</span>" +
                    '<span class="popup-reporte__estado">' + escapar(reporte.estado) + "</span><br>" +
                    '<a href="' + reporte.url + '" style="font-size:.78rem;font-weight:700">Ver detalle →</a>'
                );
            });

            if (marcadores.length > 0) {
                mapa.fitBounds(capa.getBounds().pad(0.2));
            }

            if (elemento.dataset.altura) {
                mapa.invalidateSize();
            }
        },

        /* Mapa del formulario: el ciudadano marca la ubicación */
        iniciarSelector: function (elemento) {
            if (!elemento || typeof L === "undefined") {
                return;
            }

            const latInput = document.getElementById("latitud");
            const lngInput = document.getElementById("longitud");
            const etiqueta = document.getElementById("coordenadas");
            const botonUbicacion = document.getElementById("usarUbicacion");

            const latInicial = parseFloat(elemento.dataset.lat);
            const lngInicial = parseFloat(elemento.dataset.lng);
            const tieneInicial = !Number.isNaN(latInicial) && !Number.isNaN(lngInicial);

            const mapa = crearMapa(elemento, tieneInicial ? 16 : 13);
            let marcador = null;

            function colocar(lat, lng, centrar) {
                if (marcador) {
                    marcador.setLatLng([lat, lng]);
                } else {
                    marcador = L.marker([lat, lng], { draggable: true }).addTo(mapa);
                    marcador.on("dragend", function () {
                        const posicion = marcador.getLatLng();
                        colocar(posicion.lat, posicion.lng, false);
                    });
                }

                if (latInput && lngInput) {
                    latInput.value = lat.toFixed(7);
                    lngInput.value = lng.toFixed(7);
                }

                if (etiqueta) {
                    etiqueta.textContent = lat.toFixed(6) + ", " + lng.toFixed(6);
                }

                if (centrar) {
                    mapa.setView([lat, lng], Math.max(mapa.getZoom(), 16));
                }
            }

            if (tieneInicial) {
                colocar(latInicial, lngInicial, false);
            }

            mapa.on("click", function (evento) {
                colocar(evento.latlng.lat, evento.latlng.lng, false);
            });

            if (botonUbicacion) {
                botonUbicacion.addEventListener("click", function () {
                    if (!navigator.geolocation) {
                        window.alert("Tu navegador no permite obtener la ubicación. Marca el punto en el mapa.");
                        return;
                    }

                    botonUbicacion.disabled = true;
                    botonUbicacion.textContent = "Buscando ubicación…";

                    navigator.geolocation.getCurrentPosition(
                        function (posicion) {
                            colocar(posicion.coords.latitude, posicion.coords.longitude, true);
                            botonUbicacion.disabled = false;
                            botonUbicacion.textContent = "📍 Usar mi ubicación actual";
                        },
                        function () {
                            botonUbicacion.disabled = false;
                            botonUbicacion.textContent = "📍 Usar mi ubicación actual";
                            window.alert("No pudimos obtener tu ubicación. Puedes marcar el punto manualmente en el mapa.");
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                });
            }

            window.setTimeout(function () {
                mapa.invalidateSize();
            }, 200);
        },

        /* Mapa de solo lectura en el detalle del reporte */
        iniciarDetalle: function (elemento) {
            if (!elemento || typeof L === "undefined") {
                return;
            }

            const lat = parseFloat(elemento.dataset.lat);
            const lng = parseFloat(elemento.dataset.lng);

            if (Number.isNaN(lat) || Number.isNaN(lng)) {
                return;
            }

            const mapa = crearMapa(elemento, 16);
            mapa.setView([lat, lng], 16);

            L.marker([lat, lng]).addTo(mapa).bindPopup(
                '<span class="popup-reporte__titulo">' + escapar(elemento.dataset.titulo) + "</span>" +
                '<span class="popup-reporte__meta">' + escapar(elemento.dataset.barrio) + "</span>"
            );
        }
    };
})();
