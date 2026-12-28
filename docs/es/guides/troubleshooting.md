---
title: "Solución de problemas"
summary: "Los problemas habituales con el reproductor, sus causas y sus soluciones."
order: 90
---

| Síntoma | Causa | Solución |
|---|---|---|
| Los ajustes del reproductor no tienen efecto | La extensión está desactivada y Smart URL usa su propio reproductor | Active su interruptor en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones** |
| La página de ajustes no está en el menú de la Administración del sitio | Se llega a ella desde la lista de extensiones | Abra **Extensiones** y pulse el botón de ajustes de **Reproductor para YouTube** |
| Un enlace de YouTube se muestra como un botón o un enlace | El enlace no es de un vídeo, como un canal o una lista de reproducción, o la **Vista del visor** es **Enlace externo** | Use un [enlace de un vídeo](page:guides/teachers/add-a-youtube-video#enlaces-que-se-reproducen-en-el-reproductor) y ponga la **Vista del visor** en **Automático** |
| El vídeo se abre en YouTube | **Abrir en** es **Sitio externo**, **Pestaña externa** o **Ventana externa** | Ponga **Abrir en** en **Automático** en la actividad |
| El vídeo no empieza solo | El navegador ha bloqueado la reproducción automática con sonido | Active **Empezar sin sonido** junto con **Reproducir automáticamente** |
| Con **Portada con botón** hace falta una segunda pulsación para reproducir | Al seleccionar la portada se carga el reproductor, que espera salvo que empiece solo | Active **Reproducir automáticamente**, o use la **Vista del visor** **Automático** |
| No se ven los subtítulos | El vídeo no tiene subtítulos en ese idioma, o **Mostrar subtítulos por defecto** está desactivado | Active el ajuste y compruebe en YouTube que el vídeo tiene subtítulos |
| Un script no recibe respuesta del reproductor | **Permitir que los scripts del sitio manejen el reproductor** está desactivado, o la página no está en la dirección de `$CFG->wwwroot` | Vea [Manejar el reproductor desde un script](page:guides/developers/drive-the-player) |
| YouTube dice que el vídeo no se puede reproducir aquí | Su propietario no permite insertarlo en otros sitios | Use otro vídeo, o ponga **Abrir en** en **Pestaña externa** |
| La extensión vuelve después de desinstalarla | Su carpeta no se borró | Borre la carpeta y desinstálela otra vez |

Para informar de un error, abra una [incidencia](https://github.com/didactika/moodle-smarturlplayer_youtube/issues) con las versiones de Moodle, PHP y Smart URL, el enlace del vídeo y lo que esperaba que ocurriera.
