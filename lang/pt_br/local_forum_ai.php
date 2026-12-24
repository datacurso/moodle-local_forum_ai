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

$string['action_failed'] = 'A ação não pôde ser processada.';
$string['actions'] = 'Ações';
$string['ai_response'] = 'Resposta de IA';
$string['ai_response_approved'] = 'Resposta de IA aprovada';
$string['ai_response_expired'] = 'Resposta de IA (expirada)';
$string['ai_response_proposed'] = 'Resposta de IA proposta';
$string['ai_response_rejected'] = 'Resposta de IA rejeitada';
$string['ai_review_button'] = 'Revisar com IA';
$string['aiproposed'] = 'Resposta de IA proposta';
$string['allowedroles'] = 'Funções permitidas para respostas da IA';
$string['allowedroles_help'] = 'Selecione quais funções de usuário a IA pode responder. Se nenhuma for selecionada, a IA não responderá a nenhum usuário.';
$string['alreadysubmitted'] = 'Esta solicitação já foi aprovada, rejeitada ou não existe.';
$string['approve'] = 'Aprovar';
$string['autogradegrader'] = 'Usuário avaliador para aprovações automáticas';
$string['autogradegrader_help'] = 'Selecione o usuário em nome de quem a resposta da IA é publicada, e que é registrado como avaliador, quando ela é aprovada automaticamente. A lista mostra os usuários inscritos neste curso que podem avaliar postagens ou dar nota a este fórum, além do avaliador já salvo aqui caso não esteja mais inscrito.';
$string['backtocourse'] = 'Voltar ao curso';
$string['backtodiscussion'] = 'Voltar à discussão';
$string['backup:includeai'] = 'Incluir dados do fórum de IA nos backups';
$string['cancel'] = 'Cancelar';
$string['col_message'] = 'Mensagem';
$string['course'] = 'Curso';
$string['coursename'] = 'Curso';
$string['created'] = 'Criado';
$string['datacurso_custom'] = 'Fórum de IA Datacurso';
$string['default_reply_message'] = 'Responda com um tom empático e motivador';
$string['default_replyinlocked'] = 'Responder em discussões bloqueadas';
$string['default_replyinlocked_desc'] = 'Se habilitado, a IA gerará e publicará respostas em discussões bloqueadas. Cada fórum pode substituir este valor em suas próprias configurações.';
$string['defaultenableai'] = 'Habilitar IA';
$string['defaultenableai_desc'] = 'Controla a disponibilidade global da IA nos fóruns. Se desabilitada, a IA é desativada em todos os fóruns existentes e não pode ser ativada por fórum até ser reativada globalmente.';
$string['delayminutes'] = 'Tempo de espera (minutos)';
$string['delayminutes_help'] = 'Quantidade de minutos que deve ser aguardada após o aluno enviar antes de executar a revisão com IA.';
$string['discussion'] = 'Discussão';
$string['discussion_label'] = 'Discussão: {$a}';
$string['discussioninfo'] = 'Informações da discussão';
$string['discussionmsg'] = 'Mensagem gerada por IA';
$string['discussionname'] = 'Assunto';
$string['editingtenant'] = 'Você está editando a configuração global do tenant: {$a}';
$string['enabled'] = 'Ativar IA';
$string['enablediainitconversation'] = 'Ativar resposta de IA ao tópico de discussão';
$string['enablediainitconversation_help'] = 'Ativar esta opção permitirá que a IA responda à mensagem inicial que inicia a discussão. Também é recomendável selecionar o papel de Professor no campo a seguir. Se o fórum for avaliável e esta opção estiver desativada, a IA não avaliará a mensagem inicial de cada discussão.';
$string['enablediainitconversation_warning'] = 'Este fórum é avaliável, mas a resposta da IA ao tópico de discussão está desativada: a IA não avaliará a mensagem inicial de cada discussão.';
$string['error_ai_request_limit'] = 'Você atingiu o limite de solicitações de IA ou tem outra solicitação em andamento. Tente novamente mais tarde.';
$string['error_aidisabled'] = 'Os recursos de IA estão desativados no momento pelo administrador do site.';
$string['error_airequest'] = 'Não foi possível carregar a resposta de IA. Tente novamente mais tarde ou entre em contato com o administrador.';
$string['error_allowedrolesrequired'] = 'Selecione pelo menos uma função à qual a IA pode responder.';
$string['error_cannotpublishingroup'] = 'Você não pode publicar esta resposta da IA porque não tem permissão para responder no grupo desta discussão.';
$string['error_discussionlocked'] = 'Esta discussão está bloqueada, portanto a resposta da IA não pode ser publicada. Desbloqueie a discussão e tente novamente.';
$string['error_discussionnotingroup'] = 'Esta resposta da IA pertence a uma discussão de um grupo ao qual você não tem acesso.';
$string['error_forumclosed'] = 'A data de entrega ou a data limite deste fórum já passou, portanto a resposta da IA não pode ser publicada.';
$string['error_graderrequired'] = 'Selecione um avaliador: a aprovação automática publica a resposta da IA em nome deste usuário.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'A postagem que está sendo respondida é uma resposta privada, portanto uma resposta da IA não pode ser publicada.';
$string['error_providerupgraderequired'] = 'O Fórum de IA precisa de uma versão mais recente do provedor de IA da Datacurso (aiprovider_datacurso 1.7.0 ou posterior). Peça ao administrador do site para atualizá-lo.';
$string['error_pseudonymisation_failed'] = 'Não foi possível pseudonimizar os dados para o serviço de IA, portanto nada foi enviado.';
$string['error_responsebusy'] = 'Outra solicitação está gerenciando esta resposta da IA neste momento. Aguarde um instante e tente novamente.';
$string['error_responseexpired'] = 'Esta resposta da IA expirou porque a data de entrega ou a data limite do fórum já passou.';
$string['error_responsenotpending'] = 'Esta resposta já foi aprovada ou rejeitada e não pode mais ser editada.';
$string['error_usernotincourse'] = 'O usuário selecionado não está inscrito neste curso.';
$string['error_usernotingroup'] = 'Você não pode solicitar uma revisão com IA para um usuário fora dos seus grupos.';
$string['evaluatingwithai'] = 'Avaliando com IA...';
$string['eventaireviewrequested'] = 'Revisão com IA solicitada';
$string['eventresponseapproved'] = 'Resposta de IA aprovada';
$string['eventresponserejected'] = 'Resposta de IA rejeitada';
$string['eventresponseupdated'] = 'Resposta de IA editada';
$string['failure_licence_record'] = 'Não foi possível gerar a resposta da IA porque a licença do serviço de IA está ausente ou não é válida.';
$string['failure_notification_fullmessage'] = 'Olá {$a->firstname},

