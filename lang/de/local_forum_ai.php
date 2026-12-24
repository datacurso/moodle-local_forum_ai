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

$string['action_failed'] = 'Aktion konnte nicht verarbeitet werden.';
$string['actions'] = 'Aktionen';
$string['ai_response'] = 'KI-Antwort';
$string['ai_response_approved'] = 'KI-Antwort genehmigt';
$string['ai_response_expired'] = 'KI-Antwort (abgelaufen)';
$string['ai_response_proposed'] = 'Vorgeschlagene KI-Antwort';
$string['ai_response_rejected'] = 'KI-Antwort abgelehnt';
$string['ai_review_button'] = 'Mit KI überprüfen';
$string['aiproposed'] = 'Vorgeschlagene KI-Antwort';
$string['allowedroles'] = 'Zulässige Rollen für KI-Antworten';
$string['allowedroles_help'] = 'Wählen Sie aus, auf welche Benutzerrollen die KI antworten darf. Wenn keine ausgewählt sind, antwortet die KI auf keine Benutzer.';
$string['alreadysubmitted'] = 'Diese Anfrage wurde bereits genehmigt, abgelehnt oder existiert nicht.';
$string['approve'] = 'Genehmigen';
$string['autogradegrader'] = 'Bewertender Benutzer für automatische Freigaben';
$string['autogradegrader_help'] = 'Wähle den Benutzer aus, in dessen Namen die KI-Antwort veröffentlicht und der als Bewerter registriert wird, wenn sie automatisch freigegeben wird. Die Liste zeigt die in diesem Kurs eingeschriebenen Benutzer, die Beiträge bewerten oder dieses Forum benoten können, sowie den hier bereits gespeicherten Bewerter, falls er nicht mehr eingeschrieben ist.';
$string['backtocourse'] = 'Zurück zum Kurs';
$string['backtodiscussion'] = 'Zurück zur Diskussion';
$string['backup:includeai'] = 'KI-Forendaten in Sicherungen einschließen';
$string['cancel'] = 'Abbrechen';
$string['col_message'] = 'Nachricht';
$string['course'] = 'Kurs';
$string['coursename'] = 'Kurs';
$string['created'] = 'Erstellt';
$string['datacurso_custom'] = 'Datacurso Forum KI';
$string['default_reply_message'] = 'Antworte mit einem empathischen und motivierenden Ton';
$string['default_replyinlocked'] = 'In gesperrten Diskussionen antworten';
$string['default_replyinlocked_desc'] = 'Wenn aktiviert, generiert und veröffentlicht die KI Antworten in gesperrten Diskussionen. Jedes Forum kann diesen Wert in den eigenen Einstellungen überschreiben.';
$string['defaultenableai'] = 'KI aktivieren';
$string['defaultenableai_desc'] = 'Steuert die globale Verfügbarkeit von KI für Foren. Wenn deaktiviert, wird KI in allen bestehenden Foren ausgeschaltet und kann pro Forum erst wieder aktiviert werden, wenn die globale Option erneut eingeschaltet wird.';
$string['delayminutes'] = 'Wartezeit (Minuten)';
$string['delayminutes_help'] = 'Anzahl der Minuten, die nach dem Absenden durch den Teilnehmer gewartet werden soll, bevor die KI-Überprüfung ausgeführt wird.';
$string['discussion'] = 'Diskussion';
$string['discussion_label'] = 'Diskussion: {$a}';
$string['discussioninfo'] = 'Diskussionsinformationen';
$string['discussionmsg'] = 'KI-generierte Nachricht';
$string['discussionname'] = 'Thema';
$string['editingtenant'] = 'Sie bearbeiten die globale Konfiguration des Mandanten: {$a}';
$string['enabled'] = 'KI aktivieren';
$string['enablediainitconversation'] = 'KI-Antworten auf das Diskussionsthema aktivieren';
$string['enablediainitconversation_help'] = 'Wenn diese Option aktiviert ist, kann die KI auf die erste Nachricht antworten, die die Diskussion startet. Es wird außerdem empfohlen, im folgenden Feld die Rolle „Lehrer“ auszuwählen. Wenn das Forum bewertbar ist und diese Option deaktiviert ist, bewertet die KI den Eingangsbeitrag jeder Diskussion nicht.';
$string['enablediainitconversation_warning'] = 'Dieses Forum ist bewertbar, aber die KI-Antwort auf das Diskussionsthema ist deaktiviert: Die KI bewertet den Eingangsbeitrag jeder Diskussion nicht.';
$string['error_ai_request_limit'] = 'Sie haben das Limit für KI-Anfragen erreicht, oder eine andere Ihrer Anfragen läuft noch. Bitte versuchen Sie es später erneut.';
$string['error_aidisabled'] = 'KI-Funktionen sind derzeit von der Website-Administration deaktiviert.';
$string['error_airequest'] = 'Die KI-Antwort konnte nicht geladen werden. Bitte versuchen Sie es später erneut oder wenden Sie sich an Ihren Administrator.';
$string['error_allowedrolesrequired'] = 'Wählen Sie mindestens eine Rolle aus, auf die die KI antworten darf.';
$string['error_cannotpublishingroup'] = 'Sie können diese KI-Antwort nicht veröffentlichen, weil Sie in der Gruppe dieser Diskussion nicht antworten dürfen.';
$string['error_discussionlocked'] = 'Diese Diskussion ist gesperrt, daher kann die KI-Antwort nicht veröffentlicht werden. Entsperren Sie die Diskussion und versuchen Sie es erneut.';
$string['error_discussionnotingroup'] = 'Diese KI-Antwort gehört zu einer Diskussion einer Gruppe, auf die Sie keinen Zugriff haben.';
$string['error_forumclosed'] = 'Das Fälligkeitsdatum oder der Stichtag dieses Forums ist abgelaufen, daher kann die KI-Antwort nicht veröffentlicht werden.';
$string['error_graderrequired'] = 'Wählen Sie eine bewertende Person aus: Die automatische Genehmigung veröffentlicht die KI-Antwort im Namen dieser Person.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'Der Beitrag, auf den geantwortet wird, ist eine private Antwort, daher kann keine KI-Antwort veröffentlicht werden.';
$string['error_providerupgraderequired'] = 'Forum KI benötigt eine neuere Version des Datacurso-KI-Anbieters (aiprovider_datacurso 1.7.0 oder höher). Bitten Sie die Website-Administration, ihn zu aktualisieren.';
$string['error_pseudonymisation_failed'] = 'Die Daten für den KI-Dienst konnten nicht pseudonymisiert werden, daher wurde nichts gesendet.';
$string['error_responsebusy'] = 'Diese KI-Antwort wird gerade von einer anderen Anfrage bearbeitet. Warten Sie einen Moment und versuchen Sie es erneut.';
$string['error_responseexpired'] = 'Diese KI-Antwort ist abgelaufen, weil das Fälligkeitsdatum oder der Stichtag des Forums überschritten ist.';
$string['error_responsenotpending'] = 'Diese Antwort wurde bereits genehmigt oder abgelehnt und kann nicht mehr bearbeitet werden.';
$string['error_usernotincourse'] = 'Die ausgewählte Person ist nicht in diesem Kurs eingeschrieben.';
$string['error_usernotingroup'] = 'Sie können keine KI-Überprüfung für einen Nutzer außerhalb Ihrer Gruppen anfordern.';
$string['evaluatingwithai'] = 'Auswertung mit KI...';
$string['eventaireviewrequested'] = 'KI-Überprüfung angefordert';
$string['eventresponseapproved'] = 'KI-Antwort genehmigt';
$string['eventresponserejected'] = 'KI-Antwort abgelehnt';
$string['eventresponseupdated'] = 'KI-Antwort bearbeitet';
$string['failure_licence_record'] = 'Die KI-Antwort konnte nicht erzeugt werden, weil die Lizenz des KI-Dienstes fehlt oder ungültig ist.';
$string['failure_notification_fullmessage'] = 'Hallo {$a->firstname},

