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

$string['action_failed'] = 'L’action n’a pas pu être traitée.';
$string['actions'] = 'Actions';
$string['ai_response'] = 'Réponse IA';
$string['ai_response_approved'] = 'Réponse IA approuvée';
$string['ai_response_expired'] = 'Réponse IA (expirée)';
$string['ai_response_proposed'] = 'Réponse IA proposée';
$string['ai_response_rejected'] = 'Réponse IA rejetée';
$string['ai_review_button'] = 'Réviser avec l\'IA';
$string['aiproposed'] = 'Réponse IA proposée';
$string['allowedroles'] = 'Rôles autorisés pour les réponses de l’IA';
$string['allowedroles_help'] = 'Sélectionnez les rôles d’utilisateurs auxquels l’IA est autorisée à répondre. Si aucun n’est sélectionné, l’IA ne répondra à aucun utilisateur.';
$string['alreadysubmitted'] = 'Cette demande a déjà été approuvée, rejetée ou n’existe pas.';
$string['approve'] = 'Approuver';
$string['autogradegrader'] = 'Utilisateur évaluateur pour les validations automatiques';
$string['autogradegrader_help'] = 'Sélectionne l’utilisateur au nom duquel la réponse de l’IA est publiée, et qui est enregistré comme évaluateur, lorsqu’elle est approuvée automatiquement. La liste affiche les utilisateurs inscrits à ce cours qui peuvent évaluer les messages ou noter ce forum, ainsi que l’évaluateur déjà enregistré ici s’il n’est plus inscrit.';
$string['backtocourse'] = 'Retour au cours';
$string['backtodiscussion'] = 'Retour à la discussion';
$string['backup:includeai'] = 'Inclure les données du forum IA dans les sauvegardes';
$string['cancel'] = 'Annuler';
$string['col_message'] = 'Message';
$string['course'] = 'Cours';
$string['coursename'] = 'Cours';
$string['created'] = 'Créé';
$string['datacurso_custom'] = 'Forum IA Datacurso';
$string['default_reply_message'] = 'Réponds avec un ton empathique et motivant';
$string['default_replyinlocked'] = 'Répondre dans les discussions verrouillées';
$string['default_replyinlocked_desc'] = 'Si activé, l’IA générera et publiera des réponses dans les discussions verrouillées. Chaque forum peut remplacer cette valeur dans ses propres paramètres.';
$string['defaultenableai'] = 'Activer l’IA';
$string['defaultenableai_desc'] = 'Contrôle la disponibilité globale de l’IA pour les forums. Si désactivée, l’IA est coupée pour tous les forums existants et ne peut pas être réactivée par forum tant qu’elle n’est pas réactivée globalement.';
$string['delayminutes'] = 'Délai d’attente (minutes)';
$string['delayminutes_help'] = 'Nombre de minutes à attendre après la publication de l’étudiant avant d’exécuter la révision par IA.';
$string['discussion'] = 'Discussion';
$string['discussion_label'] = 'Discussion : {$a}';
$string['discussioninfo'] = 'Informations sur la discussion';
$string['discussionmsg'] = 'Message généré par l’IA';
$string['discussionname'] = 'Sujet';
$string['editingtenant'] = 'Vous modifiez la configuration globale du locataire : {$a}';
$string['enabled'] = 'Activer l’IA';
$string['enablediainitconversation'] = 'Activer la réponse de l’IA au sujet de discussion';
$string['enablediainitconversation_help'] = 'En activant cette option, l’IA pourra répondre au message initial qui lance la discussion. Il est également recommandé de sélectionner le rôle Enseignant dans le champ suivant. Si le forum est noté et que cette option est désactivée, l’IA ne note pas le message initial de chaque discussion.';
$string['enablediainitconversation_warning'] = 'Ce forum est noté, mais la réponse de l’IA au sujet de discussion est désactivée : l’IA ne notera pas le message initial de chaque discussion.';
$string['error_ai_request_limit'] = 'Vous avez atteint la limite de requêtes d’IA, ou une autre de vos requêtes est encore en cours. Veuillez réessayer plus tard.';
$string['error_aidisabled'] = 'Les fonctionnalités d\'IA sont actuellement désactivées par l\'administrateur du site.';
$string['error_airequest'] = 'La réponse de l\'IA n\'a pas pu être chargée. Veuillez réessayer plus tard ou contacter votre administrateur.';
$string['error_allowedrolesrequired'] = 'Sélectionnez au moins un rôle auquel l\'IA peut répondre.';
$string['error_cannotpublishingroup'] = 'Vous ne pouvez pas publier cette réponse de l’IA, car vous n’êtes pas autorisé à répondre dans le groupe de cette discussion.';
$string['error_discussionlocked'] = 'Cette discussion est verrouillée, la réponse de l’IA ne peut donc pas être publiée. Déverrouillez la discussion et réessayez.';
$string['error_discussionnotingroup'] = 'Cette réponse de l’IA appartient à une discussion d’un groupe auquel vous n’avez pas accès.';
$string['error_forumclosed'] = 'La date de remise ou la date limite de ce forum est dépassée, la réponse de l’IA ne peut donc pas être publiée.';
$string['error_graderrequired'] = 'Sélectionnez un évaluateur : l\'approbation automatique publie la réponse de l\'IA au nom de cet utilisateur.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'Le message auquel il est répondu est une réponse privée, une réponse de l’IA ne peut donc pas être publiée.';
$string['error_providerupgraderequired'] = 'Forum IA nécessite une version plus récente du fournisseur d’IA Datacurso (aiprovider_datacurso 1.7.0 ou ultérieure). Demandez à l’administrateur du site de le mettre à jour.';
$string['error_pseudonymisation_failed'] = 'Les données destinées au service d’IA n’ont pas pu être pseudonymisées, rien n’a donc été envoyé.';
$string['error_responsebusy'] = 'Une autre requête est en train de traiter cette réponse de l’IA. Patientez un instant et réessayez.';
$string['error_responseexpired'] = 'Cette réponse de l’IA a expiré car la date de remise ou la date limite du forum est dépassée.';
$string['error_responsenotpending'] = 'Cette réponse a déjà été approuvée ou rejetée et ne peut plus être modifiée.';
$string['error_usernotincourse'] = 'L’utilisateur sélectionné n’est pas inscrit à ce cours.';
$string['error_usernotingroup'] = 'Vous ne pouvez pas demander une révision par l’IA pour un utilisateur en dehors de vos groupes.';
$string['evaluatingwithai'] = 'Évaluation avec l’IA...';
$string['eventaireviewrequested'] = 'Révision par l’IA demandée';
$string['eventresponseapproved'] = 'Réponse IA approuvée';
$string['eventresponserejected'] = 'Réponse IA rejetée';
$string['eventresponseupdated'] = 'Réponse IA modifiée';
$string['failure_licence_record'] = 'La réponse de l’IA n’a pas pu être générée, car la licence du service d’IA est absente ou non valide.';
$string['failure_notification_fullmessage'] = 'Bonjour {$a->firstname},

