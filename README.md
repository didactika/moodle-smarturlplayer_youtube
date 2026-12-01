# Player for YouTube

A player of [Smart URL](https://github.com/didactika/moodle-mod_smarturl).

Plays the YouTube links of Smart URL with the YouTube IFrame player, configured once for the whole site. Smart URL still
shows a standard YouTube preview when this extension is absent or disabled.

Install this directory at `mod/smarturl/media/player/youtube` in Moodle 4.5 or `public/mod/smarturl/media/player/youtube`
in Moodle 5.3. Use the release that matches the Moodle version, and install Smart URL first.

## Settings

Moodle draws the page; the styles of Smart URL give it the look of the Didactika design system (each heading opens a
section, the rows are apart by a line, an on or off setting reads as a switch, and the fields and selects are those of
the system), with no script over the page.

The settings come in sections: Player, Playback, Controls, Captions and language, and Around the video.

*Site administration > Plugins > Activity modules > Smart URL*, then the settings of the YouTube player
(`/admin/settings.php?section=modsmarturl_smarturlplayer_youtube`).

| Setting | Player parameter | Default |
|---|---|---|
| Embed domain | `www.youtube-nocookie.com` or `www.youtube.com` | Privacy-enhanced |
| Start playing automatically | `autoplay` | Off |
| Start muted | `mute` | Off |
| Play in a loop | `loop` and `playlist` | Off |
| Hide player controls | `controls` | Off |
| Allow full screen | `fs` | On |
| Disable keyboard controls | `disablekb` | Off |
| Play inside the page on mobile devices | `playsinline` | On |
| Show captions by default | `cc_load_policy` | Off |
| Show video annotations | `iv_load_policy` | Off |
| Suggest videos from any channel | `rel` | Off (only the same channel) |
| Allow control from the page | `enablejsapi` | Off |
| Captions language | `cc_lang_pref` (a language, or the one of the person viewing) | YouTube decides |
| Player language | `hl` (a language, or the one of the person viewing) | YouTube decides |
| Progress bar colour | `color` | Red |

The start time of a link (`t=90`, `t=1m30s`, `start=90`) is kept, and `origin` is always the site, as YouTube asks.
`modestbranding` and `showinfo` are not offered: YouTube no longer applies them.

## Testing

Create a Smart URL with a YouTube link (for example `https://youtu.be/dQw4w9WgXcQ?t=30`), change the settings above
and open the activity: the address of the player frame carries the parameters of the table.

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
