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

$string['action_failed'] = 'Tindakan tidak dapat diproses.';
$string['actions'] = 'Tindakan';
$string['ai_response'] = 'Respon AI';
$string['ai_response_approved'] = 'Respon AI Disetujui';
$string['ai_response_expired'] = 'Respon AI (kedaluwarsa)';
$string['ai_response_proposed'] = 'Respon AI yang Diajukan';
$string['ai_response_rejected'] = 'Respon AI Ditolak';
$string['ai_review_button'] = 'Tinjau dengan AI';
$string['aiproposed'] = 'Respon AI yang Diajukan';
$string['allowedroles'] = 'Peran yang diizinkan untuk respons AI';
$string['allowedroles_help'] = 'Pilih peran pengguna yang dapat menerima respons dari AI. Jika tidak ada yang dipilih, AI tidak akan merespons pengguna mana pun.';
$string['alreadysubmitted'] = 'Permintaan ini sudah disetujui, ditolak, atau tidak ada.';
$string['approve'] = 'Setujui';
$string['autogradegrader'] = 'Pengguna penilai untuk persetujuan otomatis';
$string['autogradegrader_help'] = 'Pilih pengguna yang atas namanya balasan AI dipublikasikan, dan yang terdaftar sebagai penilai, ketika balasan tersebut disetujui secara otomatis. Daftar ini menampilkan pengguna yang terdaftar di kursus ini yang dapat memberi peringkat pada postingan atau menilai forum ini, serta penilai yang sudah tersimpan di sini jika ia tidak lagi terdaftar.';
$string['backtocourse'] = 'Kembali ke kursus';
$string['backtodiscussion'] = 'Kembali ke diskusi';
$string['backup:includeai'] = 'Sertakan data forum AI dalam cadangan';
$string['cancel'] = 'Batal';
$string['col_message'] = 'Pesan';
$string['course'] = 'Kursus';
$string['coursename'] = 'Kursus';
$string['created'] = 'Dibuat';
$string['datacurso_custom'] = 'Forum AI Datacurso';
$string['default_reply_message'] = 'Balas dengan nada empatik dan memotivasi';
$string['default_replyinlocked'] = 'Balas di diskusi yang terkunci';
$string['default_replyinlocked_desc'] = 'Jika diaktifkan, AI akan menghasilkan dan memublikasikan respon di diskusi yang terkunci. Setiap forum dapat mengganti nilai ini di pengaturannya sendiri.';
$string['defaultenableai'] = 'Aktifkan AI';
$string['defaultenableai_desc'] = 'Mengontrol ketersediaan AI secara global untuk forum. Jika dinonaktifkan, AI dimatikan untuk semua forum yang sudah ada dan tidak dapat diaktifkan per forum sampai diaktifkan kembali secara global.';
$string['delayminutes'] = 'Waktu tunggu (menit)';
$string['delayminutes_help'] = 'Jumlah menit yang harus ditunggu setelah siswa mengirimkan sebelum menjalankan peninjauan AI.';
$string['discussion'] = 'Diskusi';
$string['discussion_label'] = 'Diskusi: {$a}';
$string['discussioninfo'] = 'Informasi diskusi';
$string['discussionmsg'] = 'Pesan yang dihasilkan AI';
$string['discussionname'] = 'Subjek';
$string['editingtenant'] = 'Anda sedang mengedit konfigurasi global tenant: {$a}';
$string['enabled'] = 'Aktifkan AI';
$string['enablediainitconversation'] = 'Aktifkan respons AI terhadap topik diskusi';
$string['enablediainitconversation_help'] = 'Mengaktifkan opsi ini akan memungkinkan AI merespons pesan awal yang memulai diskusi. Disarankan juga untuk memilih peran Guru pada kolom berikutnya. Jika forum dapat dinilai dan opsi ini dinonaktifkan, AI tidak akan menilai pesan awal setiap diskusi.';
$string['enablediainitconversation_warning'] = 'Forum ini dapat dinilai, tetapi respons AI terhadap topik diskusi dinonaktifkan: AI tidak akan menilai pesan awal setiap diskusi.';
$string['error_ai_request_limit'] = 'Anda telah mencapai batas permintaan AI, atau permintaan Anda yang lain masih berjalan. Silakan coba lagi nanti.';
$string['error_aidisabled'] = 'Fitur AI saat ini dinonaktifkan oleh administrator situs.';
$string['error_airequest'] = 'Respon AI tidak dapat dimuat. Silakan coba lagi nanti atau hubungi administrator Anda.';
$string['error_allowedrolesrequired'] = 'Pilih setidaknya satu peran yang dapat dibalas oleh AI.';
$string['error_cannotpublishingroup'] = 'Anda tidak dapat mempublikasikan respon AI ini karena Anda tidak diizinkan membalas di grup diskusi ini.';
$string['error_discussionlocked'] = 'Diskusi ini terkunci, sehingga respon AI tidak dapat dipublikasikan. Buka kunci diskusi lalu coba lagi.';
$string['error_discussionnotingroup'] = 'Respon AI ini termasuk dalam diskusi dari grup yang tidak dapat Anda akses.';
$string['error_forumclosed'] = 'Tanggal tenggat atau tanggal batas akhir forum ini sudah lewat, sehingga respon AI tidak dapat dipublikasikan.';
$string['error_graderrequired'] = 'Pilih penilai: persetujuan otomatis menerbitkan respons AI atas nama pengguna ini.';
$string['error_invalidgrade'] = 'The AI grade could not be resolved to a valid forum grade.';
$string['error_privatereply'] = 'Posting yang dibalas adalah balasan pribadi, sehingga respon AI tidak dapat dipublikasikan.';
$string['error_providerupgraderequired'] = 'Forum AI memerlukan versi penyedia AI Datacurso yang lebih baru (aiprovider_datacurso 1.7.0 atau lebih baru). Minta administrator situs untuk memperbaruinya.';
$string['error_pseudonymisation_failed'] = 'Data untuk layanan AI tidak dapat dipseudonimkan, sehingga tidak ada yang dikirim.';
$string['error_responsebusy'] = 'Permintaan lain sedang mengelola respon AI ini. Tunggu sebentar lalu coba lagi.';
$string['error_responseexpired'] = 'Respon AI ini telah kedaluwarsa karena tanggal tenggat atau tanggal batas akhir forum sudah lewat.';
$string['error_responsenotpending'] = 'Respon ini sudah disetujui atau ditolak dan tidak dapat diedit lagi.';
$string['error_usernotincourse'] = 'Pengguna yang dipilih tidak terdaftar di kursus ini.';
$string['error_usernotingroup'] = 'Anda tidak dapat meminta tinjauan AI untuk pengguna di luar grup Anda.';
$string['evaluatingwithai'] = 'Sedang mengevaluasi dengan AI...';
$string['eventaireviewrequested'] = 'Tinjauan AI diminta';
$string['eventresponseapproved'] = 'Respon AI disetujui';
$string['eventresponserejected'] = 'Respon AI ditolak';
$string['eventresponseupdated'] = 'Respon AI diedit';
$string['failure_licence_record'] = 'Respons AI tidak dapat dibuat karena lisensi layanan AI tidak ada atau tidak valid.';
$string['failure_notification_fullmessage'] = 'Halo {$a->firstname},