Forum IA n’a pas pu générer de réponse dans la discussion "{$a->discussion}" du forum "{$a->forum}" (cours "{$a->course}") car la licence du service d’IA est absente ou non valide. Le message n’a pas reçu de réponse de l’IA. Demandez à votre administrateur de vérifier la licence.

Historique : {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'Réponse de l’IA non générée dans "{$a}"';
$string['failure_notification_subject'] = 'Forum IA n’a pas pu générer de réponse';
$string['forum'] = 'Forum';
$string['forum_ai:approveresponses'] = 'Approuver ou rejeter les réponses générées par l’IA dans le forum';
$string['forum_ai:managetenantsettings'] = 'Gérer les paramètres Forum AI du tenant';
$string['forum_ai:useaireview'] = 'Utilisez la fonction de révision par IA pour évaluer le forum';
$string['forumname'] = 'Forum';
$string['grade'] = 'Note';
$string['gradesappliedsuccessfully'] = 'Notes appliquées avec succès par l’IA';
$string['historyresponses'] = 'Historique des réponses Forum IA';
$string['invalidaction'] = 'L’action indiquée n’est pas valide.';
$string['level'] = 'Niveau : {$a}';
$string['managedby'] = 'Géré par';
$string['messageprovider:ai_approval_request'] = 'Demande d’approbation IA';
$string['messageprovider:ai_failure'] = 'La réponse de l’IA n’a pas pu être générée';
$string['modal_title'] = 'Détails de l’historique de la discussion';
$string['modal_title_pending'] = 'Détails de la discussion';
$string['no'] = 'Non';
$string['no_posts'] = 'Aucun message trouvé dans cette discussion.';
$string['nohistory'] = 'Aucun historique de réponses IA approuvées, rejetées ou expirées.';
$string['noresponses'] = 'Aucune réponse en attente d’approbation.';
$string['notenantselected'] = 'Aucun locataire n’est sélectionné. Utilisez le sélecteur de locataire pour choisir le locataire à configurer. D’ici là, les valeurs affichées sont celles par défaut du plugin et elles ne peuvent pas être enregistrées.';
$string['notification_course_label'] = 'Cours';
$string['notification_delayed_fullmessage'] = 'Bonjour {$a->firstname},

La réponse IA pour la discussion "{$a->discussion}" du forum "{$a->forum}" du cours "{$a->course}" n\'a pas pu être générée maintenant car la limite de requêtes IA a été atteinte. Elle n\'est pas perdue : elle sera générée automatiquement après {$a->when}. D\'autres réponses peuvent aussi être retardées jusque-là.';
$string['notification_delayed_smallmessage'] = 'Réponse IA retardée jusqu\'à {$a->when} dans "{$a->discussion}"';
$string['notification_delayed_subject'] = 'Réponse IA retardée par la limite de requêtes';
$string['notification_fullmessage'] = 'Bonjour {$a->firstname},

Une réponse générée par IA a été créée pour la discussion "{$a->discussion}" dans le forum "{$a->forum}" (Cours : {$a->course}).

Aperçu : {$a->preview}...

Pour consulter le message complet et décider de l’approuver ou de le rejeter, veuillez visiter :
{$a->reviewurl}';
$string['notification_greeting'] = 'Bonjour {$a->firstname},';
$string['notification_intro'] = 'Une réponse automatique a été générée pour la discussion "{$a->discussion}" dans le forum "{$a->forum}" du cours "{$a->course}".';
$string['notification_preview'] = 'Aperçu :';
$string['notification_reminder_fullmessage'] = 'Bonjour {$a->firstname},

Rappel : une réponse générée par l’IA attend toujours d’être examinée pour la discussion « {$a->discussion} » du forum « {$a->forum} » (Cours : {$a->course}).

Aperçu : {$a->preview}...

Pour examiner le message complet et décider de l’approuver ou de le rejeter, veuillez consulter :
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Rappel : réponse de l’IA toujours en attente dans « {$a->discussion} »';
$string['notification_reminder_subject'] = 'Rappel : réponse de l’IA en attente d’approbation';
$string['notification_review_button'] = 'Examiner la réponse';
$string['notification_smallmessage'] = 'Nouvelle réponse IA en attente dans "{$a->discussion}"';
$string['notification_subject'] = 'Approbation requise : Réponse IA';
$string['originalmessage'] = 'Message original';
$string['pendingresponses'] = 'Réponses Forum IA en attente';
$string['pluginname'] = 'Forum IA';
$string['preview'] = 'Message IA';
$string['privacy:metadata:datacurso_ai'] = 'Le contenu des messages du forum est envoyé au service d’IA externe de Datacurso pour générer des réponses et des évaluations.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Nom de l’auteur du message, envoyé uniquement sous l’étiquette pseudonymisée [STUDENT_NAME] et rétabli dans la réponse de l’IA avant son enregistrement.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Noms du cours, du forum et de la discussion qui contextualisent la requête à l’IA.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'Dans une requête d’évaluation par l’IA, le texte des messages et les titres des discussions de l’étudiant dont la participation au forum est évaluée (son nom remplacé par [STUDENT_NAME] et les adresses de courriel masquées en [EMAIL]). Aucun ID utilisateur ni pseudonyme de l’étudiant, ni aucun ID de forum, de discussion ou de message n’est envoyé.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'Dans une requête d’évaluation par l’IA, le réglage d’évaluation de l’ensemble du forum : la note maximale ou le barème et la définition de la grille d’évaluation ou du guide d’évaluation.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Texte du message du forum et titre de la discussion envoyés au service d’IA. Les noms de l’auteur et des participants du fil sont remplacés par leurs étiquettes et les adresses de courriel sont masquées en [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'Le plugin du fournisseur d’IA (aiprovider_datacurso) ajoute à chaque requête l’identifiant du site, l’URL du site ainsi que le pseudonyme et la langue de l’utilisateur au nom duquel elle est effectuée ; il n’envoie pas le fuseau horaire dans ces requêtes de forum ; voir la déclaration de confidentialité de ce plugin.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Une requête d’évaluation par l’IA est effectuée au nom de l’enseignant qui la demande, et le fournisseur d’IA l’attribue à cet enseignant.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Le service d’IA de Datacurso traite chaque requête en mémoire et ne conserve pas les messages du forum, il n’y a donc rien à y effacer. Les services conservent les compteurs de la limite d’utilisation et les enregistrements techniques de chaque requête sous le pseudonyme de l’utilisateur qui la fait. Leur effacement et leur exportation sont à demander au support de Datacurso en indiquant le pseudonyme. La consommation de chaque requête est enregistrée, sous le même pseudonyme, dans le registre de crédits de la boutique Datacurso pour la facturation, et y est conservée tant que la licence existe. L’effacement et l’exportation de ce registre ne sont pas automatiques par défaut : ils sont à demander au support de Datacurso en indiquant le pseudonyme. Le pseudonyme est le même pour toutes les requêtes d’un utilisateur de ce site, volontairement, car la limite d’utilisation est comptée par personne.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Auteurs des messages précédents de la discussion, qui sont des tiers (camarades et enseignants), envoyés uniquement sous des étiquettes pseudonymisées comme [PARTICIPANT_1], stables au sein d’une même requête.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Texte des messages précédents de la discussion, rédigés par des tiers, envoyé comme contexte de conversation avec les noms des participants remplacés et les adresses de courriel masquées.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un pseudonyme de l’utilisateur au nom duquel la requête à l’IA est effectuée : un jeton propre au site, dérivé d’un secret qui ne quitte jamais le site, jamais l’ID utilisateur Moodle.';
$string['privacy:metadata:local_forum_ai_config'] = 'Stocke les configurations IA par forum.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Liste, séparée par des virgules, des ID de rôles auxquels l’IA peut répondre.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Nombre de minutes d’attente avant l’exécution de la révision différée par IA.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Indique si l’IA est activée pour ce forum.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Indique si l’IA répond au message initial de la discussion.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'ID du forum correspondant à cette configuration.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID de l’utilisateur enregistré comme évaluateur pour les validations automatiques.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Nombre maximal de réponses de l’IA avec question guide autorisées par fil de réponses.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Modèle de réponse généré par l’IA.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Indique si l’IA peut répondre dans les discussions verrouillées de ce forum.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Indique si les réponses IA nécessitent une approbation avant publication.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Date de création de la configuration.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Date de dernière modification de la configuration.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Indique si la révision par IA s’exécute après un délai configurable.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Données stockées par le plugin Forum IA.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID de l’utilisateur ayant approuvé ou rejeté la réponse.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Jeton d’approbation lié à la publication.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Date d’approbation de la réponse.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID de l’utilisateur ayant créé la publication.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID de la discussion liée.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID du forum où la réponse a été générée.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Note proposée par l’IA pour le message évalué.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Message généré par l’intelligence artificielle.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID du message du forum auquel la réponse de l’IA répond.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID du message du forum publié à partir de cette réponse de l’IA.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Statut de la publication (approuvée, en attente ou rejetée).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Sujet du message.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Date de création de l’enregistrement.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Date de mise à jour de l’enregistrement.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Date du dernier rappel envoyé aux approbateurs au sujet de cette réponse (0 si jamais).';
$string['privacy:metadata:local_forum_ai_queue'] = 'File d’attente des demandes de traitement différé par IA.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'Charge JSON contenant le module de cours et le message ou la discussion à traiter.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Indique si la demande en file d’attente a été traitée.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Date de création de la demande en file d’attente.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Date à laquelle la demande en file d’attente doit être traitée.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Type de demande en file d’attente (message ou discussion).';
$string['questionturns'] = 'Réponses de l’IA avec question guide (par fil de réponses)';
$string['questionturns_help'] = 'Choisissez combien de réponses de l’IA dans le même fil de réponses doivent inclure un retour et une question guide. Une fois cette limite atteinte, l’IA continuera avec un retour uniquement. Utilisez 0 pour désactiver les questions guides.';
$string['reject'] = 'Rejeter';
$string['reply_message'] = 'Donner des instructions à l’IA';
$string['replyinlocked'] = 'Répondre dans les discussions verrouillées';
$string['replyinlocked_help'] = 'Choisissez si l’IA doit générer et publier des réponses lorsque la discussion est verrouillée. Si la valeur est Non, l’IA ignore les discussions verrouillées et les réponses en attente ne peuvent pas être approuvées tant que la discussion reste verrouillée.';
$string['replylevel'] = 'Niveau de réponse {$a}';
$string['require_approval'] = 'Examiner la réponse IA';
$string['response_approved'] = 'Réponse IA approuvée et publiée avec succès.';
$string['response_rejected'] = 'Réponse IA rejetée.';
$string['response_update_failed'] = 'La réponse n’a pas pu être mise à jour.';
$string['response_updated'] = 'Réponse mise à jour avec succès.';
$string['reviewtitle'] = 'Examiner la réponse IA';
$string['save'] = 'Enregistrer';
$string['saveapprove'] = 'Enregistrer et approuver';
$string['settings'] = 'Paramètres pour : ';
$string['status'] = 'Statut';
$string['statusapproved'] = 'Approuvé';
$string['statusexpired'] = 'Expiré';
$string['statusfailed'] = 'Échec';
$string['statuspending'] = 'En attente';
$string['statusrejected'] = 'Rejeté';
$string['task_process_ai_queue'] = 'Traiter la file d’attente différée de Forum AI';
$string['task_process_single_forum_discussion'] = 'Traiter un seul forum de discussion pour l\'IA';
$string['task_remind_pending_approvals'] = 'Rappeler les réponses du Forum IA en attente d’approbation';
$string['task_skipped_plugindisabled'] = 'Forum IA est désactivé dans le fournisseur d\'IA Datacurso ; la tâche est ignorée.';
$string['unknownparticipant'] = 'Participant';
$string['usedelay'] = 'Utiliser une révision différée';
$string['usedelay_help'] = 'Si activé, la révision par IA sera exécutée après un délai configurable au lieu d’être exécutée immédiatement.';
$string['username'] = 'Créateur';
$string['viewdetails'] = 'Détails';
$string['yes'] = 'Oui';
