# Enrol notify (local_enrolnotify)

Sends a confirmation to students when they are enrolled in a course, and a notice to the course staff and
site administrators, for the enrolment methods you choose (by default, only enrolments on payment).

## What it does

When a user is enrolled in a course with one of the chosen enrolment methods:

- **The student** gets *"Your enrolment in the course … is confirmed"*, with a link to the course.
- **Staff** chosen in the settings get *"A new student has been enrolled in the course …"*, with the
  student's name and email and a link to the course's participants: specific users, site administrators, managers, editing
  teachers and non-editing teachers of that course (each person at most once).

Messages go through Moodle's messaging system, so every user can choose how they receive them (email, web
notifications, mobile app) in their notification preferences. Suspended and deleted users are skipped.

## Requirements

- Moodle 4.5 to 5.3, PHP 8.1 or later.

## Installation

1. Copy the plugin to `local/enrolnotify` in your Moodle code (`public/local/enrolnotify` from Moodle 5.1),
   or install it from *Site administration › Plugins › Install plugins*.
2. Visit *Site administration › Notifications* to finish the installation.

## Configuration

*Site administration › Plugins › Local plugins › Enrol notify*:

| Setting | Default | Description |
| --- | --- | --- |
| Enrolment methods | Enrolment on payment | Only enrolments made with these methods are notified. |
| Enable student notification | Yes | Confirmation to the enrolled student. |
| Notify these users | Nobody | Notice to the users chosen, among those with the capability *Receive new enrolment notifications* (`local/enrolnotify:receivestaffnotification`: site administrators and, by default, managers). |
| Notify administrators | No | Notice to every site administrator. |
| Notify managers | No | Notice to users with the Manager role in the course (including category and site assignments). |
| Notify editing teachers | No | Notice to the course's editing teachers. |
| Notify non-editing teachers | No | Notice to the course's non-editing teachers. |

The texts are language strings: change them in *Site administration › Language › Language customisation*
(component `local_enrolnotify`).

## Privacy

The plugin stores no personal data. It declares that it sends notifications through Moodle's messaging
system (Privacy API).

## Development

Continuous integration with [moodle-plugin-ci](https://github.com/moodlehq/moodle-plugin-ci) on GitHub
Actions: code checks, PHPUnit and Grunt on Moodle 4.5, 5.1, 5.2 and 5.3, with PostgreSQL and MariaDB.

## License

2025 Studio LXD <hello@studiolxd.com>

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General
Public License as published by the Free Software Foundation, either version 3 of the License, or (at your
option) any later version. See [LICENSE](LICENSE).
