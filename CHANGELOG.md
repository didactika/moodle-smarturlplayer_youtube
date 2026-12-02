# Changelog

## [1.0.0-m405]

- Supports Moodle 4.5 to 5.2, like the line of Smart URL it belongs to, and needs Smart URL 1.0.1-m405. The player asks the frame that holds it for the browser features YouTube embeds it with (encrypted media, picture in picture, the motion sensors, the clipboard and sharing), so 360° and protected videos play.
- The origin sent to YouTube keeps the port of the site, so the scripts of a page can control the player on a site served on a port.
- Named Player for YouTube: YouTube is a brand of Google, so the plugin is named for it, not after it.
- Captions are only forced on when the site asks for it: cc_load_policy is sent with its one documented value, 1, and left out otherwise.
- Its settings come in sections (player, playback, controls, captions and language, around the video) styled with the design system by Smart URL, which Moodle still draws.
- Initial release for Moodle 4.5.
- Every option of the YouTube IFrame player that makes sense for a whole site can be set: embed domain, autoplay, mute, loop, controls, full screen, keyboard, inline playback, captions and their language, annotations, related videos, player language, progress bar colour, and scripts of the site driving the player.
