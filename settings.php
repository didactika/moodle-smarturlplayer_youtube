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
 * YouTube playback settings.
 *
 * @package    smarturlplayer_youtube
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $component = 'smarturlplayer_youtube';
    $languages = [
        '' => get_string('languageyoutube', $component),
        \smarturlplayer_youtube\player::LANGUAGE_OF_VIEWER => get_string('languageviewer', $component),
    ] + get_string_manager()->get_list_of_languages();

    $settings->add(new admin_setting_configselect(
        $component . '/domain',
        get_string('domain', $component),
        get_string('domain_desc', $component),
        'private',
        ['private' => get_string('domainprivate', $component), 'standard' => get_string('domainstandard', $component)],
    ));

    $checkboxes = [
        'autoplay' => 0,
        'mute' => 0,
        'loop' => 0,
        'hidecontrols' => 0,
        'fullscreen' => 1,
        'disablekeyboard' => 0,
        'playsinline' => 1,
        'captions' => 0,
        'annotations' => 0,
        'relatedanychannel' => 0,
        'enablejsapi' => 0,
    ];
    foreach ($checkboxes as $name => $default) {
        $settings->add(new admin_setting_configcheckbox(
            $component . '/' . $name,
            get_string($name, $component),
            get_string($name . '_desc', $component),
            $default,
        ));
    }

    $settings->add(new admin_setting_configselect(
        $component . '/captionslanguage',
        get_string('captionslanguage', $component),
        get_string('captionslanguage_desc', $component),
        '',
        $languages,
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/interfacelanguage',
        get_string('interfacelanguage', $component),
        get_string('interfacelanguage_desc', $component),
        '',
        $languages,
    ));
    $settings->add(new admin_setting_configselect(
        $component . '/progresscolor',
        get_string('progresscolor', $component),
        get_string('progresscolor_desc', $component),
        'red',
        ['red' => get_string('progresscolorred', $component), 'white' => get_string('progresscolorwhite', $component)],
    ));
}
