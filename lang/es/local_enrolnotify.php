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
 * Spanish language pack for Enrol notify.
 *
 * @package    local_enrolnotify
 * @category   string
 * @copyright  2025 Studio LXD <hello@studiolxd.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['emailbody_student'] = 'Hola, {$a->firstname}:

Tu matrícula en «{$a->coursename}» está confirmada: ya puedes empezar el curso.

Ir al curso:
{$a->courseurl}

Puedes volver a él cuando quieras desde «Mis cursos».';
$string['emailbody_student_html'] = '<h1>{$a->coursename}</h1>
<p>Hola, {$a->firstname}. Tu matrícula está confirmada.</p>
<p><a href="{$a->courseurl}">Ir al curso</a></p>
<p>Puedes volver a él cuando quieras desde «Mis cursos».</p>';
$string['emailbody_support'] = 'Nueva matrícula en «{$a->coursename}»: {$a->fullname} ({$a->email}).

Ver los participantes:
{$a->participantsurl}';
$string['emailbody_support_html'] = '<h1>Nueva matrícula</h1>
<p>{$a->fullname} ({$a->email}) se ha matriculado en <strong>{$a->coursename}</strong>.</p>
<p><a href="{$a->participantsurl}">Ver los participantes</a></p>';
$string['emailsubject_student'] = 'Matrícula en el curso {$a->coursename}';
$string['emailsubject_support'] = 'Nueva matrícula en {$a->coursename}';
$string['enrolnotify:receivestaffnotification'] = 'Recibir avisos de nuevas matrículas';
$string['messageprovider:enrolment_confirmation'] = 'Confirmación de matrícula para estudiantes';
$string['messageprovider:enrolment_notification'] = 'Notificación de nueva matrícula para el personal';
$string['pluginname'] = 'Notificación de matrícula';
$string['privacy:metadata'] = 'El plugin Enrol notify no guarda datos personales. Envía los avisos de matrícula con el sistema de mensajería de Moodle.';
$string['settings_enrolmethods'] = 'Métodos de matriculación';
$string['settings_enrolmethods_desc'] = 'Solo se avisa de las matrículas hechas con estos métodos. Por defecto, solo las matrículas con pago.';
$string['settings_notify_admins'] = 'Notificar a los administradores';
$string['settings_notify_admins_desc'] = 'Enviar una notificación a todos los administradores del sitio cuando un estudiante se matricula en un curso.';
$string['settings_notify_editingteachers'] = 'Notificar a los profesores con edición';
$string['settings_notify_editingteachers_desc'] = 'Enviar una notificación a los profesores con permiso de edición del curso cuando se matricula un nuevo estudiante.';
$string['settings_notify_managers'] = 'Notificar a los gestores';
$string['settings_notify_managers_desc'] = 'Enviar una notificación a los usuarios con el rol de Gestor en el contexto del curso cuando se matricula un nuevo estudiante.';
$string['settings_notify_student'] = 'Habilitar notificación al estudiante';
$string['settings_notify_student_desc'] = 'Enviar una notificación de confirmación de matrícula al estudiante cuando se matricula en un curso.';
$string['settings_notify_teachers'] = 'Notificar a los profesores sin edición';
$string['settings_notify_teachers_desc'] = 'Enviar una notificación a los profesores sin edición del curso cuando se matricula un nuevo estudiante.';
$string['settings_notify_users'] = 'Avisar a estos usuarios';
$string['settings_notify_users_desc'] = 'Envía un aviso a los usuarios elegidos cuando se matricula un estudiante en un curso. La lista muestra quién puede recibirlos (permiso local/enrolnotify:receivestaffnotification: administradores del sitio y, por defecto, gestores).';
$string['settings_staffheading'] = 'Notificaciones al personal';
$string['settings_studentheading'] = 'Notificaciones al estudiante';
