# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site, account and `before` command) is in `_defaults.json`; `data/` holds the script the `before` command runs.

## Site

A local Moodle 4.5 to 5.2 with Smart URL and the extension installed from checkouts of their repositories (the release ZIP carries English only), the English and Spanish language packs and the theme Boost, with its user tours off. Recipes point at `http://localhost:8405`; another one can be given when they run. The player and the covers are loaded from YouTube, so the site and the capture browser need internet access.

## Environment

- `DOCS_PASSWORD`: password of the example accounts. `seed.php` sets it when it creates them.
- `DOCS_SEED`: the command that runs `seed.php` on the site, as the web server user and with `DOCS_PASSWORD`. The recipes run it before each capture. For a site in a container:

  ```bash
  export DOCS_SEED='docker exec -u <web user> -e DOCS_PASSWORD <container> php <Moodle root>/mod/smarturl/media/player/youtube/tests/docs/seed.php'
  ```

## Example data

All names are invented. Create the data, or bring it back to its initial state, from the Moodle root:

```bash
DOCS_PASSWORD='<password>' php mod/smarturl/media/player/youtube/tests/docs/seed.php
```

Run it as the web server user. From Moodle 5.1 the path starts with `public/`. `--remove` deletes the course, the accounts and the role.

| Account | Name | Roles |
| --- | --- | --- |
| `ytadmin` | Teresa Olmedo | Manager and `ytsiteadmin` (`moodle/site:config`) |
| `ytteacher` | Bruno Cardenal | Teacher in the course |
| `ytstudent` | Alma Requena | Student in the course |

The course `Animation Workshop` (`YT-ANIM`) has one Smart URL, `Big Buck Bunny`, a card with a link to the short film of the Blender Foundation on YouTube.

The script turns the extension on and writes the default value of every one of its settings.

## Capture

Run the recipes from the root of the repository, with both variables set, the `before` commands allowed and remote addresses allowed. The player is a frame of another address, which the capture tool blocks without `--allow-remote`: `video-page` would show an empty frame.
