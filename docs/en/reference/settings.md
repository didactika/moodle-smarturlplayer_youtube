---
title: "Settings"
summary: "Every setting of the player, its default and the parameter of the YouTube player that it sets."
order: 10
---

The settings are in **Site administration > Plugins > Activity modules > Smart URL > Extensions**, under the settings button of **Player for YouTube** (`/admin/settings.php?section=modsmarturl_smarturlplayer_youtube`). The extension has no scheduled tasks. They are stored in the component `smarturlplayer_youtube`.

## Player

| Setting | Name | Values | Default | In the player address |
|---|---|---|---|---|
| **Embed domain** | `domain` | **Privacy-enhanced (youtube-nocookie.com)** (`private`), **Standard (youtube.com)** (`standard`) | Privacy-enhanced | The host of the address |
| **Let the scripts of the site drive the player** | `enablejsapi` | On, off | Off | `enablejsapi=1` when on |

## Playback

| Setting | Name | Default | In the player address |
|---|---|---|---|
| **Start playing automatically** | `autoplay` | Off | `autoplay` |
| **Start muted** | `mute` | Off | `mute` |
| **Play in a loop** | `loop` | Off | `loop=1` and `playlist` with the video, when on |
| **Play inside the page on mobile devices** | `playsinline` | On | `playsinline` |

## Controls

| Setting | Name | Values | Default | In the player address |
|---|---|---|---|---|
| **Hide player controls** | `hidecontrols` | On, off | Off | `controls=0` when on |
| **Allow full screen** | `fullscreen` | On, off | On | `fs` |
| **Disable keyboard controls** | `disablekeyboard` | On, off | Off | `disablekb` |
| **Progress bar colour** | `progresscolor` | **Red**, **White** | Red | `color=white` when white |

## Captions and language

| Setting | Name | Values | Default | In the player address |
|---|---|---|---|---|
| **Show captions by default** | `captions` | On, off | Off | `cc_load_policy=1` when on |
| **Captions language** | `captionslanguage` | **Let YouTube decide**, **The language of the person viewing**, or a language | Let YouTube decide | `cc_lang_pref` |
| **Player language** | `interfacelanguage` | **Let YouTube decide**, **The language of the person viewing**, or a language | Let YouTube decide | `hl` |

With **The language of the person viewing**, the player takes the Moodle language of each person, without its variant: `es_mx` is sent as `es`.

## Around the video

| Setting | Name | Default | In the player address |
|---|---|---|---|
| **Show video annotations** | `annotations` | Off | `iv_load_policy=1` when on, `3` when off |
| **Suggest videos from any channel** | `relatedanychannel` | Off | `rel=1` when on; `rel=0`, only the same channel, when off |

## Always in the address

The address always names the site as `origin`, and keeps the start time of the link as `start`. What each parameter does is defined by YouTube in its [player parameters](https://developers.google.com/youtube/player_parameters).
