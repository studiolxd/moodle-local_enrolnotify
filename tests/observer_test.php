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

namespace local_enrolnotify;

#[\PHPUnit\Framework\Attributes\CoversClass(observer::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(notification_helper::class)]
/**
 * Tests for the enrolment observer.
 *
 * @package    local_enrolnotify
 * @copyright  2026 Studio LXD <hello@studiolxd.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_enrolnotify\observer
 * @covers     \local_enrolnotify\notification_helper
 */
final class observer_test extends \advanced_testcase {
    /**
     * Enrols a new user in a new course with the given enrolment method.
     *
     * @param string $method Enrolment plugin name.
     * @param array $userfields Fields of the user to create.
     * @return \stdClass The enrolled user.
     */
    private function enrol_with(string $method, array $userfields = []): \stdClass {
        global $DB;
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Course A']);
        $user = $this->getDataGenerator()->create_user($userfields);
        $plugin = enrol_get_plugin($method);
        $instance = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => $method]);
        if (!$instance) {
            $fields = $method === 'fee' ? ['cost' => 10, 'currency' => 'EUR', 'customint1' => 0] : [];
            $instance = $DB->get_record('enrol', ['id' => $plugin->add_instance($course, $fields)], '*', MUST_EXIST);
        }
        $studentroleid = $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
        $plugin->enrol_user($instance, $user->id, $studentroleid);
        return $user;
    }

    /**
     * Messages of this plugin sent while enrolling.
     *
     * @param string $method Enrolment plugin name.
     * @param array $userfields Fields of the user to create.
     * @return array
     */
    private function messages_when_enrolling_with(string $method, array $userfields = []): array {
        $sink = $this->redirectMessages();
        $this->enrol_with($method, $userfields);
        $messages = array_values(array_filter(
            $sink->get_messages(),
            fn($message) => $message->component === 'local_enrolnotify'
        ));
        $sink->close();
        return $messages;
    }

    public function test_payment_enrolments_are_notified_by_default(): void {
        $this->resetAfterTest();
        // The observer is external: it runs after the transaction is committed, and on PostgreSQL
        // each test runs inside one that is never committed.
        $this->preventResetByRollback();
        unset_config('enrolmethods', 'local_enrolnotify');
        set_config('notify_student', 1, 'local_enrolnotify');
        set_config('notify_admins', 1, 'local_enrolnotify');

        $messages = $this->messages_when_enrolling_with('fee');

        $this->assertSame(['enrolment_confirmation', 'enrolment_notification'], array_column($messages, 'eventtype'));
        $this->assertMatchesRegularExpression(
            '/Your enrolment in (the course )?"Course A" is confirmed/',
            $messages[0]->fullmessage
        );
        $this->assertStringNotContainsString('payment', $messages[0]->fullmessage . $messages[1]->fullmessage);
    }

    public function test_other_enrolments_are_not_notified_by_default(): void {
        $this->resetAfterTest();
        // The observer is external: it runs after the transaction is committed, and on PostgreSQL
        // each test runs inside one that is never committed.
        $this->preventResetByRollback();
        unset_config('enrolmethods', 'local_enrolnotify');
        set_config('notify_student', 1, 'local_enrolnotify');
        set_config('notify_admins', 1, 'local_enrolnotify');

        $this->assertSame([], $this->messages_when_enrolling_with('manual'));
    }

    public function test_the_notified_methods_follow_the_setting(): void {
        $this->resetAfterTest();
        // The observer is external: it runs after the transaction is committed, and on PostgreSQL
        // each test runs inside one that is never committed.
        $this->preventResetByRollback();
        set_config('enrolmethods', 'manual', 'local_enrolnotify');
        set_config('notify_student', 1, 'local_enrolnotify');
        set_config('notify_admins', 0, 'local_enrolnotify');

        $this->assertCount(1, $this->messages_when_enrolling_with('manual'));
        $this->assertSame([], $this->messages_when_enrolling_with('fee'));

        set_config('enrolmethods', '', 'local_enrolnotify');
        $this->assertSame([], $this->messages_when_enrolling_with('manual'));
    }

    public function test_staff_notifications_go_to_the_chosen_users(): void {
        global $DB;
        $this->resetAfterTest();
        $this->preventResetByRollback();
        // A manager holds the capability by default; a second one is not chosen.
        $managerroleid = $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
        $chosen = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        role_assign($managerroleid, $chosen->id, \core\context\system::instance());
        role_assign($managerroleid, $other->id, \core\context\system::instance());
        set_config('enrolmethods', 'manual', 'local_enrolnotify');
        set_config('notify_student', 0, 'local_enrolnotify');
        set_config('notify_admins', 0, 'local_enrolnotify');
        set_config('notify_users', (string) $chosen->id, 'local_enrolnotify');

        $messages = $this->messages_when_enrolling_with('manual');
        $this->assertCount(1, $messages);
        $this->assertEquals($chosen->id, $messages[0]->useridto);
        // Staff are sent to the course's participants.
        $this->assertStringContainsString('/user/index.php?id=', $messages[0]->fullmessagehtml);
        $this->assertStringContainsString('/user/index.php?id=', $messages[0]->contexturl);
    }

    public function test_names_are_escaped_in_the_html_body(): void {
        $this->resetAfterTest();
        // The observer is external: it runs after the transaction is committed, and on PostgreSQL
        // each test runs inside one that is never committed.
        $this->preventResetByRollback();
        unset_config('enrolmethods', 'local_enrolnotify');
        set_config('notify_student', 1, 'local_enrolnotify');
        set_config('notify_admins', 1, 'local_enrolnotify');

        $messages = $this->messages_when_enrolling_with('fee', [
            'firstname' => 'Ana & "Bea"',
            'lastname' => "O'Neil",
        ]);

        $this->assertStringContainsString('Ana &amp; &quot;Bea&quot;', $messages[0]->fullmessagehtml);
        $this->assertStringContainsString('Ana &amp; &quot;Bea&quot; O&#039;Neil', $messages[1]->fullmessagehtml);
        $this->assertStringNotContainsString('Ana & "Bea"', $messages[0]->fullmessagehtml . $messages[1]->fullmessagehtml);
        // The plain text body keeps the name as typed.
        $this->assertStringContainsString('Ana & "Bea" O\'Neil', $messages[1]->fullmessage);
    }
}
