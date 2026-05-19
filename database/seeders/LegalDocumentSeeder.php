<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LegalDocument;

class LegalDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
            [
                'title' => 'UU Pelindungan Data Pribadi (UU PDP) No. 27/2022',
                'description' => 'Undang-Undang yang mengatur tentang pelindungan data pribadi, mencegah penyebaran data oleh pihak yang tidak bertanggung jawab.',
                'file_path' => '/legal/uu-pdp-27-2022.pdf',
            ],
            [
                'title' => 'UU HAM No. 39/1999 (Pasal 19)',
                'description' => 'Pasal yang menyatakan bahwa tidak ada seorangpun yang boleh dipidana penjara karena ketidakmampuannya membayar utang.',
                'file_path' => '/legal/uu-ham-39-1999.pdf',
            ],
            [
                'title' => 'UU PPSK No. 4/2023 & UU ITE',
                'description' => 'Undang-Undang Pengembangan dan Penguatan Sektor Keuangan serta UU Informasi dan Transaksi Elektronik untuk menangkal ancaman siber dan penipuan.',
                'file_path' => '/legal/uu-ppsk-ite.pdf',
            ],
            [
                'title' => 'Draf Surat Sanggahan Bank',
                'description' => 'Draf surat resmi untuk menyanggah transaksi tidak sah atau pembobolan rekening.',
                'file_path' => '/legal/draf-sanggahan-bank.pdf',
            ]
        ];

        foreach ($docs as $doc) {
            LegalDocument::create($doc);
        }
    }
}