Forum AI tidak dapat membuat respons di diskusi "{$a->discussion}" pada forum "{$a->forum}" (kursus "{$a->course}") karena lisensi layanan AI tidak ada atau tidak valid. Kiriman tersebut tidak dibalas oleh AI. Mintalah administrator Anda untuk memeriksa lisensi.

Riwayat: {$a->historyurl}';
$string['failure_notification_smallmessage'] = 'Respons AI tidak dibuat di "{$a}"';
$string['failure_notification_subject'] = 'Forum AI tidak dapat membuat respons';
$string['forum'] = 'Forum';
$string['forum_ai:approveresponses'] = 'Setujui atau tolak respons forum yang dihasilkan oleh AI';
$string['forum_ai:managetenantsettings'] = 'Kelola pengaturan Forum AI tenant';
$string['forum_ai:useaireview'] = 'Gunakan fitur peninjauan AI untuk menilai forum';
$string['forumname'] = 'Forum';
$string['grade'] = 'Nilai';
$string['gradesappliedsuccessfully'] = 'Nilai berhasil diterapkan oleh AI';
$string['historyresponses'] = 'Riwayat Respon Forum AI';
$string['invalidaction'] = 'Tindakan yang ditentukan tidak valid.';
$string['level'] = 'Tingkat: {$a}';
$string['managedby'] = 'Dikelola oleh';
$string['messageprovider:ai_approval_request'] = 'Permintaan Persetujuan AI';
$string['messageprovider:ai_failure'] = 'Respons AI tidak dapat dibuat';
$string['modal_title'] = 'Detail Riwayat Diskusi';
$string['modal_title_pending'] = 'Detail Diskusi';
$string['no'] = 'Tidak';
$string['no_posts'] = 'Tidak ada posting dalam diskusi ini.';
$string['nohistory'] = 'Tidak ada riwayat respon AI yang disetujui, ditolak, atau kedaluwarsa.';
$string['noresponses'] = 'Tidak ada respon yang menunggu persetujuan.';
$string['notenantselected'] = 'Tidak ada tenant yang dipilih. Gunakan pemilih tenant untuk memilih tenant yang akan dikonfigurasi. Sampai saat itu, nilai yang ditampilkan adalah nilai bawaan plugin dan tidak dapat disimpan.';
$string['notification_course_label'] = 'Kursus';
$string['notification_delayed_fullmessage'] = 'Halo {$a->firstname},

