---
title: "Privacidad"
summary: "Lo que la extensión guarda sobre las personas y lo que sale del sitio cuando se muestra un vídeo."
order: 30
---

## Qué se guarda

Nada sobre las personas. La extensión no tiene tablas, preferencias de usuario ni tareas programadas. Solo guarda los ajustes del sitio, e implementa la API de privacidad de Moodle como una extensión que no almacena datos personales. No hay nada que exportar ni borrar de una persona.

## Qué sale del sitio

El vídeo lo sirve YouTube. El servidor de Moodle no le envía nada: lo hace el navegador de quien ve el vídeo.

| Petición | Destino | Cuándo | Qué lleva |
|---|---|---|---|
| El reproductor | `youtube-nocookie.com`, o `youtube.com` con el dominio **Estándar** | Cuando se muestra un reproductor | El vídeo, los [ajustes](page:reference/settings) como parámetros y la dirección del sitio |
| El idioma | Con el reproductor | Cuando un ajuste de idioma es **El idioma de la persona que lo ve** | El código de idioma de la persona |
| La portada | `i.ytimg.com` | Cuando Smart URL muestra la miniatura del vídeo como portada | El vídeo |

Como cualquier petición de un navegador, estas entregan además a YouTube la dirección IP y los datos del navegador. Con el dominio de privacidad mejorada, YouTube afirma que no guarda cookies hasta que se reproduce el vídeo. Lo que YouTube hace con las peticiones lo determina su propia política de privacidad.

Un script que el sitio añada para [manejar el reproductor](page:guides/developers/drive-the-player) carga más código de YouTube.
