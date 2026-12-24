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
 * Plugin strings are defined here.
 *
 * @package     local_forum_ai
 * @category    string
 * @copyright   2025 Piero Llanos <piero@datacurso.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_failed'] = 'No se pudo procesar la acción.';
$string['actions'] = 'Acciones';
$string['ai_response'] = 'Respuesta IA';
$string['ai_response_approved'] = 'Respuesta IA Aprobada';
$string['ai_response_expired'] = 'Respuesta de la IA (vencida)';
$string['ai_response_proposed'] = 'Respuesta IA propuesta';
$string['ai_response_rejected'] = 'Respuesta IA Rechazada';
$string['ai_review_button'] = 'Revisar con IA';
$string['aiproposed'] = 'Respuesta AI propuesta';
$string['allowedroles'] = 'Roles permitidos para respuestas de IA';
$string['allowedroles_help'] = 'Selecciona qué roles de usuario pueden recibir respuestas de la IA. Si no se selecciona ninguno, la IA no responderá a ningún usuario.';
$string['alreadysubmitted'] = 'Esta solicitud ya fue aprobada, rechazada o no existe.';
$string['approve'] = 'Aprobar';
$string['autogradegrader'] = 'Usuario calificador para aprobaciones automáticas';
$string['autogradegrader_help'] = 'Selecciona al usuario en cuyo nombre se publica la respuesta de la IA, y que queda registrado como calificador, cuando se aprueba automáticamente. La lista muestra a los usuarios inscritos en este curso que pueden valorar mensajes o calificar este foro, además del calificador ya guardado aquí si ya no está inscrito.';
$string['backtocourse'] = 'Regresar al curso';
$string['backtodiscussion'] = 'Volver al debate';
$string['backup:includeai'] = 'Incluir datos del foro de IA en las copias de seguridad';
$string['cancel'] = 'Cancelar';
$string['col_message'] = 'Mensaje';
$string['course'] = 'Curso';
$string['coursename'] = 'Curso';
$string['created'] = 'Creado';
$string['datacurso_custom'] = 'Datacurso Foro IA';
$string['default_reply_message'] = 'Responde con tono empático y motivador';
$string['default_replyinlocked'] = 'Responder en debates cerrados';
$string['default_replyinlocked_desc'] = 'Si se activa, la IA podrá responder aunque el debate esté cerrado. Cada foro puede cambiar este valor en su propia configuración.';
$string['defaultenableai'] = 'Habilitar IA';
$string['defaultenableai_desc'] = 'Controla la disponibilidad global de IA en los foros. Si se deshabilita, la IA se desactiva en todos los foros existentes y no se puede activar individualmente hasta que se vuelva a habilitar.';
$string['delayminutes'] = 'Tiempo de espera (minutos)';
$string['delayminutes_help'] = 'Cantidad de minutos que se debe esperar después de que el estudiante publique antes de ejecutar la revisión con IA.';
$string['discussion'] = 'Debate';
$string['discussion_label'] = 'Debate: {$a}';
$string['discussioninfo'] = 'Información del debate';
$string['discussionmsg'] = 'Mensaje hecho por IA';
$string['discussionname'] = 'Asunto';
$string['editingtenant'] = 'Estás editando la configuración global del tenant: {$a}';
$string['enabled'] = 'Habilitar IA';
$string['enablediainitconversation'] = 'Habilitar respuesta IA al tema de discusión';
$string['enablediainitconversation_help'] = 'Al habilitar esta opción, la IA podrá responder al mensaje inicial que inicia la discusión. También se recomienda seleccionar el rol de Profesor en el campo siguiente. Si el foro es calificable y esta opción está desactivada, la IA no calificará el mensaje inicial de cada discusión.';
$string['enablediainitconversation_warning'] = 'Este foro es calificable pero la respuesta de la IA al tema de la discusión está desactivada: la IA no calificará el mensaje inicial de cada discusión.';
$string['error_ai_request_limit'] = 'Alcanzó el límite de solicitudes de IA o tiene otra solicitud en curso. Inténtelo de nuevo más tarde.';
$string['error_aidisabled'] = 'Las funciones de IA están apagadas por ahora porque así lo decidió quien administra el sitio.';
$string['error_airequest'] = 'No pudimos cargar la respuesta de IA. Intenta otra vez más tarde o pide ayuda a tu maestro o maestra.';
$string['error_allowedrolesrequired'] = 'Elige al menos un rol al que la IA pueda responder.';
$string['error_cannotpublishingroup'] = 'No puedes publicar esta respuesta de la IA porque no puedes responder en el grupo de este debate.';
$string['error_discussionlocked'] = 'Este debate está cerrado, así que la respuesta de la IA no se puede publicar todavía. Abre el debate de nuevo e inténtalo otra vez.';
$string['error_discussionnotingroup'] = 'Esta respuesta de la IA es de un debate de un grupo en el que no estás.';
$string['error_forumclosed'] = 'Este foro ya cerró porque pasó su fecha de entrega o su fecha límite, así que la respuesta de la IA no se puede publicar.';
$string['error_graderrequired'] = 'Elige un calificador: la aprobación automática publica la respuesta de la IA a nombre de esta persona.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'Ese mensaje es una respuesta privada, así que la IA no puede publicar una respuesta ahí.';
$string['error_providerupgraderequired'] = 'Foro IA necesita que el sitio actualice el proveedor de IA de Datacurso (aiprovider_datacurso 1.7.0 o posterior). Avísale a quien administra el sitio.';
$string['error_pseudonymisation_failed'] = 'No pudimos ocultar los nombres antes de enviar los datos a la IA, así que no se envió nada.';
$string['error_responsebusy'] = 'Alguien más está revisando esta respuesta de la IA ahora mismo. Espera un momento e inténtalo otra vez.';
$string['error_responseexpired'] = 'Esta respuesta de la IA ya venció porque pasó la fecha de entrega o la fecha límite del foro.';
$string['error_responsenotpending'] = 'Esta respuesta ya se aprobó o se rechazó, así que ya no se puede cambiar.';
$string['error_usernotincourse'] = 'La persona que elegiste no está en este curso.';
$string['error_usernotingroup'] = 'No puedes pedir una revisión con IA para alguien que no está en tus grupos.';
$string['evaluatingwithai'] = 'Evaluando con IA...';
$string['eventaireviewrequested'] = 'Revisión con IA solicitada';
$string['eventresponseapproved'] = 'Respuesta de IA aprobada';
$string['eventresponserejected'] = 'Respuesta de IA rechazada';
$string['eventresponseupdated'] = 'Respuesta de IA editada';
$string['failure_licence_record'] = 'No se pudo generar la respuesta de IA porque la licencia del servicio de IA falta o no es válida.';
$string['failure_notification_fullmessage'] = 'Hola {$a->firstname},

