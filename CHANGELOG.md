# Changelog

## [1.0.0-m503]

- Named Player for YouTube: YouTube is a brand of Google, so the plugin is named for it, not after it.
- Captions are only forced on when the site asks for it: cc_load_policy is sent with its one documented value, 1, and left out otherwise.
- Its settings come in sections (player, playback, controls, captions and language, around the video) styled with the design system by Smart URL, which Moodle still draws.
- Initial release for Moodle 5.3.
- Every option of the YouTube IFrame player that makes sense for a whole site can be set: embed domain, autoplay, mute, loop, controls, full screen, keyboard, inline playback, captions and their language, annotations, related videos, player language, progress bar colour and control from the page.