O Fórum IA não conseguiu gerar uma resposta na discussão "{$a->discussion}" do fórum "{$a->forum}" (curso "{$a->course}") porque a licença do serviço de IA está ausente ou não é válida. A postagem não foi respondida pela IA. Peça ao seu administrador que revise a licença.

Histórico: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'Resposta da IA não gerada em "{$a}"';
$string['failure_notification_subject'] = 'O Fórum IA não conseguiu gerar uma resposta';
$string['forum'] = 'Fórum';
$string['forum_ai:approveresponses'] = 'Aprovar ou rejeitar respostas do fórum geradas por IA';
$string['forum_ai:managetenantsettings'] = 'Gerenciar as configurações do Forum AI do tenant';
$string['forum_ai:useaireview'] = 'Utilize a função de revisão por IA para avaliar o fórum';
$string['forumname'] = 'Fórum';
$string['grade'] = 'Classificação';
$string['gradesappliedsuccessfully'] = 'Notas aplicadas com sucesso por IA';
$string['historyresponses'] = 'Histórico de respostas do Fórum de IA';
$string['invalidaction'] = 'A ação especificada é inválida.';
$string['level'] = 'Nível: {$a}';
$string['managedby'] = 'Gerenciado por';
$string['messageprovider:ai_approval_request'] = 'Solicitação de aprovação de IA';
$string['messageprovider:ai_failure'] = 'Não foi possível gerar a resposta da IA';
$string['modal_title'] = 'Detalhes do histórico da discussão';
$string['modal_title_pending'] = 'Detalhes da discussão';
$string['no'] = 'Não';
$string['no_posts'] = 'Nenhuma postagem encontrada nesta discussão.';
$string['nohistory'] = 'Nenhum histórico de respostas de IA aprovadas, rejeitadas ou expiradas.';
$string['noresponses'] = 'Nenhuma resposta pendente de aprovação.';
$string['notenantselected'] = 'Nenhum tenant está selecionado. Use o seletor de tenant para escolher o tenant a configurar. Até lá, os valores exibidos são os padrões do plugin e não podem ser salvos.';
$string['notification_course_label'] = 'Curso';
$string['notification_delayed_fullmessage'] = 'Olá {$a->firstname},

A resposta de IA para a discussão "{$a->discussion}" do fórum "{$a->forum}" do curso "{$a->course}" não pôde ser gerada agora porque o limite de solicitações de IA foi atingido. Ela não foi perdida: será gerada automaticamente depois de {$a->when}. Outras respostas também podem atrasar até lá.';
$string['notification_delayed_smallmessage'] = 'Resposta de IA atrasada até {$a->when} em "{$a->discussion}"';
$string['notification_delayed_subject'] = 'Resposta de IA atrasada pelo limite de solicitações';
$string['notification_fullmessage'] = 'Olá {$a->firstname},