Forum-KI konnte in der Diskussion "{$a->discussion}" des Forums "{$a->forum}" (Kurs "{$a->course}") keine Antwort erzeugen, weil die Lizenz des KI-Dienstes fehlt oder ungültig ist. Der Beitrag wurde von der KI nicht beantwortet. Bitten Sie Ihre Administration, die Lizenz zu prüfen.

Verlauf: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'KI-Antwort nicht erzeugt in "{$a}"';
$string['failure_notification_subject'] = 'Forum-KI konnte keine Antwort erzeugen';
$string['forum'] = 'Forum';
$string['forum_ai:approveresponses'] = 'KI-generierte Forenantworten genehmigen oder ablehnen';
$string['forum_ai:managetenantsettings'] = 'Mandanteneinstellungen für Forum AI verwalten';
$string['forum_ai:useaireview'] = 'Verwenden Sie die KI-Überprüfungsfunktion, um das Forum zu bewerten';
$string['forumname'] = 'Forum';
$string['grade'] = 'Bewertung';
$string['gradesappliedsuccessfully'] = 'Noten erfolgreich durch KI angewendet';
$string['historyresponses'] = 'KI-Forum Antwortverlauf';
$string['invalidaction'] = 'Die angegebene Aktion ist ungültig.';
$string['level'] = 'Stufe: {$a}';
$string['managedby'] = 'Bearbeitet von';
$string['messageprovider:ai_approval_request'] = 'KI-Genehmigungsanfrage';
$string['messageprovider:ai_failure'] = 'KI-Antwort konnte nicht erzeugt werden';
$string['modal_title'] = 'Details zum Diskussionsverlauf';
$string['modal_title_pending'] = 'Diskussionsdetails';
$string['no'] = 'Nein';
$string['no_posts'] = 'Keine Beiträge in dieser Diskussion gefunden.';
$string['nohistory'] = 'Kein Verlauf genehmigter, abgelehnter oder abgelaufener KI-Antworten.';
$string['noresponses'] = 'Keine Antworten zur Genehmigung ausstehend.';
$string['notenantselected'] = 'Es ist kein Mandant ausgewählt. Wählen Sie mit der Mandantenauswahl den zu konfigurierenden Mandanten aus. Bis dahin sind die angezeigten Werte die Plugin-Standardwerte und können nicht gespeichert werden.';
$string['notification_course_label'] = 'Kurs';
$string['notification_delayed_fullmessage'] = 'Hallo {$a->firstname},

