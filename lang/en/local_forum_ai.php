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

$string['action_failed'] = 'Action could not be processed.';
$string['actions'] = 'Actions';
$string['ai_response'] = 'AI Response';
$string['ai_response_approved'] = 'AI Response Approved';
$string['ai_response_expired'] = 'AI Response (expired)';
$string['ai_response_proposed'] = 'Proposed AI Response';
$string['ai_response_rejected'] = 'AI Response Rejected';
$string['ai_review_button'] = 'Review with AI';
$string['aiproposed'] = 'Proposed AI Response';
$string['allowedroles'] = 'Allowed roles for AI responses';
$string['allowedroles_help'] = 'Select which user roles the AI is allowed to respond to. If none are selected, the AI will not respond to any users.';
$string['alreadysubmitted'] = 'This request has already been approved, rejected, or does not exist.';
$string['approve'] = 'Approve';
$string['autogradegrader'] = 'Recorded grader for auto approvals';
$string['autogradegrader_help'] = 'Select the user on whose behalf the AI response is published, and who is recorded as the grader, when it is approved automatically. The list shows the users enrolled in this course who can rate posts or grade this forum, plus the grader already saved here if they are no longer enrolled.';
$string['backtocourse'] = 'Back to course';
$string['backtodiscussion'] = 'Back to discussion';
$string['backup:includeai'] = 'Include AI forum data in backups';
$string['cancel'] = 'Cancel';
$string['col_message'] = 'Message';
$string['course'] = 'Course';
$string['coursename'] = 'Course';
$string['created'] = 'Created';
$string['datacurso_custom'] = 'Datacurso Forum AI';
$string['default_reply_message'] = 'Reply with an empathetic and motivational tone';
$string['default_replyinlocked'] = 'Reply in locked discussions';
$string['default_replyinlocked_desc'] = 'If enabled, the AI will generate and publish responses in locked discussions. Each forum can override this value in its own settings.';
$string['defaultenableai'] = 'Enable AI';
$string['defaultenableai_desc'] = 'Controls global AI availability for forums. If disabled, AI is turned off for all existing forums and cannot be enabled per forum until it is enabled again globally.';
$string['delayminutes'] = 'Delay time (minutes)';
$string['delayminutes_help'] = 'Number of minutes to wait after the student posts before executing the AI review.';
$string['discussion'] = 'Discussion';
$string['discussion_label'] = 'Discussion: {$a}';
$string['discussioninfo'] = 'Discussion information';
$string['discussionmsg'] = 'AI-generated message';
$string['discussionname'] = 'Subject';
$string['editingtenant'] = 'You are editing the global configuration of the tenant: {$a}';
$string['enabled'] = 'Enable AI';
$string['enablediainitconversation'] = 'Enable AI response to the discussion topic';
$string['enablediainitconversation_help'] = 'Enabling this option will allow the AI ​​to respond to the initial message that starts the discussion. It is also recommended to select the Teacher role in the following field. If the forum is graded and this option is off, the AI does not grade the opening post of each discussion.';
$string['enablediainitconversation_warning'] = 'This forum is graded but the AI response to the discussion topic is off: the AI will not grade the opening post of each discussion.';
$string['error_ai_request_limit'] = 'You have reached the limit of AI requests, or another request of yours is still running. Please try again later.';
$string['error_aidisabled'] = 'AI features are currently disabled by the site administrator.';
$string['error_airequest'] = 'The AI response could not be loaded. Please try again later or contact your administrator.';
$string['error_allowedrolesrequired'] = 'Select at least one role the AI may respond to.';
$string['error_cannotpublishingroup'] = 'You cannot publish this AI response because you are not allowed to reply in the group of this discussion.';
$string['error_discussionlocked'] = 'This discussion is locked, so the AI response cannot be published. Unlock the discussion and try again.';
$string['error_discussionnotingroup'] = 'This AI response belongs to a discussion of a group you do not have access to.';
$string['error_forumclosed'] = 'The due date or the cut-off date of this forum has passed, so the AI response cannot be published.';
$string['error_graderrequired'] = 'Select a grader: automatic approval publishes the AI response on behalf of this user.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'The post being replied to is a private reply, so an AI response cannot be published.';
$string['error_providerupgraderequired'] = 'Forum AI needs a newer version of the Datacurso AI provider (aiprovider_datacurso 1.7.0 or later). Ask the site administrator to upgrade it.';
$string['error_pseudonymisation_failed'] = 'The data for the AI service could not be pseudonymised, so nothing was sent.';
$string['error_responsebusy'] = 'Another request is managing this AI response right now. Wait a moment and try again.';
$string['error_responseexpired'] = 'This AI response has expired because the due date or the cut-off date of the forum has passed.';
$string['error_responsenotpending'] = 'This response has already been approved or rejected and can no longer be edited.';
$string['error_usernotincourse'] = 'The selected user is not enrolled in this course.';
$string['error_usernotingroup'] = 'You cannot request an AI review for a user outside your groups.';
$string['evaluatingwithai'] = 'Evaluating with AI...';
$string['eventaireviewrequested'] = 'AI review requested';
$string['eventresponseapproved'] = 'AI response approved';
$string['eventresponserejected'] = 'AI response rejected';
$string['eventresponseupdated'] = 'AI response edited';
$string['failure_licence_record'] = 'The AI response could not be generated because the AI service licence is missing or not valid.';
$string['failure_notification_fullmessage'] = 'Hello {$a->firstname},

