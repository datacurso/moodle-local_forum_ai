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
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_failed'] = 'Не удалось обработать действие.';
$string['actions'] = 'Действия';
$string['ai_response'] = 'Ответ ИИ';
$string['ai_response_approved'] = 'Ответ ИИ одобрен';
$string['ai_response_expired'] = 'Ответ ИИ (истёкший)';
$string['ai_response_proposed'] = 'Предложенный ответ ИИ';
$string['ai_response_rejected'] = 'Ответ ИИ отклонён';
$string['ai_review_button'] = 'Проверить с ИИ';
$string['aiproposed'] = 'Предложенный ответ ИИ';
$string['allowedroles'] = 'Разрешённые роли для ответов ИИ';
$string['allowedroles_help'] = 'Выберите роли пользователей, которым разрешено получать ответы от ИИ. Если ни одна не выбрана, ИИ не будет отвечать ни одному пользователю.';
$string['alreadysubmitted'] = 'Этот запрос уже был одобрен, отклонён или не существует.';
$string['approve'] = 'Одобрить';
$string['autogradegrader'] = 'Пользователь-оценщик для автоматических подтверждений';
$string['autogradegrader_help'] = 'Выберите пользователя, от имени которого публикуется ответ ИИ и который записывается как оценщик, когда ответ одобряется автоматически. В списке показаны пользователи, записанные на этот курс, которые могут оценивать сообщения или выставлять оценку за этот форум, а также уже сохранённый здесь оценщик, если он больше не записан на курс.';
$string['backtocourse'] = 'Вернуться к курсу';
$string['backtodiscussion'] = 'Назад к обсуждению';
$string['backup:includeai'] = 'Включить данные форума ИИ в резервные копии';
$string['cancel'] = 'Отмена';
$string['col_message'] = 'Сообщение';
$string['course'] = 'Курс';
$string['coursename'] = 'Курс';
$string['created'] = 'Создано';
$string['datacurso_custom'] = 'Форум ИИ Datacurso';
$string['default_reply_message'] = 'Отвечайте с эмпатией и мотивацией';
$string['default_replyinlocked'] = 'Отвечать в заблокированных обсуждениях';
$string['default_replyinlocked_desc'] = 'Если включено, ИИ будет генерировать и публиковать ответы в заблокированных обсуждениях. Каждый форум может переопределить это значение в своих настройках.';
$string['defaultenableai'] = 'Включить ИИ';
$string['defaultenableai_desc'] = 'Управляет глобальной доступностью ИИ для форумов. Если отключено, ИИ выключается для всех существующих форумов и не может быть включён на уровне отдельного форума, пока глобальная настройка снова не будет включена.';
$string['delayminutes'] = 'Время ожидания (в минутах)';
$string['delayminutes_help'] = 'Количество минут, которое нужно подождать после отправки работы студентом перед запуском проверки с помощью ИИ.';
$string['discussion'] = 'Обсуждение';
$string['discussion_label'] = 'Обсуждение: {$a}';
$string['discussioninfo'] = 'Информация об обсуждении';
$string['discussionmsg'] = 'Сообщение, сгенерированное ИИ';
$string['discussionname'] = 'Тема';
$string['editingtenant'] = 'Вы редактируете глобальную конфигурацию арендатора: {$a}';
$string['enabled'] = 'Включить ИИ';
$string['enablediainitconversation'] = 'Включить ИИ-ответ на тему обсуждения';
$string['enablediainitconversation_help'] = 'Если включить эту опцию, ИИ сможет отвечать на первое сообщение, которое начинает обсуждение. Также рекомендуется выбрать роль «Преподаватель» в следующем поле. Если форум оценивается, а эта опция отключена, ИИ не оценивает первое сообщение каждого обсуждения.';
$string['enablediainitconversation_warning'] = 'Этот форум оценивается, но ответ ИИ на тему обсуждения отключён: ИИ не будет оценивать первое сообщение каждого обсуждения.';
$string['error_ai_request_limit'] = 'Вы достигли лимита запросов к ИИ, или другой ваш запрос ещё выполняется. Повторите попытку позже.';
$string['error_aidisabled'] = 'Функции ИИ в настоящее время отключены администратором сайта.';
$string['error_airequest'] = 'Не удалось загрузить ответ ИИ. Повторите попытку позже или обратитесь к администратору.';
$string['error_allowedrolesrequired'] = 'Выберите хотя бы одну роль, которой ИИ может отвечать.';
$string['error_cannotpublishingroup'] = 'Вы не можете опубликовать этот ответ ИИ, так как вам не разрешено отвечать в группе этого обсуждения.';
$string['error_discussionlocked'] = 'Это обсуждение заблокировано, поэтому ответ ИИ не может быть опубликован. Разблокируйте обсуждение и попробуйте снова.';
$string['error_discussionnotingroup'] = 'Этот ответ ИИ относится к обсуждению группы, к которой у вас нет доступа.';
$string['error_forumclosed'] = 'Срок сдачи или крайний срок этого форума истёк, поэтому ответ ИИ не может быть опубликован.';
$string['error_graderrequired'] = 'Выберите оценивающего: при автоматическом одобрении ответ ИИ публикуется от имени этого пользователя.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'Сообщение, на которое даётся ответ, является личным ответом, поэтому ответ ИИ не может быть опубликован.';
$string['error_providerupgraderequired'] = 'Для плагина «Форум ИИ» нужна более новая версия ИИ-провайдера Datacurso (aiprovider_datacurso 1.7.0 или новее). Попросите администратора сайта обновить его.';
$string['error_pseudonymisation_failed'] = 'Не удалось псевдонимизировать данные для ИИ-сервиса, поэтому ничего не было отправлено.';
$string['error_responsebusy'] = 'Этот ответ ИИ сейчас обрабатывается другим запросом. Подождите немного и попробуйте снова.';
$string['error_responseexpired'] = 'Срок действия этого ответа ИИ истёк, потому что срок сдачи или крайний срок форума прошёл.';
$string['error_responsenotpending'] = 'Этот ответ уже был одобрен или отклонён и больше не может быть отредактирован.';
$string['error_usernotincourse'] = 'Выбранный пользователь не записан на этот курс.';
$string['error_usernotingroup'] = 'Вы не можете запросить проверку с помощью ИИ для пользователя вне ваших групп.';
$string['evaluatingwithai'] = 'Оценка с помощью ИИ...';
$string['eventaireviewrequested'] = 'Запрошена проверка с помощью ИИ';
$string['eventresponseapproved'] = 'Ответ ИИ одобрен';
$string['eventresponserejected'] = 'Ответ ИИ отклонён';
$string['eventresponseupdated'] = 'Ответ ИИ отредактирован';
$string['failure_licence_record'] = 'Не удалось сформировать ответ ИИ, потому что лицензия сервиса ИИ отсутствует или недействительна.';
$string['failure_notification_fullmessage'] = 'Здравствуйте, {$a->firstname}!