Die KI-Antwort für die Diskussion "{$a->discussion}" im Forum "{$a->forum}" des Kurses "{$a->course}" konnte jetzt nicht erstellt werden, weil das KI-Anfragelimit erreicht wurde. Sie ging nicht verloren: Sie wird nach {$a->when} automatisch erstellt. Auch andere Antworten können bis dahin verzögert sein.';
$string['notification_delayed_smallmessage'] = 'KI-Antwort verzögert bis {$a->when} in "{$a->discussion}"';
$string['notification_delayed_subject'] = 'KI-Antwort wegen Anfragelimit verzögert';
$string['notification_fullmessage'] = 'Hallo {$a->firstname},

Für die Diskussion "{$a->discussion}" im Forum "{$a->forum}" (Kurs: {$a->course}) wurde eine KI-generierte Antwort erstellt.

Vorschau: {$a->preview}...

Um die vollständige Nachricht zu überprüfen und zu entscheiden, ob sie genehmigt oder abgelehnt werden soll, besuche bitte:
{$a->reviewurl}';
$string['notification_greeting'] = 'Hallo {$a->firstname},';
$string['notification_intro'] = 'Eine automatische Antwort wurde für die Diskussion "{$a->discussion}" im Forum "{$a->forum}" des Kurses "{$a->course}" generiert.';
$string['notification_preview'] = 'Vorschau:';
$string['notification_reminder_fullmessage'] = 'Hallo {$a->firstname},

Erinnerung: Eine von der KI erstellte Antwort wartet noch auf Prüfung, und zwar für die Diskussion „{$a->discussion}“ im Forum „{$a->forum}“ (Kurs: {$a->course}).

Vorschau: {$a->preview}...

