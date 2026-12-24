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
$string['ai_response_expired'] = 'Respuesta IA (vencida)';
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
$string['default_replyinlocked'] = 'Responder en debates bloqueados';
$string['default_replyinlocked_desc'] = 'Si se habilita, la IA generará y publicará respuestas en debates bloqueados. Cada foro puede sobreescribir este valor en su propia configuración.';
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
$string['error_aidisabled'] = 'Las funciones de IA están desactivadas actualmente por el administrador del sitio.';
$string['error_airequest'] = 'No se pudo cargar la respuesta de IA. Inténtalo de nuevo más tarde o contacta a tu administrador.';
$string['error_allowedrolesrequired'] = 'Selecciona al menos un rol al que la IA pueda responder.';
$string['error_cannotpublishingroup'] = 'No puedes publicar esta respuesta de la IA porque no tienes permiso para responder en el grupo de este debate.';
$string['error_discussionlocked'] = 'Este debate está bloqueado, por lo que la respuesta de la IA no se puede publicar. Desbloquea el debate e inténtalo de nuevo.';
$string['error_discussionnotingroup'] = 'Esta respuesta de la IA pertenece a un debate de un grupo al que no tienes acceso.';
$string['error_forumclosed'] = 'La fecha de entrega o la fecha límite de este foro ya pasó, por lo que la respuesta de la IA no se puede publicar.';
$string['error_graderrequired'] = 'Selecciona un calificador: la aprobación automática publica la respuesta de la IA a nombre de este usuario.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'La publicación a la que se responde es una respuesta privada, por lo que no se puede publicar una respuesta de la IA.';
$string['error_providerupgraderequired'] = 'Foro IA necesita una versión más reciente del proveedor de IA de Datacurso (aiprovider_datacurso 1.7.0 o posterior). Pide al administrador del sitio que lo actualice.';
$string['error_pseudonymisation_failed'] = 'No se pudieron seudonimizar los datos para el servicio de IA, por lo que no se envió nada.';
$string['error_responsebusy'] = 'Otra solicitud está gestionando esta respuesta de la IA en este momento. Espera un momento e inténtalo de nuevo.';
$string['error_responseexpired'] = 'Esta respuesta de la IA venció porque pasó la fecha de entrega o la fecha límite del foro.';
$string['error_responsenotpending'] = 'Esta respuesta ya fue aprobada o rechazada y ya no se puede editar.';
$string['error_usernotincourse'] = 'El usuario seleccionado no está inscrito en este curso.';
$string['error_usernotingroup'] = 'No puedes solicitar una revisión con IA para un usuario fuera de tus grupos.';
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
$string['nohistory'] = 'No hay historial de respuestas IA aprobadas, rechazadas o vencidas.';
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
$string['privacy:metadata:datacurso_ai'] = 'El contenido de las publicaciones del foro se envía al servicio externo de IA de Datacurso para generar respuestas y evaluaciones.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Nombre del autor de la publicación, enviado solo como la etiqueta seudonimizada [STUDENT_NAME] y restaurado en la respuesta de la IA antes de guardarla.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Nombres del curso, el foro y el debate que contextualizan la solicitud a la IA.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'En una solicitud de calificación con IA, el texto de las publicaciones y los títulos de los debates del estudiante cuya participación en el foro se evalúa (su nombre se reemplaza por [STUDENT_NAME] y los correos se enmascaran como [EMAIL]). No se envía ningún ID de usuario ni seudónimo del estudiante, ni ningún ID de foro, debate o publicación.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'En una solicitud de calificación con IA, la configuración de calificación de todo el foro: la calificación máxima o escala y la definición de la rúbrica o de la guía de evaluación.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Texto de la publicación del foro y título del debate enviados al servicio de IA. Los nombres del autor y de los participantes del hilo se reemplazan por sus etiquetas y los correos se enmascaran como [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'El plugin del proveedor de IA (aiprovider_datacurso) añade a cada solicitud el identificador del sitio, la URL del sitio y el seudónimo y el idioma del usuario en cuyo nombre se realiza; en estas solicitudes del foro no envía la zona horaria; consulte la declaración de privacidad de ese plugin.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Una solicitud de calificación con IA se realiza en nombre del profesor que la solicita, y el proveedor de IA la atribuye a ese profesor.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'El servicio de IA de Datacurso procesa cada solicitud en memoria y no guarda las publicaciones del foro, así que no hay nada de ellos que borrar allí. Los servicios guardan los contadores del límite de uso y los registros técnicos de cada solicitud con el seudónimo del usuario que la hace. Su borrado y su exportación se solicitan al soporte de Datacurso, indicando el seudónimo. El consumo de cada solicitud se registra, con el mismo seudónimo, en el libro de créditos de la tienda de Datacurso para la facturación, y se conserva mientras exista la licencia. El borrado y la exportación de ese libro no son automáticos por defecto: se solicitan al soporte de Datacurso, indicando el seudónimo. El seudónimo es el mismo en todas las solicitudes de un usuario de este sitio a propósito, porque el límite de uso se cuenta por persona.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Autores de las publicaciones anteriores del debate, que son terceros (compañeros y profesores), enviados solo como etiquetas seudonimizadas como [PARTICIPANT_1], estables dentro de una misma solicitud.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Texto de las publicaciones anteriores del debate, escritas por terceros, enviado como contexto de la conversación con los nombres de los participantes reemplazados y los correos enmascarados.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un seudónimo del usuario en cuyo nombre se realiza la solicitud a la IA: un token propio del sitio, derivado con un secreto que nunca sale del sitio, nunca el ID de usuario de Moodle.';
$string['privacy:metadata:local_forum_ai_config'] = 'Almacena las configuraciones de IA por foro.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Lista separada por comas de los ID de rol a los que la IA puede responder.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Cantidad de minutos de espera antes de ejecutar la revisión diferida con IA.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Indica si la IA está habilitada para este foro.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Indica si la IA responde al mensaje inicial del debate.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'El ID del foro al que pertenece esta configuración.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID del usuario registrado como calificador en las aprobaciones automáticas.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Cantidad máxima de respuestas de IA con pregunta guía permitidas por hilo de réplicas.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Plantilla de respuesta generada por la IA.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Indica si la IA puede responder en debates bloqueados en este foro.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Indica si las respuestas de IA requieren aprobación antes de publicarse.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Fecha de creación de la configuración.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Fecha de última modificación de la configuración.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Indica si la revisión con IA se ejecuta tras un tiempo de espera configurable.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Datos almacenados por el plugin Foro IA.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID del usuario que aprobó o rechazó la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Token de aprobación vinculado a la publicación.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Fecha en la que fue aprobada la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID del usuario que creó la publicación.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID de la discusión relacionada.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID del foro en el que se generó la respuesta.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Calificación propuesta por la IA para la publicación evaluada.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Mensaje generado por la inteligencia artificial.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID de la publicación del foro a la que responde la respuesta de la IA.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID de la publicación del foro creada a partir de esta respuesta de la IA.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Estado de la publicación (aprobada, pendiente o rechazada).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Asunto o tema del mensaje.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Fecha en que se creó el registro.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Fecha en que se actualizó el registro.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Fecha del último recordatorio enviado a los aprobadores sobre esta respuesta (0 si nunca).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Cola de solicitudes diferidas de procesamiento con IA.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'Carga JSON con el módulo del curso y la publicación o el debate a procesar.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Indica si la solicitud en cola ya fue procesada.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Fecha en que se creó la solicitud en cola.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Fecha en la que debe procesarse la solicitud en cola.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Tipo de solicitud en cola (publicación o debate).';
$string['questionturns'] = 'Respuestas de IA con pregunta guía (por hilo)';
$string['questionturns_help'] = 'Elige cuántas respuestas de IA en el mismo hilo de réplicas deben incluir retroalimentación y una pregunta guía. Al alcanzar este límite, la IA continuará solo con retroalimentación. Usa 0 para desactivar las preguntas guía.';
$string['reject'] = 'Rechazar';
$string['reply_message'] = 'Dale indicaciones a la IA';
$string['replyinlocked'] = 'Responder en debates bloqueados';
$string['replyinlocked_help'] = 'Elige si la IA debe generar y publicar respuestas cuando el debate está bloqueado. Si se establece en No, la IA omite los debates bloqueados y las respuestas pendientes no se pueden aprobar mientras el debate siga bloqueado.';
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
