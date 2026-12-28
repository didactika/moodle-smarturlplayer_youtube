---
title: "Troubleshooting"
summary: "The usual problems with the player, their causes and their solutions."
order: 90
---

| Symptom | Cause | Solution |
|---|---|---|
| The settings of the player have no effect | The extension is turned off, so Smart URL uses its own player | Turn its switch on in **Site administration > Plugins > Activity modules > Smart URL > Extensions** |
| The settings page is not in the menu of Site administration | It is reached from the list of extensions | Open **Extensions** and select the settings button of **Player for YouTube** |
| A YouTube link shows as a button or a link | The link is not of a video, such as a channel or a playlist, or **Viewer layout** is **External link** | Use a [link of a video](page:guides/teachers/add-a-youtube-video#links-that-play-in-the-player) and set **Viewer layout** to **Automatic** |
| The video opens on YouTube | **Open in** is **External site**, **External tab** or **External window** | Set **Open in** to **Automatic** in the activity |
| The video does not start on its own | The browser blocked autoplay with sound | Turn on **Start muted** together with **Start playing automatically** |
| With **Cover with button**, a second click is needed to play | Selecting the cover loads the player, which waits unless it starts on its own | Turn on **Start playing automatically**, or use **Viewer layout** **Automatic** |
| The captions do not show | The video has no captions in that language, or **Show captions by default** is off | Turn the setting on, and check on YouTube that the video has captions |
| A script gets no answer from the player | **Let the scripts of the site drive the player** is off or the page is not at the address in `$CFG->wwwroot` | See [Drive the player from a script](page:guides/developers/drive-the-player) |
| YouTube says the video cannot be played here | Its owner does not allow it to be embedded on other sites | Use another video, or set **Open in** to **External tab** |
| The extension comes back after uninstalling it | Its folder was not deleted | Delete the folder and uninstall it again |

To report a bug, open an [issue](https://github.com/didactika/moodle-smarturlplayer_youtube/issues) with your Moodle, PHP and Smart URL versions, the link of the video and what you expected to happen.
