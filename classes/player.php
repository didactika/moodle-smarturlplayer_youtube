<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace smarturlplayer_youtube;

use mod_smarturl\local\url\player as player_contract;
use mod_smarturl\local\url\resource_target;

/**
 * YouTube player for Smart URL, configured site-wide with the parameters of the YouTube IFrame player.
 *
 * @package    smarturlplayer_youtube
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class player implements player_contract {
    /** @var string The privacy-enhanced embed host, which sets no cookies until the video plays. */
    public const HOST_PRIVATE = 'https://www.youtube-nocookie.com';

    /** @var string The standard embed host. */
    public const HOST_STANDARD = 'https://www.youtube.com';

    /** @var string[] The browser features the player needs from the frame that holds it, as YouTube embeds it. */
    public const FRAME_FEATURES = [
        'autoplay', 'fullscreen', 'accelerometer', 'clipboard-write', 'encrypted-media', 'gyroscope', 'picture-in-picture',
        'web-share',
    ];

    /** @var string The value of a language setting that takes the language of the person viewing. */
    public const LANGUAGE_OF_VIEWER = 'viewer';

    /**
     * Describes a YouTube link as an embedded player with the site settings.
     *
     * @param string $url Resource URL.
     * @return array|null
     */
    public function describe(string $url): ?array {
        $target = resource_target::youtube($url);
        if (!$target) {
            return null;
        }
        $target['embedurl'] = self::embed_url($target['embedurl']);
        $target['allow'] = self::FRAME_FEATURES;
        return $target;
    }

    /**
     * Builds the embed URL of a video with the site settings, keeping the start time of the link.
     *
     * @param string $embedurl Embed URL of the video, as Smart URL recognises it.
     * @return string
     */
    public static function embed_url(string $embedurl): string {
        global $CFG;

        $config = get_config('smarturlplayer_youtube');
        $path = (string)parse_url($embedurl, PHP_URL_PATH);
        parse_str((string)parse_url($embedurl, PHP_URL_QUERY), $query);
        $videoid = basename($path);
        $host = ($config->domain ?? 'private') === 'standard' ? self::HOST_STANDARD : self::HOST_PRIVATE;

        $params = array_intersect_key($query, ['start' => true]);
        $params['autoplay'] = empty($config->autoplay) ? 0 : 1;
        $params['mute'] = empty($config->mute) ? 0 : 1;
        $params['controls'] = empty($config->hidecontrols) ? 1 : 0;
        if (!empty($config->captions)) {
            $params['cc_load_policy'] = 1;
        }
        $params['iv_load_policy'] = empty($config->annotations) ? 3 : 1;
        $params['rel'] = empty($config->relatedanychannel) ? 0 : 1;
        $params['fs'] = ($config->fullscreen ?? 1) ? 1 : 0;
        $params['disablekb'] = empty($config->disablekeyboard) ? 0 : 1;
        $params['playsinline'] = ($config->playsinline ?? 1) ? 1 : 0;
        if (!empty($config->loop)) {
            $params['loop'] = 1;
            $params['playlist'] = $videoid;
        }
        if (($config->progresscolor ?? 'red') === 'white') {
            $params['color'] = 'white';
        }
        if ($captionslanguage = self::language($config->captionslanguage ?? '')) {
            $params['cc_lang_pref'] = $captionslanguage;
        }
        if ($interfacelanguage = self::language($config->interfacelanguage ?? '')) {
            $params['hl'] = $interfacelanguage;
        }
        if (!empty($config->enablejsapi)) {
            $params['enablejsapi'] = 1;
        }
        $params['origin'] = self::origin($CFG->wwwroot);

        return (new \moodle_url($host . $path, $params))->out(false);
    }

    /**
     * The origin of the site, which the player names as the page allowed to talk to it: scheme, host and, when the site
     * has one, port.
     *
     * @param string $wwwroot The address of the site.
     * @return string
     */
    public static function origin(string $wwwroot): string {
        $parts = parse_url($wwwroot);
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        return ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '') . $port;
    }

    /**
     * The language code a language setting stands for.
     *
     * @param string $setting The setting: empty, the language of the viewer, or a language code.
     * @return string The ISO 639-1 code, or empty when YouTube decides.
     */
    private static function language(string $setting): string {
        $code = $setting === self::LANGUAGE_OF_VIEWER ? current_language() : $setting;
        return (string)preg_replace('/[^a-z].*$/', '', strtolower($code));
    }
}