Um die vollständige Nachricht zu prüfen und zu entscheiden, ob Sie sie freigeben oder ablehnen, besuchen Sie bitte:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Erinnerung: KI-Antwort noch offen in „{$a->discussion}“';
$string['notification_reminder_subject'] = 'Erinnerung: KI-Antwort wartet auf Freigabe';
$string['notification_review_button'] = 'Antwort überprüfen';
$string['notification_smallmessage'] = 'Neue KI-Antwort ausstehend in "{$a->discussion}"';
$string['notification_subject'] = 'Genehmigung erforderlich: KI-Antwort';
$string['originalmessage'] = 'Ursprüngliche Nachricht';
$string['pendingresponses'] = 'Ausstehende KI-Forum-Antworten';
$string['pluginname'] = 'Forum KI';
$string['preview'] = 'KI-Nachricht';
$string['privacy:metadata:datacurso_ai'] = 'Die Inhalte von Forenbeiträgen werden an den externen KI-Dienst von Datacurso gesendet, um Antworten und Bewertungen zu erzeugen.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Name der Beitragsautorin bzw. des Beitragsautors, der nur als pseudonymisierte Kennzeichnung [STUDENT_NAME] gesendet und in der KI-Antwort vor dem Speichern wiederhergestellt wird.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Namen von Kurs, Forum und Diskussion, die die KI-Anfrage kontextualisieren.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'Bei einer KI-Bewertungsanfrage der Text der Beiträge und die Titel der Diskussionen der bzw. des Teilnehmenden, deren bzw. dessen Forumsbeteiligung bewertet wird (der Name wird durch [STUDENT_NAME] ersetzt und E-Mail-Adressen werden als [EMAIL] maskiert). Es wird weder eine Benutzer-ID noch ein Pseudonym der bzw. des Teilnehmenden und keine Foren-, Diskussions- oder Beitrags-ID gesendet.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'Bei einer KI-Bewertungsanfrage die Bewertungseinstellung des gesamten Forums: die Höchstbewertung oder Skala und die Definition der Bewertungsrubrik oder des Bewertungsleitfadens.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Text des Forenbeitrags und Titel der Diskussion, die an den KI-Dienst gesendet werden. Die Namen der Autorin bzw. des Autors und der Diskussionsteilnehmenden werden durch ihre Kennzeichnungen ersetzt und E-Mail-Adressen als [EMAIL] maskiert.';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'Das KI-Anbieter-Plugin (aiprovider_datacurso) fügt jeder Anfrage die Website-Kennung, die Website-URL sowie Pseudonym und Sprache des Benutzers hinzu, in dessen Namen sie gestellt wird; die Zeitzone sendet es bei diesen Forumsanfragen nicht; siehe die Datenschutzerklärung dieses Plugins.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Eine KI-Bewertungsanfrage wird im Namen der anfragenden Lehrkraft gestellt, und der KI-Anbieter ordnet sie dieser Lehrkraft zu.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Der Datacurso-KI-Dienst verarbeitet jede Anfrage im Arbeitsspeicher und speichert die Forenbeiträge nicht, dort gibt es also nichts zu löschen. Die Dienste speichern die Zähler des Nutzungslimits und die technischen Einträge jeder Anfrage unter dem Pseudonym der Person, die sie stellt. Ihre Löschung und ihr Export werden unter Angabe des Pseudonyms beim Datacurso-Support angefordert. Der Verbrauch jeder Anfrage wird mit demselben Pseudonym für die Abrechnung im Guthabenverzeichnis des Datacurso-Shops erfasst und aufbewahrt, solange die Lizenz besteht. Das Löschen und Exportieren dieses Verzeichnisses erfolgt standardmäßig nicht automatisch, sondern wird unter Angabe des Pseudonyms beim Datacurso-Support angefordert. Das Pseudonym ist für alle Anfragen einer Person auf dieser Website absichtlich gleich, weil das Nutzungslimit pro Person gezählt wird.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Autorinnen und Autoren der früheren Beiträge der Diskussion, die Dritte sind (Mitlernende und Lehrkräfte), werden nur als pseudonymisierte Kennzeichnungen wie [PARTICIPANT_1] gesendet, die innerhalb einer Anfrage gleich bleiben.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Text der früheren Beiträge der Diskussion, die von Dritten verfasst wurden, als Gesprächskontext gesendet, mit ersetzten Namen der Teilnehmenden und maskierten E-Mail-Adressen.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Ein Pseudonym des Benutzers, in dessen Namen die KI-Anfrage gestellt wird: ein websitebezogenes Token, das mit einem Geheimnis abgeleitet wird, das die Website nie verlässt, niemals die Moodle-Benutzer-ID.';
$string['privacy:metadata:local_forum_ai_config'] = 'Speichert KI-Konfigurationen pro Forum.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Kommagetrennte Liste der Rollen-IDs, denen die KI antworten darf.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Anzahl der Minuten, die vor der verzögerten KI-Überprüfung gewartet wird.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Gibt an, ob KI für dieses Forum aktiviert ist.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Gibt an, ob die KI auf den ersten Beitrag der Diskussion antwortet.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'Die ID des Forums, zu dem diese Konfiguration gehört.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID des Benutzers, der bei automatischen Freigaben als Bewerter registriert wird.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Maximale Anzahl von KI-Antworten mit Leitfragen pro Antwortstrang.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Antwortvorlage, die von der KI generiert wurde.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Gibt an, ob die KI in gesperrten Diskussionen dieses Forums antworten darf.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Gibt an, ob KI-Antworten vor der Veröffentlichung genehmigt werden müssen.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Erstellungsdatum der Konfiguration.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Datum der letzten Änderung der Konfiguration.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Gibt an, ob die KI-Überprüfung nach einer konfigurierbaren Wartezeit ausgeführt wird.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Von der Forum-KI gespeicherte Daten.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID des Benutzers, der die Antwort genehmigt oder abgelehnt hat.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Genehmigungstoken für die Veröffentlichung.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Datum, an dem die Antwort genehmigt wurde.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID des Benutzers, der den Beitrag erstellt hat.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID der zugehörigen Diskussion.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID des Forums, in dem die Antwort generiert wurde.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Von der KI vorgeschlagene Bewertung für den bewerteten Beitrag.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Von der KI generierte Nachricht.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID des Forenbeitrags, auf den die KI-Antwort antwortet.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID des Forenbeitrags, der aus dieser KI-Antwort veröffentlicht wurde.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Status des Beitrags (genehmigt, ausstehend oder abgelehnt).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Betreff oder Thema der Nachricht.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Datum, an dem der Datensatz erstellt wurde.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Datum, an dem der Datensatz aktualisiert wurde.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Datum der letzten Erinnerung an die Freigebenden zu dieser Antwort (0, falls nie).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Warteschlange verzögerter KI-Verarbeitungsanfragen.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'JSON-Daten mit dem Kursmodul und dem zu verarbeitenden Beitrag oder der Diskussion.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Gibt an, ob die Anfrage in der Warteschlange verarbeitet wurde.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Datum, an dem die Anfrage in der Warteschlange erstellt wurde.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Datum, an dem die Anfrage in der Warteschlange verarbeitet werden soll.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Typ der Anfrage in der Warteschlange (Beitrag oder Diskussion).';
$string['questionturns'] = 'KI-Antworten mit Leitfrage (pro Antwortstrang)';
$string['questionturns_help'] = 'Wählen Sie, wie viele KI-Antworten im selben Antwortstrang sowohl Feedback als auch eine Leitfrage enthalten sollen. Nach Erreichen dieses Limits antwortet die KI nur noch mit Feedback. Verwenden Sie 0, um Leitfragen zu deaktivieren.';
$string['reject'] = 'Ablehnen';
$string['reply_message'] = 'Anweisungen an die KI geben';
$string['replyinlocked'] = 'In gesperrten Diskussionen antworten';
$string['replyinlocked_help'] = 'Wählen Sie, ob die KI Antworten generieren und veröffentlichen soll, wenn die Diskussion gesperrt ist. Bei "Nein" überspringt die KI gesperrte Diskussionen, und ausstehende Antworten können nicht genehmigt werden, solange die Diskussion gesperrt bleibt.';
$string['replylevel'] = 'Antwortstufe {$a}';
$string['require_approval'] = 'KI-Antwort überprüfen';
$string['response_approved'] = 'KI-Antwort erfolgreich genehmigt und veröffentlicht.';
$string['response_rejected'] = 'KI-Antwort abgelehnt.';
$string['response_update_failed'] = 'Antwort konnte nicht aktualisiert werden.';
$string['response_updated'] = 'Antwort erfolgreich aktualisiert.';
$string['reviewtitle'] = 'KI-Antwort überprüfen';
$string['save'] = 'Speichern';
$string['saveapprove'] = 'Speichern und genehmigen';
$string['settings'] = 'Einstellungen für: ';
$string['status'] = 'Status';
$string['statusapproved'] = 'Genehmigt';
$string['statusexpired'] = 'Abgelaufen';
$string['statusfailed'] = 'Fehlgeschlagen';
$string['statuspending'] = 'Ausstehend';
$string['statusrejected'] = 'Abgelehnt';
$string['task_process_ai_queue'] = 'Verzögerte Warteschlange von Forum AI verarbeiten';
$string['task_process_single_forum_discussion'] = 'Ein einzelnes Diskussionsforum für KI verarbeiten';
$string['task_remind_pending_approvals'] = 'An ausstehende Forum-KI-Antworten zur Freigabe erinnern';
$string['task_skipped_plugindisabled'] = 'Forum KI ist im Datacurso-KI-Anbieter deaktiviert; die Aufgabe wird übersprungen.';
$string['unknownparticipant'] = 'Teilnehmer/in';
$string['usedelay'] = 'Verzögerte Überprüfung verwenden';
$string['usedelay_help'] = 'Wenn aktiviert, wird die KI-Überprüfung nach einer konfigurierbaren Wartezeit ausgeführt, anstatt sofort zu starten.';
$string['username'] = 'Ersteller';
$string['viewdetails'] = 'Details';
$string['yes'] = 'Ja';
