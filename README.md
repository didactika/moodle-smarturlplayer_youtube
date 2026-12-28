<div align="center">

<img src="docs/_assets/icon.svg" width="96" alt="Player for YouTube icon">

# Player for YouTube

*Plays the YouTube links of Smart URL in the YouTube player, with every option of the player set once for the site*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-smarturlplayer_youtube?filter=v*-m405&style=flat-square)](https://github.com/didactika/moodle-smarturlplayer_youtube/releases)
[![Moodle](https://img.shields.io/badge/Moodle-4.5_to_5.2-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [Configuration](#configuration) • [Scripts of the site](#scripts-of-the-site) • [Development](#development) • [Troubleshooting](#troubleshooting)

</div>

Player for YouTube (**smarturlplayer_youtube**) is a player extension of [Smart URL](https://github.com/didactika/moodle-mod_smarturl). Smart URL already shows a YouTube link as a privacy-enhanced embedded video; this extension lets the administrator decide how that player behaves for the whole site: where it is embedded from, how it starts, which controls and captions it shows, what YouTube puts around the video and whether the page may control it. Teachers only paste the link.

## Overview

- **Every YouTube link as it is shared**: `youtu.be`, `watch?v=`, `shorts/`, `live/` and `embed/` links of `youtube.com` and `youtube-nocookie.com`.
- **The start time of the link is kept**: `t=90`, `t=1m30s` or `start=90`.
- **Privacy-enhanced by default**: videos are embedded from `youtube-nocookie.com`, which stores no cookies until the video plays.
- **Every option of the player, once for the site**: autoplay, mute, loop, controls, full screen, keyboard, inline playback on mobile, captions and their language, the language of the player, annotations, related videos and the colour of the progress bar.
- **The features of the player**: the frame lends the player what YouTube embeds it with, so 360° videos follow the device and protected videos play.
- **Scripts of the site**: they can drive the player through the YouTube IFrame API.

## Installation

**Requirements:** Moodle 4.5 to 5.2 and PHP 8.1 or newer, with [Smart URL](https://github.com/didactika/moodle-mod_smarturl) `1.0.1-m405` or later installed first.

**From a release:** download the release ZIP of this line (`-m405`), open **Site administration → Plugins → Install plugins**, upload the package and follow the prompts. Moodle places it in `mod/smarturl/media/player/youtube`, or `public/mod/smarturl/media/player/youtube` from Moodle 5.1 on.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlplayer_youtube.git mod/smarturl/media/player/youtube
php admin/cli/upgrade.php --non-interactive
```

On Moodle 5.1 and 5.2 clone it into `public/mod/smarturl/media/player/youtube`.

The extension is enabled once installed. **Site administration → Plugins → Activity modules → Smart URL → Extensions** enables or disables it and opens its settings. Disabled or absent, Smart URL still embeds YouTube links with its own privacy-enhanced player.

### Branches and releases

| Branch | Moodle | Directory | Release |
|--------|--------|-----------|---------|
| `main` | 5.3 | `public/mod/smarturl/media/player/youtube` | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | `mod/smarturl/media/player/youtube`, under `public/` from 5.1 | `X.Y.Z-m405` |

A release is named after the delivery and the lowest Moodle version of the line, like the releases of Smart URL: install the one that matches your Moodle and your Smart URL. The release ZIP carries the English strings only; the other languages come from the Moodle language packs.

## Usage

Create a Smart URL and paste a YouTube link as its **Link**:

| Link | Example |
|---|---|
| Short link | `https://youtu.be/dQw4w9WgXcQ?t=30` |
| Watch page | `https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=1m30s` |
| Short, live or embed | `https://www.youtube.com/shorts/<id>`, `.../live/<id>`, `.../embed/<id>` |
| Privacy-enhanced embed | `https://www.youtube-nocookie.com/embed/<id>?start=90` |

With the viewer layout **Automatic** or **Embedded**, the video plays inside the activity. Its cover is the thumbnail YouTube publishes for it, for the cover sources **Automatic** and **Provider image**. Only the start time of the link is kept: everything else comes from the settings of the site.

## Configuration

**Site administration → Plugins → Activity modules → Smart URL → Extensions**, then the settings button of **Player for YouTube** (`/admin/settings.php?section=modsmarturl_smarturlplayer_youtube`). The settings come in five sections.

| Section | Setting | Player parameter | Default |
|---|---|---|---|
| Player | Embed domain | `www.youtube-nocookie.com` or `www.youtube.com` | Privacy-enhanced |
| | Let the scripts of the site drive the player | `enablejsapi` | Off |
| Playback | Start playing automatically | `autoplay` | Off |
| | Start muted | `mute` | Off |
| | Play in a loop | `loop` and `playlist` | Off |
| | Play inside the page on mobile devices | `playsinline` | On |
| Controls | Hide player controls | `controls` | Off |
| | Allow full screen | `fs` | On |
| | Disable keyboard controls | `disablekb` | Off |
| | Progress bar colour | `color` | Red |
| Captions and language | Show captions by default | `cc_load_policy` | Off |
| | Captions language | `cc_lang_pref`: a language, or the one of the person viewing | YouTube decides |
| | Player language | `hl`: a language, or the one of the person viewing | YouTube decides |
| Around the video | Show video annotations | `iv_load_policy` | Off |
| | Suggest videos from any channel | `rel` | Off (only the same channel) |

`modestbranding` and `showinfo` are not offered: YouTube no longer applies them.

> [!TIP]
> Browsers usually block a video that starts playing with sound. Turn on **Start muted** together with **Start playing automatically**.

## Scripts of the site

With **Let the scripts of the site drive the player** on, the player accepts the messages of the [YouTube IFrame API](https://developers.google.com/youtube/iframe_api_reference) from the site. The address of the player always names the site as its `origin`, with its port when it has one, so YouTube answers only the pages of the site. It changes nothing of what the player shows: its controls are shown or hidden with **Hide player controls**, and where YouTube places them is up to YouTube.

### Privacy

The extension stores no personal data. The video is served by YouTube, which receives the requests of the browser of the person who watches; with the privacy-enhanced domain YouTube stores no cookies until the video is played.

## Development

The tests run in a Moodle checkout with Smart URL and this extension installed:

```bash
vendor/bin/phpunit --testsuite smarturlplayer_youtube_testsuite
php admin/tool/behat/cli/init.php
vendor/bin/behat --config /path/to/behatdata/behatrun/behat/behat.yml --tags=@smarturlplayer_youtube
```

PHPUnit covers the embed address every setting builds, the origin of the site and the features the frame lends; Behat opens an activity in a browser and checks the player the site configures.

Pull requests to `main` and `MOODLE_*_STABLE` run `moodle-plugin-ci` against the lowest and the highest Moodle version in `$plugin->supported`, inside the matching line of Smart URL. A release is published when `$plugin->release` has its section in [CHANGELOG.md](CHANGELOG.md).

## Troubleshooting

| Problem | Check |
|---|---|
| A YouTube link shows the player of Smart URL, not the one of the site | The extension is disabled under **Extensions**. |
| A YouTube link shows as a plain link | The link is not one of the [forms recognised](#usage), for example a channel or a playlist without a video. |
| The video does not start on its own | The browser blocked autoplay with sound. Turn on **Start muted**. |
| The captions do not show | The video has no captions in that language, or **Show captions by default** is off and the person turned them off on YouTube. |
| Scripts of the page get no answer from the player | **Let the scripts of the site drive the player** is off, or the scripts run on another site than the one in `$CFG->wwwroot`. |
| YouTube says the video cannot be played here | Its owner does not allow it to be embedded on other sites. |

## Getting help

Open an [issue](https://github.com/didactika/moodle-smarturlplayer_youtube/issues) with your Moodle, PHP and Smart URL versions, the link of the video and what you expected to happen.