Foro IA no pudo generar una respuesta en el debate "{$a->discussion}" del foro "{$a->forum}" (curso "{$a->course}") porque la licencia del servicio de IA falta o no es válida. La IA no respondió a la publicación. Pide a tu administrador que revise la licencia.

Historial: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'Respuesta de IA no generada en "{$a}"';
$string['failure_notification_subject'] = 'Foro IA no pudo generar una respuesta';
$string['forum'] = 'Foro';
$string['forum_ai:approveresponses'] = 'Aprobar o rechazar respuestas generadas por IA en los foros';
$string['forum_ai:managetenantsettings'] = 'Gestionar la configuración de Forum AI del tenant';
$string['forum_ai:useaireview'] = 'Utilice la función de revisión de IA para calificar el foro';
$string['forumname'] = 'Foro';
$string['grade'] = 'Calificación';
$string['gradesappliedsuccessfully'] = 'Calificaciones aplicadas exitosamente por IA';
$string['historyresponses'] = 'Historial de respuestas Foro IA';
$string['invalidaction'] = 'La acción indicada no es válida.';
$string['level'] = 'Nivel: {$a}';
$string['managedby'] = 'Gestionado por';
$string['messageprovider:ai_approval_request'] = 'Solicitud de aprobación de IA';
$string['messageprovider:ai_failure'] = 'No se pudo generar la respuesta de IA';
$string['modal_title'] = 'Detalles del historial de debate';
$string['modal_title_pending'] = 'Detalles del debate';
$string['no'] = 'No';
$string['no_posts'] = 'No se encontraron posts en este debate.';
$string['nohistory'] = 'Aquí no hay respuestas de la IA aprobadas, rechazadas o vencidas todavía.';
$string['noresponses'] = 'No hay respuestas pendientes de aprobación.';
$string['notenantselected'] = 'No hay ningún tenant seleccionado. Usa el selector de tenant para elegir el tenant que quieres configurar. Mientras tanto, los valores mostrados son los predeterminados del plugin y no se pueden guardar.';
$string['notification_course_label'] = 'Curso';
$string['notification_delayed_fullmessage'] = 'Hola {$a->firstname},