Forum AI не удалось сформировать ответ в обсуждении "{$a->discussion}" форума "{$a->forum}" (курс "{$a->course}"), потому что лицензия сервиса ИИ отсутствует или недействительна. ИИ не ответил на сообщение. Попросите администратора проверить лицензию.

История: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'Ответ ИИ не сформирован в "{$a}"';
$string['failure_notification_subject'] = 'Forum AI не удалось сформировать ответ';
$string['forum'] = 'Форум';
$string['forum_ai:approveresponses'] = 'Одобрить или отклонить ответы форума, сгенерированные ИИ';
$string['forum_ai:managetenantsettings'] = 'Управление настройками Forum AI арендатора';
$string['forum_ai:useaireview'] = 'Используйте функцию проверки ИИ для оценки форума';
$string['forumname'] = 'Форум';
$string['grade'] = 'Оценка';
$string['gradesappliedsuccessfully'] = 'Оценки успешно применены ИИ';
$string['historyresponses'] = 'История ответов форума ИИ';
$string['invalidaction'] = 'Указанное действие недопустимо.';
$string['level'] = 'Уровень: {$a}';
$string['managedby'] = 'Обработано';
$string['messageprovider:ai_approval_request'] = 'Запрос на одобрение ИИ';
$string['messageprovider:ai_failure'] = 'Не удалось сформировать ответ ИИ';
$string['modal_title'] = 'Подробности истории обсуждения';
$string['modal_title_pending'] = 'Подробности обсуждения';
$string['no'] = 'Нет';
$string['no_posts'] = 'В этом обсуждении сообщений не найдено.';
$string['nohistory'] = 'Нет истории одобренных, отклонённых или истёкших ответов ИИ.';
$string['noresponses'] = 'Нет ожидающих одобрения ответов.';
$string['notenantselected'] = 'Арендатор не выбран. Используйте переключатель арендаторов, чтобы выбрать арендатора для настройки. До этого отображаются значения плагина по умолчанию, и сохранить их нельзя.';
$string['notification_course_label'] = 'Курс';
$string['notification_delayed_fullmessage'] = 'Здравствуйте, {$a->firstname}!

Ответ ИИ для обсуждения "{$a->discussion}" в форуме "{$a->forum}" курса "{$a->course}" сейчас не удалось создать, так как достигнут лимит запросов ИИ. Он не потерян: будет создан автоматически после {$a->when}. Другие ответы тоже могут быть задержаны до этого времени.';
$string['notification_delayed_smallmessage'] = 'Ответ ИИ задержан до {$a->when} в "{$a->discussion}"';
$string['notification_delayed_subject'] = 'Ответ ИИ задержан из-за лимита запросов';
$string['notification_fullmessage'] = 'Здравствуйте, {$a->firstname},

