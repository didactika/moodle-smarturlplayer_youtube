---
title: "Manejar el reproductor desde un script"
summary: "Reproducir, pausar y seguir un vídeo con la API IFrame de YouTube desde un script del sitio."
order: 10
---

**Quién:** un desarrollador que puede añadir JavaScript a las páginas del sitio. **Antes de empezar:** un administrador activa **Permitir que los scripts del sitio manejen el reproductor** en los [ajustes](page:reference/settings). La dirección del reproductor lleva entonces `enablejsapi=1`.

## Conectarse al reproductor

Este ejemplo va en **Administración del sitio > Apariencia > HTML adicional**, campo **Antes de cerrar BODY**. Se conecta al primer reproductor de la página y escribe sus cambios de estado en la consola del navegador.

```html
<script>
(() => {
    const attach = () => {
        const frame = document.querySelector('[data-region="player"] iframe[src*="enablejsapi=1"]');
        if (!frame) {
            return false;
        }
        window.onYouTubeIframeAPIReady = () => {
            window.sitePlayer = new YT.Player(frame, {
                events: {
                    onStateChange: (event) => console.log('YouTube state', event.data),
                },
            });
        };
        const api = document.createElement('script');
        api.src = 'https://www.youtube.com/iframe_api';
        document.head.append(api);
        return true;
    };
    if (!attach()) {
        const observer = new MutationObserver(() => {
            if (attach()) {
                observer.disconnect();
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
```

1. Guarde el campo y abra un Smart URL con un enlace de YouTube.
2. Cuando el vídeo esté en la página, abra la consola del navegador y ejecute `sitePlayer.mute(); sitePlayer.playVideo()`.

Resultado esperado: el vídeo se reproduce, y la consola muestra líneas como `YouTube state 1`. `sitePlayer.pauseVideo()` lo pausa y `sitePlayer.getCurrentTime()` da el segundo en que está. Los métodos y los estados son los de la [API IFrame de YouTube](https://developers.google.com/youtube/iframe_api_reference).

## Límites

- El script se conecta al primer reproductor que aparece en la página. Con **Portada con botón** o **Ventana de diálogo**, eso ocurre cuando la persona selecciona la portada.
- La dirección del reproductor indica como `origin` la dirección del sitio, la de `$CFG->wwwroot` con su puerto. YouTube envía sus mensajes solo a páginas de ese origen, así que una página de otro lugar no recibe respuesta.
- El ajuste no cambia nada de lo que muestra el reproductor. Sus controles se muestran u ocultan con **Ocultar los controles del reproductor**.
- El script del ejemplo carga la API desde `youtube.com`, aunque el reproductor se inserte desde `youtube-nocookie.com`.