La respuesta de IA para la discusión "{$a->discussion}" del foro "{$a->forum}" del curso "{$a->course}" no se pudo generar ahora porque se alcanzó el límite de solicitudes de IA. No se perdió: se generará automáticamente después del {$a->when}. Otras respuestas también pueden retrasarse hasta entonces.';
$string['notification_delayed_smallmessage'] = 'Respuesta de IA retrasada hasta el {$a->when} en "{$a->discussion}"';
$string['notification_delayed_subject'] = 'Respuesta de IA retrasada por el límite de solicitudes';
$string['notification_fullmessage'] = 'Hola {$a->firstname},

Se ha generado una respuesta con IA para la discusión "{$a->discussion}" en el foro "{$a->forum}" (Curso: {$a->course}).

Vista previa: {$a->preview}...

Para revisar el mensaje completo y decidir si aprobarlo o rechazarlo, por favor visita:
{$a->reviewurl}';
$string['notification_greeting'] = 'Hola {$a->firstname},';
$string['notification_intro'] = 'Se ha generado una respuesta automática para el debate "{$a->discussion}" en el foro "{$a->forum}" del curso "{$a->course}".';
$string['notification_preview'] = 'Vista previa:';
$string['notification_reminder_fullmessage'] = 'Hola {$a->firstname},

Recordatorio: aún hay una respuesta generada con IA pendiente de revisión para la discusión "{$a->discussion}" en el foro "{$a->forum}" (Curso: {$a->course}).

Vista previa: {$a->preview}...

