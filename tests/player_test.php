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

use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(player::class)]
/**
 * Tests the embed URL the YouTube player builds from the site settings.
 *
 * @package    smarturlplayer_youtube
 * @category   test
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \smarturlplayer_youtube\player
 */
final class player_test extends \advanced_testcase {
    /**
     * The query of the embed URL of a link.
     *
     * @param string $url The link.
     * @return array The embed URL and its parameters.
     */
    private function embed(string $url): array {
        $target = (new player())->describe($url);
        $this->assertNotNull($target);
        parse_str((string)parse_url($target['embedurl'], PHP_URL_QUERY), $query);
        return [$target['embedurl'], $query];
    }

    /**
     * Without settings the video embeds privately, with controls, inline and only related videos of its channel.
     */
    public function test_defaults(): void {
        $this->resetAfterTest();

        [$url, $query] = $this->embed('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=1m30s');

        $this->assertStringStartsWith('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?', $url);
        $this->assertSame('90', $query['start']);
        $this->assertSame('0', $query['autoplay']);
        $this->assertSame('1', $query['controls']);
        $this->assertSame('1', $query['playsinline']);
        $this->assertSame('1', $query['fs']);
        $this->assertSame('0', $query['rel']);
        $this->assertSame('3', $query['iv_load_policy']);
        $this->assertArrayNotHasKey('loop', $query);
        $this->assertArrayNotHasKey('hl', $query);
        $this->assertArrayHasKey('origin', $query);
    }

    /**
     * Every setting reaches the embed URL.
     */
    public function test_every_setting_reaches_the_embed(): void {
        $this->resetAfterTest();
        $switches = ['autoplay', 'mute', 'loop', 'hidecontrols', 'disablekeyboard', 'captions', 'annotations',
            'relatedanychannel', 'enablejsapi'];
        foreach ($switches as $name) {
            set_config($name, 1, 'smarturlplayer_youtube');
        }
        set_config('fullscreen', 0, 'smarturlplayer_youtube');
        set_config('playsinline', 0, 'smarturlplayer_youtube');
        set_config('domain', 'standard', 'smarturlplayer_youtube');
        set_config('progresscolor', 'white', 'smarturlplayer_youtube');
        set_config('captionslanguage', 'es', 'smarturlplayer_youtube');
        set_config('interfacelanguage', player::LANGUAGE_OF_VIEWER, 'smarturlplayer_youtube');

        [$url, $query] = $this->embed('https://youtu.be/dQw4w9WgXcQ');

        $this->assertStringStartsWith('https://www.youtube.com/embed/dQw4w9WgXcQ?', $url);
        $expected = [
            'autoplay' => '1', 'mute' => '1', 'controls' => '0', 'cc_load_policy' => '1', 'iv_load_policy' => '1',
            'rel' => '1', 'fs' => '0', 'disablekb' => '1', 'playsinline' => '0', 'loop' => '1', 'playlist' => 'dQw4w9WgXcQ',
            'color' => 'white', 'cc_lang_pref' => 'es', 'hl' => 'en', 'enablejsapi' => '1',
        ];
        foreach ($expected as $name => $value) {
            $this->assertSame($value, $query[$name], $name);
        }
    }

    /**
     * The origin names the site with its port, or the player of YouTube would not answer the scripts of the page.
     */
    public function test_origin_keeps_the_port(): void {
        global $CFG;
        $this->assertSame('http://localhost:8005', player::origin('http://localhost:8005'));
        $this->assertSame('https://moodle.example.org', player::origin('https://moodle.example.org/lms'));
        $this->assertSame('https://moodle.example.org:8443', player::origin('https://moodle.example.org:8443/lms/'));

        [, $query] = $this->embed('https://youtu.be/dQw4w9WgXcQ');
        $this->assertSame(player::origin($CFG->wwwroot), $query['origin']);
    }

    /**
     * The frame lends the player the features YouTube embeds it with, so 360° videos and protected videos play.
     */
    public function test_asks_for_the_features_of_the_player(): void {
        $target = (new player())->describe('https://youtu.be/dQw4w9WgXcQ');
        $this->assertSame(player::FRAME_FEATURES, $target['allow']);
        $this->assertContains('encrypted-media', $target['allow']);
        $this->assertContains('gyroscope', $target['allow']);
    }

    /**
     * A link that is not a YouTube video is left to the other players.
     */
    public function test_ignores_other_links(): void {
        $this->assertNull((new player())->describe('https://example.org/video.mp4'));
    }
}
