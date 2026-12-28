---
title: "Añadir un vídeo de YouTube"
summary: "Pegue el enlace de un vídeo en un Smart URL para que se reproduzca dentro del curso."
order: 10
---

**Quién:** un docente que puede añadir un Smart URL al curso. **Antes de empezar:** un administrador ha instalado la extensión. Tenga a mano el enlace del vídeo.

## Añadir el vídeo

1. Abra el curso, active el **Modo de edición**, pulse **Añadir contenido** en una sección y después **Actividad o recurso**.
2. Elija **Smart URL** y pulse **Añadir**.
3. Escriba el **Título** (1) de la actividad.
4. Pegue la dirección del vídeo en **Enlace** (2).

![La sección General de un Smart URL nuevo, con el Título (1) y el Enlace a un vídeo de YouTube (2)](asset:es/add-video.png)

5. En **Apariencia**, deje **Vista del visor** (1) en **Automático** y **Origen de la portada** (2) en **Automática**. Para que la portada del vídeo se vea en la página del curso, ponga **Vista en el curso** en **Tarjeta**.

![La sección Apariencia con la Vista del visor (1) en Automático y el Origen de la portada (2) en Automática](asset:es/appearance.png)

6. Pulse **Guardar cambios y volver al curso**.

## Resultado

Con la vista de **Tarjeta**, la página del curso muestra la miniatura que YouTube publica del vídeo. El botón de reproducción y las demás partes de la tarjeta son ajustes de Smart URL.

![Una sección del curso con un Smart URL mostrado como tarjeta, con la miniatura del vídeo como portada](asset:es/course-card.png)

Al entrar en la actividad se abre su página, donde el vídeo se reproduce con las opciones que ha fijado el sitio.

![La página de la actividad con el reproductor de YouTube incrustado bajo el título Big Buck Bunny](asset:es/video-page.png)

## Enlaces que se reproducen en el reproductor

| Enlace | Ejemplo |
|---|---|
| Enlace corto | `https://youtu.be/aqz-KE-bpKQ` |
| Página del vídeo | `https://www.youtube.com/watch?v=aqz-KE-bpKQ` |
| Dirección de short, directo o inserción | `https://www.youtube.com/shorts/<id>`, `.../live/<id>`, `.../embed/<id>` |
| Inserción con privacidad mejorada | `https://www.youtube-nocookie.com/embed/<id>` |

Lo único que se toma del enlace, además del vídeo, es dónde empezar: `t=90`, `t=1m30s` o `start=90`. Todo lo demás de la dirección se descarta. El enlace de un canal o de una lista de reproducción sin vídeo no es un vídeo: Smart URL lo ofrece como un enlace corriente.

## Dónde se muestra el reproductor

| Elección en la actividad | Qué ocurre |
|---|---|
| **Vista del visor**: Automático o Incrustado | El vídeo está en la página de la actividad |
| **Vista del visor**: Portada con botón | Se muestra la portada, y el reproductor se carga al seleccionarla |
| **Vista del visor**: Ventana de diálogo | El reproductor se abre en una ventana de diálogo |
| **Vista del visor**: Enlace externo | Solo un botón que abre el vídeo en YouTube |
| **Abrir en**: En el curso | El reproductor está en la página del curso |
| **Abrir en**: Sitio externo, Pestaña externa o Ventana externa | El vídeo se abre en YouTube, sin los ajustes del sitio |

El resto del formulario se describe en [Añadir o cambiar un Smart URL](https://docs.didactika.org/es/plugins/mod-smarturl/guides/add-a-smart-url/).