Для обсуждения "{$a->discussion}" на форуме "{$a->forum}" (Курс: {$a->course}) был сгенерирован ответ с использованием ИИ.

Предварительный просмотр: {$a->preview}...

Чтобы просмотреть полное сообщение и решить, одобрить его или отклонить, пожалуйста, перейдите по ссылке:
{$a->reviewurl}';
$string['notification_greeting'] = 'Здравствуйте, {$a->firstname},';
$string['notification_intro'] = 'Автоматический ответ был сгенерирован для обсуждения "{$a->discussion}" на форуме "{$a->forum}" курса "{$a->course}".';
$string['notification_preview'] = 'Предпросмотр:';
$string['notification_reminder_fullmessage'] = 'Здравствуйте, {$a->firstname}!

Напоминание: ответ, созданный ИИ, всё ещё ожидает проверки в обсуждении «{$a->discussion}» форума «{$a->forum}» (Курс: {$a->course}).

Предпросмотр: {$a->preview}...

Чтобы просмотреть сообщение полностью и решить, одобрить его или отклонить, перейдите по ссылке:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Напоминание: ответ ИИ всё ещё ожидает в обсуждении «{$a->discussion}»';
$string['notification_reminder_subject'] = 'Напоминание: ответ ИИ ожидает одобрения';
$string['notification_review_button'] = 'Проверить ответ';
$string['notification_smallmessage'] = 'Новый ответ ИИ ожидает в "{$a->discussion}"';
$string['notification_subject'] = 'Требуется одобрение: ответ ИИ';
$string['originalmessage'] = 'Оригинальное сообщение';
$string['pendingresponses'] = 'Ожидающие ответы форума ИИ';
$string['pluginname'] = 'Форум ИИ';
$string['preview'] = 'Сообщение ИИ';
$string['privacy:metadata:datacurso_ai'] = 'Содержимое сообщений форума отправляется во внешний ИИ-сервис Datacurso для генерации ответов и оценок.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Имя автора сообщения, отправляемое только в виде псевдонимной метки [STUDENT_NAME] и восстанавливаемое в ответе ИИ перед сохранением.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Названия курса, форума и обсуждения, задающие контекст запроса к ИИ.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'В запросе на оценивание ИИ — текст сообщений и названия обсуждений студента, чьё участие в форуме оценивается (его имя заменяется на [STUDENT_NAME], адреса электронной почты маскируются как [EMAIL]). Ни ID пользователя, ни псевдоним студента, ни ID форума, обсуждений и сообщений не отправляются.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'В запросе на оценивание ИИ — настройка оценивания всего форума: максимальная оценка или шкала и определение рубрики или руководства по оцениванию.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Текст сообщения форума и название обсуждения, отправляемые в ИИ-сервис. Имена автора и участников обсуждения заменяются их метками, а адреса электронной почты маскируются как [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'Плагин ИИ-провайдера (aiprovider_datacurso) добавляет к каждому запросу идентификатор сайта, URL сайта, а также псевдоним и язык пользователя, от имени которого выполняется запрос; часовой пояс в этих запросах форума он не отправляет; см. заявление о конфиденциальности этого плагина.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Запрос на оценивание ИИ выполняется от имени запросившего его преподавателя, и ИИ-провайдер связывает его с этим преподавателем.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Сервис ИИ Datacurso обрабатывает каждый запрос в памяти и не хранит сообщения форума, поэтому стирать там нечего. Сервисы хранят счётчики лимита использования и технические записи каждого запроса под псевдонимом пользователя, который его делает. Их удаление и экспорт запрашивают у поддержки Datacurso с указанием псевдонима. Потребление каждого запроса записывается под тем же псевдонимом в журнал кредитов магазина Datacurso для выставления счетов и хранится, пока существует лицензия. Удаление и экспорт этого журнала по умолчанию не выполняются автоматически: их запрашивают у поддержки Datacurso с указанием псевдонима. Псевдоним намеренно одинаков во всех запросах пользователя этого сайта, потому что лимит использования считается на человека.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Авторы предыдущих сообщений обсуждения, являющиеся третьими лицами (одногруппники и преподаватели), отправляются только в виде псевдонимных меток, например [PARTICIPANT_1], неизменных в пределах одного запроса.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Текст предыдущих сообщений обсуждения, написанных третьими лицами, отправляемый как контекст беседы, с заменёнными именами участников и замаскированными адресами электронной почты.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Псевдоним пользователя, от имени которого выполняется запрос к ИИ: токен, привязанный к сайту и вычисленный с секретом, который никогда не покидает сайт; никогда не ID пользователя Moodle.';
$string['privacy:metadata:local_forum_ai_config'] = 'Хранит настройки ИИ по каждому форуму.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Список ID ролей через запятую, которым ИИ разрешено отвечать.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Количество минут ожидания перед запуском отложенной проверки ИИ.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Указывает, активирован ли ИИ для этого форума.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Указывает, отвечает ли ИИ на первое сообщение обсуждения.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'ID форума, к которому относится эта настройка.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID пользователя, зарегистрированного как оценщик при автоматических одобрениях.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Максимальное количество ответов ИИ с наводящим вопросом на одну ветку ответов.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Шаблон ответа, сгенерированный ИИ.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Указывает, может ли ИИ отвечать в заблокированных обсуждениях этого форума.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Указывает, требуют ли ответы ИИ одобрения перед публикацией.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Дата создания конфигурации.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Дата последнего изменения конфигурации.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Указывает, выполняется ли проверка ИИ после настраиваемой задержки.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Данные, сохранённые плагином форума ИИ.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID пользователя, который одобрил или отклонил ответ.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Токен одобрения, связанный с публикацией.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Дата, когда ответ был одобрен.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID пользователя, создавшего публикацию.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID связанного обсуждения.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID форума, где был создан ответ.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Оценка, предложенная ИИ для оцениваемого сообщения.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Сообщение, созданное искусственным интеллектом.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID сообщения форума, на которое отвечает ответ ИИ.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID сообщения форума, опубликованного из этого ответа ИИ.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Статус публикации (одобрена, ожидает, отклонена).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Тема сообщения.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Дата создания записи.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Дата обновления записи.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Дата последнего напоминания утверждающим об этом ответе (0, если не отправлялось).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Очередь отложенных запросов на обработку ИИ.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'JSON-данные с модулем курса и сообщением или обсуждением для обработки.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Указывает, обработан ли запрос в очереди.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Дата создания запроса в очереди.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Дата, когда запрос в очереди должен быть обработан.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Тип запроса в очереди (сообщение или обсуждение).';
$string['questionturns'] = 'Ответы ИИ с наводящим вопросом (на ветку ответов)';
$string['questionturns_help'] = 'Выберите, сколько ответов ИИ в одной ветке ответов должны включать обратную связь и наводящий вопрос. После достижения этого лимита ИИ продолжит отвечать только с обратной связью. Используйте 0, чтобы отключить наводящие вопросы.';
$string['reject'] = 'Отклонить';
$string['reply_message'] = 'Дайте указания ИИ';
$string['replyinlocked'] = 'Отвечать в заблокированных обсуждениях';
$string['replyinlocked_help'] = 'Выберите, должен ли ИИ генерировать и публиковать ответы, когда обсуждение заблокировано. Если выбрано «Нет», ИИ пропускает заблокированные обсуждения, а ожидающие ответы нельзя одобрить, пока обсуждение остаётся заблокированным.';
$string['replylevel'] = 'Уровень ответа {$a}';
$string['require_approval'] = 'Проверить ответ ИИ';
$string['response_approved'] = 'Ответ ИИ успешно одобрен и опубликован.';
$string['response_rejected'] = 'Ответ ИИ отклонён.';
$string['response_update_failed'] = 'Не удалось обновить ответ.';
$string['response_updated'] = 'Ответ успешно обновлён.';
$string['reviewtitle'] = 'Проверка ответа ИИ';
$string['save'] = 'Сохранить';
$string['saveapprove'] = 'Сохранить и одобрить';
$string['settings'] = 'Настройки для: ';
$string['status'] = 'Статус';
$string['statusapproved'] = 'Одобрено';
$string['statusexpired'] = 'Истёк';
$string['statusfailed'] = 'Ошибка';
$string['statuspending'] = 'Ожидает';
$string['statusrejected'] = 'Отклонено';
$string['task_process_ai_queue'] = 'Обработать отложенную очередь Forum AI';
$string['task_process_single_forum_discussion'] = 'Обработать один форум обсуждений для ИИ';
$string['task_remind_pending_approvals'] = 'Напоминать об ответах Forum AI, ожидающих одобрения';
$string['task_skipped_plugindisabled'] = 'Форум ИИ отключён в поставщике ИИ Datacurso; задача пропущена.';
$string['unknownparticipant'] = 'Участник';
$string['usedelay'] = 'Использовать отложенную проверку';
$string['usedelay_help'] = 'Если включено, проверка с помощью ИИ будет выполнена после настраиваемой задержки, а не сразу.';
$string['username'] = 'Автор';
$string['viewdetails'] = 'Подробнее';
$string['yes'] = 'Да';
