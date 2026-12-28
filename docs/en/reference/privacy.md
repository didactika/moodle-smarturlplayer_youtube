---
title: "Privacy"
summary: "What the extension stores about people and what leaves the site when a video is shown."
order: 30
---

## What is stored

Nothing about people. The extension has no tables, no user preferences and no scheduled tasks. It stores only the settings of the site, and it implements the Privacy API of Moodle as a plugin that holds no personal data. There is nothing to export or delete for a person.

## What leaves the site

The video is served by YouTube. The server of Moodle sends nothing to it: the browser of the person who watches does.

| Request | Sent to | When | What it carries |
|---|---|---|---|
| The player | `youtube-nocookie.com`, or `youtube.com` with the **Standard** domain | When a player is shown | The video, the [settings](page:reference/settings) as parameters and the address of the site |
| The language | With the player | When a language setting is **The language of the person viewing** | The language code of the person |
| The cover | `i.ytimg.com` | When Smart URL shows the thumbnail of the video as the cover | The video |

As any request of a browser, these also give YouTube the IP address and the data of the browser. With the privacy-enhanced domain, YouTube states that it stores no cookies until the video is played. What YouTube does with the requests is set by its own privacy policy.

A script that a site adds to [drive the player](page:guides/developers/drive-the-player) loads more code from YouTube.
