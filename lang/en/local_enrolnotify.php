<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English language pack for Enrol notify.
 *
 * @package    local_enrolnotify
 * @category   string
 * @copyright  2025 Studio LXD <hello@studiolxd.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['emailbody_student'] = 'Hi {$a->firstname},

Your enrolment in "{$a->coursename}" is confirmed: you can start the course now.

Go to the course:
{$a->courseurl}

You can come back to it whenever you like from My courses.';
$string['emailbody_student_html'] = '<h1>{$a->coursename}</h1>
<p>Hi, {$a->firstname}. Your enrolment is confirmed.</p>
<p><a href="{$a->courseurl}">Go to the course</a></p>
<p>You can come back to it whenever you like from My courses.</p>';
$string['emailbody_support'] = 'New enrolment in "{$a->coursename}": {$a->fullname} ({$a->email}).

See the participants:
{$a->participantsurl}';
$string['emailbody_support_html'] = '<h1>New enrolment</h1>
<p>{$a->fullname} ({$a->email}) has enrolled in <strong>{$a->coursename}</strong>.</p>
<p><a href="{$a->participantsurl}">See the participants</a></p>';
$string['emailsubject_student'] = 'Enrolment in the course {$a->coursename}';
$string['emailsubject_support'] = 'New enrolment in {$a->coursename}';
$string['enrolnotify:receivestaffnotification'] = 'Receive new enrolment notifications';
$string['messageprovider:enrolment_confirmation'] = 'Enrolment confirmation for students';
$string['messageprovider:enrolment_notification'] = 'New enrolment notification for staff';
$string['pluginname'] = 'Enrol notify';
$string['privacy:metadata'] = 'The Enrol notify plugin stores no personal data. It sends enrolment notifications through Moodle\'s messaging system.';
$string['settings_enrolmethods'] = 'Enrolment methods';
$string['settings_enrolmethods_desc'] = 'Only enrolments made with these methods are notified. By default, only enrolments on payment.';
$string['settings_notify_admins'] = 'Notify administrators';
$string['settings_notify_admins_desc'] = 'Send a notification to all site administrators when a student is enrolled in a course.';
$string['settings_notify_editingteachers'] = 'Notify editing teachers';
$string['settings_notify_editingteachers_desc'] = 'Send a notification to editing teachers enrolled in the course when a new student is enrolled.';
$string['settings_notify_managers'] = 'Notify managers';
$string['settings_notify_managers_desc'] = 'Send a notification to users with the Manager role in the course context when a student is enrolled.';
$string['settings_notify_student'] = 'Enable student notification';
$string['settings_notify_student_desc'] = 'Send an enrolment confirmation notification to the student when they are enrolled in a course.';
$string['settings_notify_teachers'] = 'Notify teachers';
$string['settings_notify_teachers_desc'] = 'Send a notification to non-editing teachers enrolled in the course when a new student is enrolled.';
$string['settings_notify_users'] = 'Notify these users';
$string['settings_notify_users_desc'] = 'Send a notification to the chosen users when a student is enrolled in a course. The list shows the users who may receive them (capability local/enrolnotify:receivestaffnotification: site administrators and, by default, managers).';
$string['settings_staffheading'] = 'Staff notifications';
$string['settings_studentheading'] = 'Student notifications';
