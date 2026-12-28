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
 * Example data of the documentation captures. It creates accounts, a role, a course and a Smart URL with invented names,
 * brings the settings of the extension back to their defaults, and it can run again.
 *
 * Options: --remove deletes the example data.
 *
 * @package    smarturlplayer_youtube
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$defaults = [
    'disabled' => 0,
    'domain' => 'private',
    'enablejsapi' => 0,
    'autoplay' => 0,
    'mute' => 0,
    'loop' => 0,
    'playsinline' => 1,
    'hidecontrols' => 0,
    'fullscreen' => 1,
    'disablekeyboard' => 0,
    'progresscolor' => 'red',
    'captions' => 0,
    'captionslanguage' => '',
    'interfacelanguage' => '',
    'annotations' => 0,
    'relatedanychannel' => 0,
];
foreach ($defaults as $name => $value) {
    set_config($name, $value, 'smarturlplayer_youtube');
}
\core_plugin_manager::reset_caches();

$people = [
    'ytadmin' => ['Teresa', 'Olmedo'],
    'ytteacher' => ['Bruno', 'Cardenal'],
    'ytstudent' => ['Alma', 'Requena'],
];
$system = context_system::instance();

if ($options['remove']) {
    if ($course = $DB->get_record('course', ['shortname' => 'YT-ANIM'])) {
        delete_course($course, false);
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'ytsiteadmin'])) {
        delete_role($roleid);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $ids[$username] = (int)$DB->get_field('user', 'id', ['username' => $username, 'deleted' => 0])
        ?: (int)$generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
            'lang' => 'en',
        ])->id;
}

$roleid = (int)$DB->get_field('role', 'id', ['shortname' => 'ytsiteadmin']);
if (!$roleid) {
    $roleid = create_role('Documentation video administrator', 'ytsiteadmin', '');
    set_role_contextlevels($roleid, [CONTEXT_SYSTEM]);
}
assign_capability('moodle/site:config', CAP_ALLOW, $roleid, $system->id, true);
role_assign($roleid, $ids['ytadmin'], $system->id);
role_assign((int)$DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST), $ids['ytadmin'], $system->id);

$courseid = (int)$DB->get_field('course', 'id', ['shortname' => 'YT-ANIM']);
if (!$courseid) {
    $course = $generator->create_course([
        'shortname' => 'YT-ANIM',
        'fullname' => 'Animation Workshop',
        'numsections' => 2,
        'startdate' => time() - WEEKSECS,
    ]);
    $courseid = (int)$course->id;
    $generator->enrol_user($ids['ytteacher'], $courseid, 'editingteacher');
    $generator->enrol_user($ids['ytstudent'], $courseid, 'student');
}

$presentation = json_encode(['course' => 'CARD', 'coverratio' => '16:9', 'cardwidth' => 50]);
$modules = get_coursemodules_in_course('smarturl', $courseid);
if ($modules) {
    $module = reset($modules);
    $cmid = (int)$module->id;
    $DB->set_field('smarturl', 'presentation_json', $presentation, ['id' => $module->instance]);
    rebuild_course_cache($courseid, true);
} else {
    $cmid = (int)$generator->create_module('smarturl', [
        'course' => $courseid,
        'section' => 1,
        'name' => 'Big Buck Bunny',
        'externalurl' => 'https://youtu.be/aqz-KE-bpKQ?t=30',
        'presentation_json' => $presentation,
    ])->cmid;
}

cli_writeln("Example data ready. Course {$courseid}, Smart URL {$cmid}.");
