---
title: "Ajustes"
summary: "Todos los ajustes del reproductor, su valor por defecto y el parámetro del reproductor de YouTube que fija cada uno."
order: 10
---

Los ajustes están en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**, en el botón de ajustes de **Reproductor para YouTube** (`/admin/settings.php?section=modsmarturl_smarturlplayer_youtube`). La extensión no tiene tareas programadas. Se guardan en el componente `smarturlplayer_youtube`.

## Reproductor

| Ajuste | Nombre | Valores | Por defecto | En la dirección del reproductor |
|---|---|---|---|---|
| **Dominio de inserción** | `domain` | **Privacidad mejorada (youtube-nocookie.com)** (`private`), **Estándar (youtube.com)** (`standard`) | Privacidad mejorada | El servidor de la dirección |
| **Permitir que los scripts del sitio manejen el reproductor** | `enablejsapi` | Sí, no | No | `enablejsapi=1` si está activado |

## Reproducción

| Ajuste | Nombre | Por defecto | En la dirección del reproductor |
|---|---|---|---|
| **Reproducir automáticamente** | `autoplay` | No | `autoplay` |
| **Empezar sin sonido** | `mute` | No | `mute` |
| **Reproducir en bucle** | `loop` | No | `loop=1` y `playlist` con el vídeo, si está activado |
| **Reproducir dentro de la página en dispositivos móviles** | `playsinline` | Sí | `playsinline` |

## Controles

| Ajuste | Nombre | Valores | Por defecto | En la dirección del reproductor |
|---|---|---|---|---|
| **Ocultar los controles del reproductor** | `hidecontrols` | Sí, no | No | `controls=0` si está activado |
| **Permitir pantalla completa** | `fullscreen` | Sí, no | Sí | `fs` |
| **Desactivar los controles de teclado** | `disablekeyboard` | Sí, no | No | `disablekb` |
| **Color de la barra de progreso** | `progresscolor` | **Rojo**, **Blanco** | Rojo | `color=white` si es blanco |

## Subtítulos e idioma

| Ajuste | Nombre | Valores | Por defecto | En la dirección del reproductor |
|---|---|---|---|---|
| **Mostrar subtítulos por defecto** | `captions` | Sí, no | No | `cc_load_policy=1` si está activado |
| **Idioma de los subtítulos** | `captionslanguage` | **Que decida YouTube**, **El idioma de la persona que lo ve** o un idioma | Que decida YouTube | `cc_lang_pref` |
| **Idioma del reproductor** | `interfacelanguage` | **Que decida YouTube**, **El idioma de la persona que lo ve** o un idioma | Que decida YouTube | `hl` |

Con **El idioma de la persona que lo ve**, el reproductor toma el idioma de Moodle de cada persona, sin su variante: `es_mx` se envía como `es`.

## Alrededor del vídeo

| Ajuste | Nombre | Por defecto | En la dirección del reproductor |
|---|---|---|---|
| **Mostrar las anotaciones del vídeo** | `annotations` | No | `iv_load_policy=1` si está activado, `3` si no |
| **Sugerir vídeos de cualquier canal** | `relatedanychannel` | No | `rel=1` si está activado; `rel=0`, solo el mismo canal, si no |

## Siempre en la dirección

La dirección siempre indica el sitio como `origin`, y conserva el momento de inicio del enlace como `start`. Lo que hace cada parámetro lo define YouTube en sus [parámetros del reproductor](https://developers.google.com/youtube/player_parameters).