Para revisar el mensaje completo y decidir si aprobarlo o rechazarlo, por favor visita:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Recordatorio: respuesta AI pendiente en "{$a->discussion}"';
$string['notification_reminder_subject'] = 'Recordatorio: respuesta AI pendiente de aprobación';
$string['notification_review_button'] = 'Revisar respuesta';
$string['notification_smallmessage'] = 'Nueva respuesta AI pendiente en "{$a->discussion}"';
$string['notification_subject'] = 'Aprobación requerida: Respuesta AI';
$string['originalmessage'] = 'Mensaje original';
$string['pendingresponses'] = 'Respuestas Foro IA Pendientes';
$string['pluginname'] = 'Foro IA';
$string['preview'] = 'Mensaje IA';
$string['privacy:metadata:datacurso_ai'] = 'Lo que escribes en el foro se envía al servicio de IA de Datacurso para que pueda responderte y revisar tu trabajo.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Tu nombre no se envía: la IA solo ve la etiqueta [STUDENT_NAME], y tu nombre se vuelve a poner en la respuesta antes de guardarla.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Los nombres del curso, del foro y del debate, para que la IA sepa de qué se está hablando.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'Cuando tu profe pide a la IA que revise tu participación, se envían el texto de tus publicaciones y los títulos de tus debates (tu nombre se cambia por [STUDENT_NAME] y los correos por [EMAIL]). No se envía tu número de usuario ni ningún código que te identifique, ni el número del foro, de los debates o de las publicaciones.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'Cuando tu profe pide a la IA que revise tu participación, también se envía cómo se califica el foro: la nota máxima o la escala y la rúbrica o guía de evaluación.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'El texto de tu publicación y el título del debate que se envían a la IA. Los nombres tuyos y de tus compañeros se cambian por etiquetas y los correos por [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'El plugin del proveedor de IA (aiprovider_datacurso) agrega a cada solicitud el identificador y la dirección del sitio, y el código secreto y el idioma de quien hace la solicitud; en estas solicitudes del foro no envía la zona horaria; puedes ver la declaración de privacidad de ese plugin.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Cuando un profe pide a la IA que revise una participación, la solicitud se hace a nombre de ese profe.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'El servicio de IA de Datacurso procesa cada solicitud en memoria y no guarda las publicaciones del foro, así que no hay nada de ellos que borrar allí. Los servicios guardan los contadores del límite de uso y los registros técnicos de cada solicitud con el seudónimo del usuario que la hace. Su borrado y su exportación se solicitan al soporte de Datacurso, indicando el seudónimo. El consumo de cada solicitud se registra, con el mismo seudónimo, en el libro de créditos de la tienda de Datacurso para la facturación, y se conserva mientras exista la licencia. El borrado y la exportación de ese libro no son automáticos por defecto: se solicitan al soporte de Datacurso, indicando el seudónimo. El seudónimo es el mismo en todas las solicitudes de un usuario de este sitio a propósito, porque el límite de uso se cuenta por persona.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Las personas que escribieron antes en el debate (tus compañeros y profes) no se envían con su nombre: la IA solo ve etiquetas como [PARTICIPANT_1], que no cambian dentro de una misma solicitud.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Los mensajes anteriores del debate, escritos por otras personas, para que la IA entienda la conversación; sus nombres se cambian por etiquetas y los correos por [EMAIL].';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un código secreto que te representa cuando se envía la solicitud a la IA; no es tu número de usuario y no se puede usar para saber quién eres.';
$string['privacy:metadata:local_forum_ai_config'] = 'Almacena las configuraciones de IA por foro.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'La lista de roles a los que la IA puede responder.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Cuántos minutos espera la IA antes de revisar tu publicación.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Indica si la IA está habilitada para este foro.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Indica si la IA responde al primer mensaje del debate.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'El ID del foro al que pertenece esta configuración.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'El número de la persona que aparece como calificadora cuando la IA aprueba sola.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Cuántas respuestas de la IA con pregunta guía puede haber en cada hilo.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Plantilla de respuesta generada por la IA.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Indica si la IA puede responder en debates cerrados en este foro.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Indica si las respuestas de IA requieren aprobación antes de publicarse.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Fecha de creación de la configuración.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Fecha de última modificación de la configuración.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Indica si la IA espera un tiempo antes de hacer su revisión.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Datos almacenados por el plugin Foro IA.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID del usuario que aprobó o rechazó la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Token de aprobación vinculado a la publicación.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Fecha en la que fue aprobada la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID del usuario que creó la publicación.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID de la discusión relacionada.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID del foro en el que se generó la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'La calificación que la IA propone para la publicación.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Mensaje generado por la inteligencia artificial.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'El número de la publicación a la que responde la IA.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'El número del mensaje del foro que se creó con esta respuesta de la IA.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Estado de la publicación (aprobada, pendiente o rechazada).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Asunto o tema del mensaje.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Fecha en que se creó el registro.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Fecha en que se actualizó el registro.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Fecha del último recordatorio enviado a los aprobadores sobre esta respuesta (0 si nunca).';
$string['privacy:metadata:local_forum_ai_queue'] = 'La lista de espera de las revisiones de la IA.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'Los datos que dicen qué publicación o debate debe revisar la IA.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Indica si la IA ya hizo esta revisión.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'La fecha en que se apuntó la revisión en la lista de espera.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'La fecha en que la IA debe hacer la revisión.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'El tipo de revisión en la lista de espera (publicación o debate).';
$string['questionturns'] = 'Respuestas de IA con pregunta guía (por hilo)';
$string['questionturns_help'] = 'Elige cuántas respuestas de la IA en el mismo hilo deben incluir comentarios y una pregunta guía. Cuando se llegue a este límite, la IA seguirá respondiendo solo con comentarios. Usa 0 si no quieres preguntas guía.';
$string['reject'] = 'Rechazar';
$string['reply_message'] = 'Dale indicaciones a la IA';
$string['replyinlocked'] = 'Responder en debates cerrados';
$string['replyinlocked_help'] = 'Elige si la IA puede responder cuando el debate está cerrado. Si eliges No, la IA no responderá en debates cerrados y las respuestas pendientes no se podrán aprobar hasta que el debate se abra de nuevo.';
$string['replylevel'] = 'Respuesta nivel {$a}';
$string['require_approval'] = 'Revisar respuesta IA';
$string['response_approved'] = 'Respuesta de la IA aprobada y publicada correctamente.';
$string['response_rejected'] = 'Respuesta de la IA rechazada.';
$string['response_update_failed'] = 'No se pudo actualizar la respuesta.';
$string['response_updated'] = 'Respuesta actualizada correctamente.';
$string['reviewtitle'] = 'Revisar respuesta IA';
$string['save'] = 'Guardar';
$string['saveapprove'] = 'Guardar y aprobar';
$string['settings'] = 'Configuración para: ';
$string['status'] = 'Estado';
$string['statusapproved'] = 'Aprobado';
$string['statusexpired'] = 'Vencido';
$string['statusfailed'] = 'Fallido';
$string['statuspending'] = 'Pendiente';
$string['statusrejected'] = 'Rechazado';
$string['task_process_ai_queue'] = 'Procesar cola diferida de Foro IA';
$string['task_process_single_forum_discussion'] = 'Procesar un único foro de discusión para IA';
$string['task_remind_pending_approvals'] = 'Recordar respuestas de Foro IA pendientes de aprobación';
$string['task_skipped_plugindisabled'] = 'Foro IA está deshabilitado en el proveedor de IA Datacurso; se omite la tarea.';
$string['unknownparticipant'] = 'Participante';
$string['usedelay'] = 'Usar revisión diferida';
$string['usedelay_help'] = 'Si está activado, la revisión con IA se ejecutará después de un tiempo de espera configurable en lugar de ejecutarse inmediatamente.';
$string['username'] = 'Creador';
$string['viewdetails'] = 'Detalles';
$string['yes'] = 'Si';