Balasan AI untuk diskusi "{$a->discussion}" di forum "{$a->forum}" pada kursus "{$a->course}" belum dapat dibuat karena batas permintaan AI tercapai. Balasan tidak hilang: akan dibuat otomatis setelah {$a->when}. Balasan lain juga dapat tertunda hingga saat itu.';
$string['notification_delayed_smallmessage'] = 'Balasan AI tertunda hingga {$a->when} di "{$a->discussion}"';
$string['notification_delayed_subject'] = 'Balasan AI tertunda oleh batas permintaan';
$string['notification_fullmessage'] = 'Halo {$a->firstname},

Jawaban yang dihasilkan AI telah dibuat untuk diskusi "{$a->discussion}" di forum "{$a->forum}" (Kursus: {$a->course}).

Pratinjau: {$a->preview}...

Untuk meninjau pesan lengkap dan memutuskan apakah akan menyetujuinya atau menolaknya, silakan kunjungi:
{$a->reviewurl}';
$string['notification_greeting'] = 'Halo {$a->firstname},';
$string['notification_intro'] = 'Respon otomatis telah dihasilkan untuk diskusi "{$a->discussion}" di forum "{$a->forum}" dalam kursus "{$a->course}".';
$string['notification_preview'] = 'Pratinjau:';
$string['notification_reminder_fullmessage'] = 'Halo {$a->firstname},

Pengingat: sebuah respons yang dibuat oleh AI masih menunggu peninjauan untuk diskusi "{$a->discussion}" di forum "{$a->forum}" (Kursus: {$a->course}).

Pratinjau: {$a->preview}...

