<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scenario;
use App\Models\LegalDocument;

class ScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $uupdp = LegalDocument::where('title', 'like', '%UU PDP%')->first()->id ?? null;
        $uuham = LegalDocument::where('title', 'like', '%UU HAM%')->first()->id ?? null;
        $uuite = LegalDocument::where('title', 'like', '%UU PPSK%')->first()->id ?? null;
        $sanggahan = LegalDocument::where('title', 'like', '%Draf Surat%')->first()->id ?? null;

        $scenarios = [
            [
                'title' => 'DC Menghubungi Teman, Atasan, atau Keluarga Jauh',
                'slug' => 'blasting-kontak-luar-kondar',
                'symptom_keywords' => 'kontak darurat, teman, keluarga, atasan, telepon kantor',
                'description' => 'Debt Collector (DC) menagih utang dengan cara menghubungi pihak-pihak di luar kontak darurat yang didaftarkan.',
                'quick_action_script' => 'Sesuai dengan UU Perlindungan Data Pribadi (UU PDP) No. 27/2022, penyebaran data pribadi saya tanpa izin adalah tindak pidana. Jika Anda terus menghubungi kontak di luar yang saya izinkan, saya akan melaporkan tindakan ini ke kepolisian dan OJK.',
                'legal_document_id' => $uupdp,
            ],
            [
                'title' => 'Teror Makian WhatsApp & Ancaman Edit Foto',
                'slug' => 'teror-wa-ancaman-foto',
                'symptom_keywords' => 'whatsapp, maki, kasar, foto, edit, sebar data',
                'description' => 'DC mengirimkan pesan berisi makian, kata-kata kasar, dan mengancam akan mengedit foto Anda untuk disebarkan.',
                'quick_action_script' => 'Tindakan Anda mengancam dan mengintimidasi serta menyebarkan konten yang melanggar kesusilaan atau mencemarkan nama baik diancam pidana berdasarkan Pasal 27 UU ITE. Screenshot percakapan ini sudah saya simpan sebagai bukti.',
                'legal_document_id' => $uuite,
            ],
            [
                'title' => 'DC Lapangan Mengancam Datang Bawa Mobil Sitaan',
                'slug' => 'ancaman-dc-lapangan-datang',
                'symptom_keywords' => 'dc lapangan, sita barang, mobil sitaan, datang ke rumah, preman',
                'description' => 'DC mengancam akan datang ke rumah atau tempat kerja dengan membawa orang banyak atau mobil untuk menyita barang.',
                'quick_action_script' => 'Berdasarkan Pasal 19 ayat 2 UU HAM No. 39 Tahun 1999, tidak seorangpun atas putusan pengadilan boleh dipidana penjara atau kurungan berdasarkan alasan ketidakmampuan untuk memenuhi suatu kewajiban dalam perjanjian utang piutang. Penyitaan hanya bisa dilakukan atas perintah Pengadilan, bukan oleh Anda.',
                'legal_document_id' => $uuham,
            ],
            [
                'title' => 'Rumah Dikirim Orderan GoFood/Shopee COD Fiktif',
                'slug' => 'orderan-fiktif-cod',
                'symptom_keywords' => 'gofood, shopee, cod, fiktif, makanan, paket',
                'description' => 'DC meneror dengan cara mengirimkan banyak orderan makanan atau barang COD palsu ke alamat Anda.',
                'quick_action_script' => 'Tindakan Anda memesan layanan atas nama saya tanpa izin adalah bentuk penipuan dan perbuatan tidak menyenangkan. Saya telah mengumpulkan nomor pengirim dan bukti pesanan untuk dilaporkan.',
                'legal_document_id' => null,
            ],
            [
                'title' => 'DC Membuat Grup WA Berisi Kontak Korban',
                'slug' => 'grup-wa-donasi-utang',
                'symptom_keywords' => 'grup wa, donasi utang, galang dana, permalukan',
                'description' => 'DC membuat grup WhatsApp yang berisi kontak Anda dengan nama grup yang merendahkan (contoh: Galang Dana Bayar Utang).',
                'quick_action_script' => 'Pembuatan grup WA untuk mencemarkan nama baik dan menyebarkan data pribadi melanggar UU ITE dan UU PDP. Seluruh anggota grup ini menjadi saksi atas pelanggaran hukum yang Anda lakukan.',
                'legal_document_id' => $uupdp,
            ],
            [
                'title' => 'Tiba-tiba Ada Dana Masuk Tanpa Pengajuan',
                'slug' => 'modus-transfer-nyasar',
                'symptom_keywords' => 'transfer nyasar, dana masuk, tidak pinjam, pinjol ilegal',
                'description' => 'Anda tiba-tiba menerima transfer sejumlah uang padahal tidak pernah mengajukan pinjaman, lalu ditelepon diminta mengembalikan dengan bunga besar.',
                'quick_action_script' => 'Saya tidak pernah mengajukan pinjaman di aplikasi Anda. Dana yang masuk akan saya laporkan ke bank sebagai transaksi mencurigakan dan saya akan memblokirnya. Saya tidak akan mentransfer ke rekening mana pun yang Anda sebutkan.',
                'legal_document_id' => $sanggahan,
            ],
            [
                'title' => 'Dikirim Surat Somasi Palsu atau Foto DC di Kantor Polisi',
                'slug' => 'dokumen-polisi-palsu',
                'symptom_keywords' => 'somasi, polisi, surat palsu, penjara, lapor polisi',
                'description' => 'DC mengirimkan foto surat somasi palsu berkop kepolisian atau foto sedang berada di kantor polisi untuk menakut-nakuti Anda.',
                'quick_action_script' => 'Masalah utang piutang adalah perkara perdata, bukan pidana. Pemalsuan dokumen resmi kepolisian justru merupakan tindak pidana yang bisa menjerat Anda. Silakan lanjutkan proses hukum jika memang Anda punya legal standing.',
                'legal_document_id' => $uuham,
            ],
            [
                'title' => 'DC Menyerang Kolom Komentar IG/TikTok & Tag Teman',
                'slug' => 'teror-komentar-sosmed',
                'symptom_keywords' => 'sosmed, instagram, tiktok, komen, tag teman',
                'description' => 'DC meneror media sosial dengan meninggalkan komentar menagih utang dan men-tag teman-teman Anda di sosmed.',
                'quick_action_script' => 'Pencemaran nama baik di media sosial secara terang-terangan melanggar Pasal 27 UU ITE. Akun Anda telah saya screenshot dan laporkan (report) ke platform serta pihak berwajib.',
                'legal_document_id' => $uuite,
            ],
        ];

        foreach ($scenarios as $scenario) {
            Scenario::create($scenario);
        }
    }
}