Forum AI could not generate a response in the discussion "{$a->discussion}" of the forum "{$a->forum}" (course "{$a->course}") because the AI service licence is missing or not valid. The post was not answered by the AI. Please ask your administrator to review the licence.

History: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'AI response not generated in "{$a}"';
$string['failure_notification_subject'] = 'Forum AI could not generate a response';
$string['forum'] = 'Forum';
$string['forum_ai:approveresponses'] = 'Approve or reject AI-generated forum responses';
$string['forum_ai:managetenantsettings'] = 'Manage tenant settings for Forum AI';
$string['forum_ai:useaireview'] = 'Use AI review functionality for forum grading';
$string['forumname'] = 'Forum';
$string['grade'] = 'Grade';
$string['gradesappliedsuccessfully'] = 'Grades applied successfully by AI';
$string['historyresponses'] = 'Forum AI Response History';
$string['invalidaction'] = 'The specified action is invalid.';
$string['level'] = 'Level: {$a}';
$string['managedby'] = 'Managed by';
$string['messageprovider:ai_approval_request'] = 'AI Approval Request';
$string['messageprovider:ai_failure'] = 'AI response could not be generated';
$string['modal_title'] = 'Discussion History Details';
$string['modal_title_pending'] = 'Discussion Details';
$string['no'] = 'No';
$string['no_posts'] = 'No posts found in this discussion.';
$string['nohistory'] = 'No approved, rejected or expired AI responses found.';
$string['noresponses'] = 'No pending responses for approval.';
$string['notenantselected'] = 'No tenant is selected. Use the tenant switcher to choose the tenant to configure. Until then the values shown are the plugin defaults and they cannot be saved.';
$string['notification_course_label'] = 'Course';
$string['notification_delayed_fullmessage'] = 'Hello {$a->firstname},

The AI reply for the discussion "{$a->discussion}" in the forum "{$a->forum}" of the course "{$a->course}" could not be generated now because the AI request limit was reached. It was not lost: it will be generated automatically after {$a->when}. Other replies can also be delayed until then.';
$string['notification_delayed_smallmessage'] = 'AI reply delayed until {$a->when} in "{$a->discussion}"';
$string['notification_delayed_subject'] = 'AI reply delayed by the request limit';
$string['notification_fullmessage'] = 'Hello {$a->firstname},

An AI-generated response has been created for the discussion "{$a->discussion}" in the forum "{$a->forum}" (Course: {$a->course}).

Preview: {$a->preview}...

To review the complete message and decide whether to approve or reject it, please visit:
{$a->reviewurl}';
$string['notification_greeting'] = 'Hello {$a->firstname},';
$string['notification_intro'] = 'An automatic response has been generated for the discussion "{$a->discussion}" in the forum "{$a->forum}" of the course "{$a->course}".';
$string['notification_preview'] = 'Preview:';
$string['notification_reminder_fullmessage'] = 'Hello {$a->firstname},

Reminder: an AI-generated response is still waiting for review for the discussion "{$a->discussion}" in the forum "{$a->forum}" (Course: {$a->course}).

Preview: {$a->preview}...

