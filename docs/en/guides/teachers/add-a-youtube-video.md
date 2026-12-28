---
title: "Add a YouTube video"
summary: "Paste the link of a video in a Smart URL so that it plays inside the course."
order: 10
---

**Who:** a teacher who can add a Smart URL to the course. **Before you start:** an administrator has installed the extension. Have the link of the video at hand.

## Add the video

1. Open the course, turn **Edit mode** on, select **Add content** in a section and then **Activity or resource**.
2. Choose **Smart URL** and select **Add**.
3. Enter the **Title** (1) of the activity.
4. Paste the address of the video in **Link** (2).

![The General section of a new Smart URL, with the Title (1) and the Link to a YouTube video (2)](asset:en/add-video.png)

5. Under **Appearance**, keep **Viewer layout** (1) on **Automatic** and **Cover source** (2) on **Automatic**. To show the cover of the video on the course page, set **Course layout** to **Card**.

![The Appearance section with the Viewer layout (1) and the Cover source (2) both set to Automatic](asset:en/appearance.png)

6. Select **Save and return to course**.

## Result

With the **Card** layout, the course page shows the thumbnail that YouTube publishes for the video. The play button and the other parts of the card are settings of Smart URL.

![A course section with a Smart URL shown as a card, with the thumbnail of the video as its cover](asset:en/course-card.png)

Selecting the activity opens its page, where the video plays with the options that the site has set.

![The activity page with the YouTube player embedded under the title Big Buck Bunny](asset:en/video-page.png)

## Links that play in the player

| Link | Example |
|---|---|
| Short link | `https://youtu.be/aqz-KE-bpKQ` |
| Watch page | `https://www.youtube.com/watch?v=aqz-KE-bpKQ` |
| Short, live or embed address | `https://www.youtube.com/shorts/<id>`, `.../live/<id>`, `.../embed/<id>` |
| Privacy-enhanced embed | `https://www.youtube-nocookie.com/embed/<id>` |

The only thing taken from the link besides the video is where to start: `t=90`, `t=1m30s` or `start=90`. Everything else in the address is dropped. The link of a channel or of a playlist without a video is not a video: Smart URL offers it as an ordinary link.

## Where the player shows

| Choice in the activity | What happens |
|---|---|
| **Viewer layout**: Automatic or Embedded | The video is on the activity page |
| **Viewer layout**: Cover with button | The cover is shown, and the player loads when it is selected |
| **Viewer layout**: Dialog | The player opens in a dialog |
| **Viewer layout**: External link | Only a button that opens the video on YouTube |
| **Open in**: In the course | The player is on the course page |
| **Open in**: External site, External tab or External window | The video opens on YouTube, without the settings of the site |

The rest of the form is described in [Add or change a Smart URL](https://docs.didactika.org/en/plugins/mod-smarturl/guides/add-a-smart-url/).
