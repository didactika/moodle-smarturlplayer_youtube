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

/**
 * YouTube player settings, in sections: the player, playback, controls, captions and language, and what is shown
 * around the video.
 *
 * @package    smarturlplayer_youtube
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $component = 'smarturlplayer_youtube';
    // The first heading lays out the page with the design system of Smart URL, when the installed version has it.
    $heading = class_exists(\mod_smarturl\local\settings_heading::class)
        ? \mod_smarturl\local\settings_heading::class : admin_setting_heading::class;
    $languages = [
        '' => get_string('languageyoutube', $component),
        \smarturlplayer_youtube\player::LANGUAGE_OF_VIEWER => get_string('languageviewer', $component),
    ] + get_string_manager()->get_list_of_languages();
    $checkbox = static function (string $name, int $default) use ($settings, $component): void {
        $settings->add(new admin_setting_configcheckbox(
            $component . '/' . $name,
            get_string($name, $component),
            get_string($name . '_desc', $component),
            $default,
        ));
    };
    $select = static function (string $name, string $default, array $choices) use ($settings, $component): void {
        $settings->add(new admin_setting_configselect(
            $component . '/' . $name,
            get_string($name, $component),
            get_string($name . '_desc', $component),
            $default,
            $choices,
        ));
    };

    $settings->add(new $heading($component . '/player', get_string('player', $component), get_string('player_desc', $component)));
    $select('domain', 'private', [
        'private' => get_string('domainprivate', $component),
        'standard' => get_string('domainstandard', $component),
    ]);
    $checkbox('enablejsapi', 0);

    $settings->add(new admin_setting_heading(
        $component . '/playback',
        get_string('playback', $component),
        get_string('playback_desc', $component),
    ));
    foreach (['autoplay' => 0, 'mute' => 0, 'loop' => 0, 'playsinline' => 1] as $name => $default) {
        $checkbox($name, $default);
    }

    $settings->add(new admin_setting_heading(
        $component . '/controls',
        get_string('controls', $component),
        get_string('controls_desc', $component),
    ));
    foreach (['hidecontrols' => 0, 'fullscreen' => 1, 'disablekeyboard' => 0] as $name => $default) {
        $checkbox($name, $default);
    }
    $select('progresscolor', 'red', [
        'red' => get_string('progresscolorred', $component),
        'white' => get_string('progresscolorwhite', $component),
    ]);

    $settings->add(new admin_setting_heading(
        $component . '/language',
        get_string('language', $component),
        get_string('language_desc', $component),
    ));
    $checkbox('captions', 0);
    $select('captionslanguage', '', $languages);
    $select('interfacelanguage', '', $languages);

    $settings->add(new admin_setting_heading(
        $component . '/around',
        get_string('around', $component),
        get_string('around_desc', $component),
    ));
    $checkbox('annotations', 0);
    $checkbox('relatedanychannel', 0);
}