To review the complete message and decide whether to approve or reject it, please visit:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Reminder: AI response still pending in "{$a->discussion}"';
$string['notification_reminder_subject'] = 'Reminder: AI response pending approval';
$string['notification_review_button'] = 'Review Response';
$string['notification_smallmessage'] = 'New pending AI response in "{$a->discussion}"';
$string['notification_subject'] = 'Approval Required: AI Response';
$string['originalmessage'] = 'Original message';
$string['pendingresponses'] = 'Pending Forum AI Responses';
$string['pluginname'] = 'Forum AI';
$string['preview'] = 'AI Message';
$string['privacy:metadata:datacurso_ai'] = 'Forum post content is sent to the external Datacurso AI service to generate replies and evaluations.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Name of the post author, sent only as the pseudonymised label [STUDENT_NAME] and restored in the AI reply before it is stored.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Course, forum and discussion names that contextualize the AI request.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'In an AI grading request, the text of the posts and the titles of the discussions of the student whose forum participation is evaluated (their name replaced by [STUDENT_NAME] and e-mail addresses masked as [EMAIL]). No user ID or pseudonym of the student and no forum, discussion or post ID is sent.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'In an AI grading request, the whole-forum grading setting: the maximum grade or scale and the rubric or marking guide definition.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Text of the forum post and the discussion title sent to the AI service. The names of the author and of the thread participants are replaced by their labels and e-mail addresses are masked as [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'The AI provider plugin (aiprovider_datacurso) adds to every request the site identifier, the site URL and the pseudonym and the language of the user on whose behalf it is made; it does not send the timezone on these forum requests; see the privacy declaration of that plugin.';
$string['privacy:metadata:datacurso_ai:requester'] = 'An AI grading request is made on behalf of the teacher who requests it, and the AI provider attributes it to that teacher.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'The Datacurso AI service processes each request in memory and does not store the forum posts, so there is nothing of them to erase there. The services keep the usage limit counters and the technical records of each request under the pseudonym of the user who makes it. Erasing and exporting them is requested from Datacurso support, quoting the pseudonym. The consumption of each request is recorded, under the same pseudonym, in the credit ledger of the Datacurso shop for billing, and is kept while the license exists. Erasing and exporting that ledger is not automatic by default: it is requested from Datacurso support, quoting the pseudonym. The pseudonym is the same for every request of a user on this site on purpose, because the usage limit is counted per person.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Authors of the previous posts of the discussion, who are third parties (classmates and teachers), sent only as pseudonymised labels such as [PARTICIPANT_1] that are stable within one request.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Text of the previous posts of the discussion, written by third parties, sent as conversation context with participant names replaced and e-mail addresses masked.';
$string['privacy:metadata:datacurso_ai:userid'] = 'A pseudonym of the user on whose behalf the AI request is made: a site-scoped token derived with a secret that never leaves the site, never the Moodle user ID.';
$string['privacy:metadata:local_forum_ai_config'] = 'Stores AI configurations per forum.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Comma-separated list of role IDs the AI is allowed to reply to.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Number of minutes to wait before the delayed AI review runs.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Indicates whether AI is enabled for this forum.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Indicates whether the AI replies to the initial discussion post.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'The ID of the forum this configuration belongs to.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID of the user recorded as grader for automatic approvals.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Maximum number of AI replies with guiding questions allowed per reply thread.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Reply template generated by the AI.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Indicates whether the AI may reply in locked discussions in this forum.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Indicates whether AI responses require approval before being published.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Date when the configuration was created.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Date when the configuration was last modified.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Indicates whether the AI review runs after a configurable delay.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Data stored by the Forum AI plugin.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID of the user who approved or rejected the response.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Approval token linked to the post.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Date when the response was approved.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID of the user who created the post.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID of the related discussion.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID of the forum where the response was generated.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Grade proposed by the AI for the evaluated post.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Message generated by artificial intelligence.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID of the forum post the AI response replies to.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID of the forum post published from this AI response.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Post status (approved, pending, or rejected).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Subject or topic of the message.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Date when the record was created.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Date when the record was updated.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Date of the last reminder sent to the approvers about this response (0 if never).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Queue of delayed AI processing requests.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'JSON payload with the course module and the post or discussion to process.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Whether the queued request has been processed.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Date when the queued request was created.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Date when the queued request is due to be processed.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Type of queued request (post or discussion).';
$string['questionturns'] = 'AI replies with guiding question (per thread)';
$string['questionturns_help'] = 'Choose how many AI responses in the same reply thread should include both feedback and a guiding question. After reaching this limit, AI will continue with feedback only. Use 0 to disable guiding questions.';
$string['reject'] = 'Reject';
$string['reply_message'] = 'Give instructions to the AI';
$string['replyinlocked'] = 'Reply in locked discussions';
$string['replyinlocked_help'] = 'Choose whether the AI should generate and publish responses when the discussion is locked. If set to No, the AI skips locked discussions and pending responses cannot be approved while the discussion remains locked.';
$string['replylevel'] = 'Reply level {$a}';
$string['require_approval'] = 'Review AI Response';
$string['response_approved'] = 'AI response approved and published successfully.';
$string['response_rejected'] = 'AI response rejected.';
$string['response_update_failed'] = 'Failed to update response.';
$string['response_updated'] = 'Response updated successfully.';
$string['reviewtitle'] = 'Review AI Response';
$string['save'] = 'Save';
$string['saveapprove'] = 'Save and Approve';
$string['settings'] = 'Settings for: ';
$string['status'] = 'Status';
$string['statusapproved'] = 'Approved';
$string['statusexpired'] = 'Expired';
$string['statusfailed'] = 'Failed';
$string['statuspending'] = 'Pending';
$string['statusrejected'] = 'Rejected';
$string['task_process_ai_queue'] = 'Process delayed Forum AI queue';
$string['task_process_single_forum_discussion'] = 'Process single forum discussion for AI';
$string['task_remind_pending_approvals'] = 'Remind about Forum AI responses pending approval';
$string['task_skipped_plugindisabled'] = 'Forum AI is disabled in the Datacurso AI provider; the task is skipped.';
$string['unknownparticipant'] = 'Participant';
$string['usedelay'] = 'Use delayed review';
$string['usedelay_help'] = 'If enabled, AI review will be executed after a configurable delay instead of immediately.';
$string['username'] = 'Creator';
$string['viewdetails'] = 'Details';
$string['yes'] = 'Yes';
