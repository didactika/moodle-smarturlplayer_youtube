---
title: "Drive the player from a script"
summary: "Play, pause and follow a video with the YouTube IFrame API from a script of the site."
order: 10
---

**Who:** a developer who can add JavaScript to the pages of the site. **Before you start:** an administrator turns on **Let the scripts of the site drive the player** in the [settings](page:reference/settings). The player address then carries `enablejsapi=1`.

## Attach to the player

This example goes in **Site administration > Appearance > Additional HTML**, field **Before BODY is closed**. It attaches to the first player of the page and writes its state changes to the console of the browser.

```html
<script>
(() => {
    const attach = () => {
        const frame = document.querySelector('[data-region="player"] iframe[src*="enablejsapi=1"]');
        if (!frame) {
            return false;
        }
        window.onYouTubeIframeAPIReady = () => {
            window.sitePlayer = new YT.Player(frame, {
                events: {
                    onStateChange: (event) => console.log('YouTube state', event.data),
                },
            });
        };
        const api = document.createElement('script');
        api.src = 'https://www.youtube.com/iframe_api';
        document.head.append(api);
        return true;
    };
    if (!attach()) {
        const observer = new MutationObserver(() => {
            if (attach()) {
                observer.disconnect();
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
})();
</script>
```

1. Save the field and open a Smart URL with a YouTube link.
2. When the video is on the page, open the console of the browser and run `sitePlayer.mute(); sitePlayer.playVideo()`.

Expected result: the video plays, and the console shows lines such as `YouTube state 1`. `sitePlayer.pauseVideo()` pauses it and `sitePlayer.getCurrentTime()` gives the second it is at. The methods and states are those of the [YouTube IFrame API](https://developers.google.com/youtube/iframe_api_reference).

## Limits

- The script attaches to the first player that appears on the page. With **Cover with button** or **Dialog**, that is when the person selects the cover.
- The player address names the address of the site, the one in `$CFG->wwwroot` with its port, as its `origin`. YouTube sends its messages only to pages of that origin, so a page elsewhere gets no answer.
- The setting changes nothing of what the player shows. Its controls are shown or hidden with **Hide player controls**.
- The script of the example loads the API from `youtube.com`, even when the player is embedded from `youtube-nocookie.com`.