Untuk meninjau pesan lengkap dan memutuskan apakah akan menyetujui atau menolaknya, silakan kunjungi:
{$a->reviewurl}';
$string['notification_reminder_smallmessage'] = 'Pengingat: respons AI masih tertunda di "{$a->discussion}"';
$string['notification_reminder_subject'] = 'Pengingat: respons AI menunggu persetujuan';
$string['notification_review_button'] = 'Tinjau Respon';
$string['notification_smallmessage'] = 'Respon AI baru menunggu di "{$a->discussion}"';
$string['notification_subject'] = 'Persetujuan Diperlukan: Respon AI';
$string['originalmessage'] = 'Pesan asli';
$string['pendingresponses'] = 'Respon Forum AI Menunggu';
$string['pluginname'] = 'Forum AI';
$string['preview'] = 'Pesan AI';
$string['privacy:metadata:datacurso_ai'] = 'Konten posting forum dikirim ke layanan AI eksternal Datacurso untuk menghasilkan respon dan penilaian.';
$string['privacy:metadata:datacurso_ai:author_name'] = 'Nama penulis posting, hanya dikirim sebagai label pseudonim [STUDENT_NAME] dan dikembalikan dalam balasan AI sebelum disimpan.';
$string['privacy:metadata:datacurso_ai:course_activity'] = 'Nama kursus, forum, dan diskusi yang menjadi konteks permintaan AI.';
$string['privacy:metadata:datacurso_ai:evaluated_participation'] = 'Dalam permintaan penilaian AI, teks posting dan judul diskusi siswa yang partisipasi forumnya dinilai (namanya diganti dengan [STUDENT_NAME] dan alamat email disamarkan sebagai [EMAIL]). Tidak ada ID pengguna atau pseudonim siswa, maupun ID forum, diskusi, atau posting yang dikirim.';
$string['privacy:metadata:datacurso_ai:grading_configuration'] = 'Dalam permintaan penilaian AI, pengaturan penilaian seluruh forum: nilai maksimum atau skala dan definisi rubrik atau panduan penilaian.';
$string['privacy:metadata:datacurso_ai:post_content'] = 'Teks posting forum dan judul diskusi yang dikirim ke layanan AI. Nama penulis dan peserta utas diganti dengan labelnya dan alamat email disamarkan sebagai [EMAIL].';
$string['privacy:metadata:datacurso_ai:provider_fields'] = 'Plugin penyedia AI (aiprovider_datacurso) menambahkan ke setiap permintaan pengenal situs, URL situs, serta pseudonim dan bahasa pengguna yang atas namanya permintaan dibuat; zona waktu tidak dikirim pada permintaan forum ini; lihat pernyataan privasi plugin tersebut.';
$string['privacy:metadata:datacurso_ai:requester'] = 'Permintaan penilaian AI dibuat atas nama pengajar yang memintanya, dan penyedia AI mengaitkannya dengan pengajar tersebut.';
$string['privacy:metadata:datacurso_ai:service_retention'] = 'Layanan AI Datacurso memproses setiap permintaan di memori dan tidak menyimpan kiriman forum, jadi tidak ada yang perlu dihapus di sana. Layanan menyimpan penghitung batas penggunaan dan catatan teknis setiap permintaan dengan pseudonim pengguna yang membuatnya. Penghapusan dan ekspornya diminta kepada dukungan Datacurso dengan menyebutkan pseudonimnya. Konsumsi setiap permintaan dicatat, dengan pseudonim yang sama, dalam buku kredit toko Datacurso untuk penagihan, dan disimpan selama lisensi masih ada. Penghapusan dan ekspor buku kredit itu secara default tidak otomatis: diminta kepada dukungan Datacurso dengan menyebutkan pseudonimnya. Pseudonim sengaja sama untuk setiap permintaan seorang pengguna di situs ini, karena batas penggunaan dihitung per orang.';
$string['privacy:metadata:datacurso_ai:thread_authors'] = 'Penulis posting sebelumnya dalam diskusi, yang merupakan pihak ketiga (teman sekelas dan pengajar), hanya dikirim sebagai label pseudonim seperti [PARTICIPANT_1] yang tetap sama dalam satu permintaan.';
$string['privacy:metadata:datacurso_ai:thread_history'] = 'Teks posting sebelumnya dalam diskusi, yang ditulis oleh pihak ketiga, dikirim sebagai konteks percakapan dengan nama peserta diganti dan alamat email disamarkan.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Pseudonim pengguna yang atas namanya permintaan AI dibuat: token khusus situs yang diturunkan dengan rahasia yang tidak pernah keluar dari situs, bukan ID pengguna Moodle.';
$string['privacy:metadata:local_forum_ai_config'] = 'Menyimpan konfigurasi AI per forum.';
$string['privacy:metadata:local_forum_ai_config:allowedroles'] = 'Daftar ID peran yang dipisahkan koma yang boleh dibalas oleh AI.';
$string['privacy:metadata:local_forum_ai_config:delayminutes'] = 'Jumlah menit menunggu sebelum peninjauan AI tertunda dijalankan.';
$string['privacy:metadata:local_forum_ai_config:enabled'] = 'Menunjukkan apakah AI diaktifkan untuk forum ini.';
$string['privacy:metadata:local_forum_ai_config:enablediainitconversation'] = 'Menunjukkan apakah AI membalas pesan awal diskusi.';
$string['privacy:metadata:local_forum_ai_config:forumid'] = 'ID forum tempat konfigurasi ini berlaku.';
$string['privacy:metadata:local_forum_ai_config:graderid'] = 'ID pengguna yang terdaftar sebagai penilai untuk persetujuan otomatis.';
$string['privacy:metadata:local_forum_ai_config:questionturns'] = 'Jumlah maksimum respon AI dengan pertanyaan pemandu yang diizinkan per utas balasan.';
$string['privacy:metadata:local_forum_ai_config:reply_message'] = 'Template balasan yang dihasilkan AI.';
$string['privacy:metadata:local_forum_ai_config:replyinlocked'] = 'Menunjukkan apakah AI boleh membalas di diskusi yang terkunci pada forum ini.';
$string['privacy:metadata:local_forum_ai_config:require_approval'] = 'Menunjukkan apakah respon AI memerlukan persetujuan sebelum dipublikasikan.';
$string['privacy:metadata:local_forum_ai_config:timecreated'] = 'Tanggal pembuatan konfigurasi.';
$string['privacy:metadata:local_forum_ai_config:timemodified'] = 'Tanggal terakhir modifikasi konfigurasi.';
$string['privacy:metadata:local_forum_ai_config:usedelay'] = 'Menunjukkan apakah peninjauan AI dijalankan setelah waktu tunggu yang dapat dikonfigurasi.';
$string['privacy:metadata:local_forum_ai_pending'] = 'Data yang disimpan oleh plugin Forum AI.';
$string['privacy:metadata:local_forum_ai_pending:action_userid'] = 'ID pengguna yang menyetujui atau menolak respons.';
$string['privacy:metadata:local_forum_ai_pending:approval_token'] = 'Token persetujuan yang terkait dengan posting.';
$string['privacy:metadata:local_forum_ai_pending:approved_at'] = 'Tanggal respon disetujui.';
$string['privacy:metadata:local_forum_ai_pending:creator_userid'] = 'ID pengguna yang membuat posting.';
$string['privacy:metadata:local_forum_ai_pending:discussionid'] = 'ID diskusi terkait.';
$string['privacy:metadata:local_forum_ai_pending:forumid'] = 'ID forum tempat respon dihasilkan.';
$string['privacy:metadata:local_forum_ai_pending:grade'] = 'Nilai yang diusulkan AI untuk posting yang dievaluasi.';
$string['privacy:metadata:local_forum_ai_pending:message'] = 'Pesan yang dihasilkan oleh kecerdasan buatan.';
$string['privacy:metadata:local_forum_ai_pending:parentpostid'] = 'ID posting forum yang dibalas oleh respon AI.';
$string['privacy:metadata:local_forum_ai_pending:postid'] = 'ID posting forum yang dipublikasikan dari respon AI ini.';
$string['privacy:metadata:local_forum_ai_pending:status'] = 'Status posting (disetujui, menunggu, atau ditolak).';
$string['privacy:metadata:local_forum_ai_pending:subject'] = 'Subjek pesan.';
$string['privacy:metadata:local_forum_ai_pending:timecreated'] = 'Tanggal pembuatan catatan.';
$string['privacy:metadata:local_forum_ai_pending:timemodified'] = 'Tanggal pembaruan catatan.';
$string['privacy:metadata:local_forum_ai_pending:timeremindered'] = 'Tanggal pengingat terakhir yang dikirim kepada penyetuju tentang respons ini (0 jika belum pernah).';
$string['privacy:metadata:local_forum_ai_queue'] = 'Antrean permintaan pemrosesan AI yang tertunda.';
$string['privacy:metadata:local_forum_ai_queue:payload'] = 'Muatan JSON berisi modul kursus dan posting atau diskusi yang akan diproses.';
$string['privacy:metadata:local_forum_ai_queue:processed'] = 'Menunjukkan apakah permintaan dalam antrean sudah diproses.';
$string['privacy:metadata:local_forum_ai_queue:timecreated'] = 'Tanggal permintaan dalam antrean dibuat.';
$string['privacy:metadata:local_forum_ai_queue:timetoprocess'] = 'Tanggal permintaan dalam antrean harus diproses.';
$string['privacy:metadata:local_forum_ai_queue:type'] = 'Jenis permintaan dalam antrean (posting atau diskusi).';
$string['questionturns'] = 'Respon AI dengan pertanyaan pemandu (per utas balasan)';
$string['questionturns_help'] = 'Pilih berapa banyak respon AI dalam utas balasan yang sama yang harus menyertakan umpan balik dan pertanyaan pemandu. Setelah batas ini tercapai, AI akan melanjutkan dengan umpan balik saja. Gunakan 0 untuk menonaktifkan pertanyaan pemandu.';
$string['reject'] = 'Tolak';
$string['reply_message'] = 'Berikan instruksi kepada AI';
$string['replyinlocked'] = 'Balas di diskusi yang terkunci';
$string['replyinlocked_help'] = 'Pilih apakah AI harus menghasilkan dan memublikasikan respon saat diskusi terkunci. Jika diatur ke Tidak, AI melewati diskusi yang terkunci dan respon yang menunggu tidak dapat disetujui selama diskusi masih terkunci.';
$string['replylevel'] = 'Tingkat balasan {$a}';
$string['require_approval'] = 'Tinjau Respon AI';
$string['response_approved'] = 'Respon AI berhasil disetujui dan dipublikasikan.';
$string['response_rejected'] = 'Respon AI ditolak.';
$string['response_update_failed'] = 'Gagal memperbarui respon.';
$string['response_updated'] = 'Respon berhasil diperbarui.';
$string['reviewtitle'] = 'Tinjau Respon AI';
$string['save'] = 'Simpan';
$string['saveapprove'] = 'Simpan dan Setujui';
$string['settings'] = 'Pengaturan untuk: ';
$string['status'] = 'Status';
$string['statusapproved'] = 'Disetujui';
$string['statusexpired'] = 'Kedaluwarsa';
$string['statusfailed'] = 'Gagal';
$string['statuspending'] = 'Menunggu';
$string['statusrejected'] = 'Ditolak';
$string['task_process_ai_queue'] = 'Proses antrean tertunda Forum AI';
$string['task_process_single_forum_discussion'] = 'Memproses satu forum diskusi untuk AI';
$string['task_remind_pending_approvals'] = 'Ingatkan respons Forum AI yang menunggu persetujuan';
$string['task_skipped_plugindisabled'] = 'Forum AI dinonaktifkan di penyedia AI Datacurso; tugas dilewati.';
$string['unknownparticipant'] = 'Peserta';
$string['usedelay'] = 'Gunakan peninjauan tertunda';
$string['usedelay_help'] = 'Jika diaktifkan, peninjauan AI akan dijalankan setelah waktu tunggu yang dapat dikonfigurasi, bukan dijalankan segera.';
$string['username'] = 'Pembuat';
$string['viewdetails'] = 'Detail';
$string['yes'] = 'Ya';