Uma resposta gerada por IA foi criada para a discussão "{$a->discussion}" no fórum "{$a->forum}" (Curso: {$a->course}).

Pré-visualização: {$a->preview}...

Para revisar a mensagem completa e decidir se deve aprová-la ou rejeitá-la, por favor visite:
{$a->reviewurl}';
$string['notification_greeting'] = 'Olá {$a->firstname},';
$string['notification_intro'] = 'Uma resposta automática foi gerada para a discussão "{$a->discussion}" no fórum "{$a->forum}" do curso "{$a->course}".';
$string['notification_preview'] = 'Pré-visualização:';
$string['notification_reminder_fullmessage'] = 'Olá {$a->firstname},

Lembrete: uma resposta gerada por IA ainda aguarda revisão na discussão "{$a->discussion}" do fórum "{$a->forum}" (Curso: {$a->course}).

Pré-visualização: {$a->preview}...

Para revisar a mensagem completa e decidir se deseja aprová-la ou rejeitá-la, acesse:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Lembrete: resposta de IA ainda pendente em "{$a->discussion}"';
$string['notification_reminder_subject'] = 'Lembrete: resposta de IA pendente de aprovação';
$string['notification_review_button'] = 'Revisar resposta';
$string['notification_smallmessage'] = 'Nova resposta de IA pendente em "{$a->discussion}"';
$string['notification_subject'] = 'Aprovação necessária: Resposta de IA';
$string['originalmessage'] = 'Mensagem original';
$string['pendingresponses'] = 'Respostas pendentes do Fórum de IA';
$string['pluginname'] = 'Fórum de IA';
$string['preview'] = 'Mensagem de IA';
$string['privacy:metadata:datacurso_ai'] = 'O conteúdo das postagens do fórum é enviado ao serviço externo de IA da Datacurso para gerar respostas e avaliações.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Nome do autor da postagem, enviado apenas como o rótulo pseudonimizado [STUDENT_NAME] e restaurado na resposta da IA antes de ser armazenado.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Nomes do curso, do fórum e da discussão que contextualizam a solicitação à IA.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'Em uma solicitação de avaliação por IA, o texto das postagens e os títulos das discussões do estudante cuja participação no fórum é avaliada (seu nome substituído por [STUDENT_NAME] e os e-mails mascarados como [EMAIL]). Nenhum ID de usuário ou pseudônimo do estudante e nenhum ID de fórum, discussão ou postagem é enviado.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'Em uma solicitação de avaliação por IA, a configuração de avaliação do fórum inteiro: a nota máxima ou escala e a definição da rubrica ou do guia de avaliação.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Texto da postagem do fórum e título da discussão enviados ao serviço de IA. Os nomes do autor e dos participantes do tópico são substituídos por seus rótulos e os e-mails são mascarados como [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'O plugin do provedor de IA (aiprovider_datacurso) adiciona a cada solicitação o identificador do site, a URL do site e o pseudônimo e o idioma do usuário em cujo nome ela é feita; nessas solicitações do fórum ele não envia o fuso horário; consulte a declaração de privacidade desse plugin.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Uma solicitação de avaliação por IA é feita em nome do professor que a solicita, e o provedor de IA a atribui a esse professor.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'O serviço de IA da Datacurso processa cada solicitação em memória e não guarda as publicações do fórum, então não há nada deles para apagar lá. Os serviços guardam os contadores do limite de uso e os registros técnicos de cada solicitação com o pseudônimo do usuário que a faz. A exclusão e a exportação deles são solicitadas ao suporte da Datacurso, informando o pseudônimo. O consumo de cada solicitação é registrado, com o mesmo pseudônimo, no livro de créditos da loja da Datacurso para a cobrança, e é mantido enquanto a licença existir. A exclusão e a exportação desse livro não são automáticas por padrão: são solicitadas ao suporte da Datacurso, informando o pseudônimo. O pseudônimo é o mesmo em todas as solicitações de um usuário deste site de propósito, porque o limite de uso é contado por pessoa.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Autores das postagens anteriores da discussão, que são terceiros (colegas e professores), enviados apenas como rótulos pseudonimizados como [PARTICIPANT_1], estáveis dentro de uma mesma solicitação.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Texto das postagens anteriores da discussão, escritas por terceiros, enviado como contexto da conversa com os nomes dos participantes substituídos e os e-mails mascarados.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Um pseudônimo do usuário em cujo nome a solicitação à IA é feita: um token próprio do site, derivado com um segredo que nunca sai do site, nunca o ID de usuário do Moodle.';
$string['privacy:metadata:local_forum_ai_config'] = 'Armazena configurações de IA por fórum.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Lista separada por vírgulas dos IDs de papéis aos quais a IA pode responder.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Quantidade de minutos de espera antes de executar a revisão adiada com IA.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Indica se a IA está habilitada para este fórum.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Indica se a IA responde à mensagem inicial da discussão.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'ID do fórum ao qual esta configuração pertence.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID do usuário registrado como avaliador nas aprovações automáticas.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Número máximo de respostas da IA com pergunta orientadora permitidas por tópico de respostas.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Modelo de resposta gerado pela IA.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Indica se a IA pode responder em discussões bloqueadas neste fórum.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Indica se as respostas de IA requerem aprovação antes de serem publicadas.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Data de criação da configuração.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Data da última modificação da configuração.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Indica se a revisão com IA é executada após um tempo de espera configurável.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Dados armazenados pelo plugin Fórum de IA.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID do usuário que aprovou ou rejeitou a resposta.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Token de aprovação vinculado à publicação.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Data em que a resposta foi aprovada.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID do usuário que criou a publicação.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID da discussão relacionada.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID do fórum onde a resposta foi gerada.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Nota proposta pela IA para a postagem avaliada.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Mensagem gerada pela inteligência artificial.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID da postagem do fórum à qual a resposta da IA responde.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID da postagem do fórum publicada a partir desta resposta da IA.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Status da publicação (aprovada, pendente ou rejeitada).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Assunto ou tema da mensagem.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Data em que o registro foi criado.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Data em que o registro foi atualizado.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Data do último lembrete enviado aos aprovadores sobre esta resposta (0 se nunca).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Fila de solicitações adiadas de processamento com IA.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'Carga JSON com o módulo do curso e a postagem ou discussão a processar.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Indica se a solicitação na fila já foi processada.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Data em que a solicitação na fila foi criada.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Data em que a solicitação na fila deve ser processada.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Tipo de solicitação na fila (postagem ou discussão).';
$string['questionturns'] = 'Respostas da IA com pergunta orientadora (por sequência de respostas)';
$string['questionturns_help'] = 'Escolha quantas respostas da IA na mesma sequência de respostas devem incluir feedback e uma pergunta orientadora. Ao atingir esse limite, a IA continuará apenas com feedback. Use 0 para desativar as perguntas orientadoras.';
$string['reject'] = 'Rejeitar';
$string['reply_message'] = 'Dê instruções à IA';
$string['replyinlocked'] = 'Responder em discussões bloqueadas';
$string['replyinlocked_help'] = 'Escolha se a IA deve gerar e publicar respostas quando a discussão estiver bloqueada. Se definido como Não, a IA ignora discussões bloqueadas e as respostas pendentes não podem ser aprovadas enquanto a discussão permanecer bloqueada.';
$string['replylevel'] = 'Nível de resposta {$a}';
$string['require_approval'] = 'Revisar resposta de IA';
$string['response_approved'] = 'Resposta de IA aprovada e publicada com sucesso.';
$string['response_rejected'] = 'Resposta de IA rejeitada.';
$string['response_update_failed'] = 'Não foi possível atualizar a resposta.';
$string['response_updated'] = 'Resposta atualizada com sucesso.';
$string['reviewtitle'] = 'Revisar resposta de IA';
$string['save'] = 'Salvar';
$string['saveapprove'] = 'Salvar e aprovar';
$string['settings'] = 'Configurações para: ';
$string['status'] = 'Status';
$string['statusapproved'] = 'Aprovado';
$string['statusexpired'] = 'Expirado';
$string['statusfailed'] = 'Falhou';
$string['statuspending'] = 'Pendente';
$string['statusrejected'] = 'Rejeitado';
$string['task_process_ai_queue'] = 'Processar fila adiada do Forum AI';
$string['task_process_single_forum_discussion'] = 'Processar um único fórum de discussão para IA';
$string['task_remind_pending_approvals'] = 'Lembrar respostas do Fórum IA pendentes de aprovação';
$string['task_skipped_plugindisabled'] = 'O Fórum de IA está desativado no provedor de IA Datacurso; a tarefa foi ignorada.';
$string['unknownparticipant'] = 'Participante';
$string['usedelay'] = 'Usar revisão atrasada';
$string['usedelay_help'] = 'Se ativado, a revisão com IA será executada após um tempo de espera configurável, em vez de ser executada imediatamente.';
$string['username'] = 'Criador';
$string['viewdetails'] = 'Detalhes';
$string['yes'] = 'Sim';
