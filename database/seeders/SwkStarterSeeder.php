<?php

namespace Database\Seeders;

use App\Models\Krida;
use App\Models\KridaSkk;
use Illuminate\Database\Seeder;

class SwkStarterSeeder extends Seeder
{
    public function run(): void
    {
        $kridas = [
            ['slug' => 'navrat', 'name' => 'Navigasi Darat', 'overview' => 'Orientasi medan, peta topografi, kompas siang-malam, resection/intersection, dan GPS.', 'skk' => ['SKK Pengetahuan Peta dan Medan', 'SKK Kompas Siang dan Malam', 'SKK Pengetahuan Resection dan Intersection', 'SKK Global Positioning System (GPS)']],
            ['slug' => 'pioneering', 'name' => 'Pioneering', 'overview' => 'Tali-temali, jembatan improvisasi, perkemahan, serta bekal air dan listrik.', 'skk' => ['SKK Tali-Temali', 'SKK Pembuatan Jembatan Improvisasi', 'SKK Pembuatan Perkemahan', 'SKK Bekal Air dan Listrik']],
            ['slug' => 'mountaineering', 'name' => 'Mountaineering', 'overview' => 'Panjat tebing, turun tebing (rappelling), pelintasan kering dan basah.', 'skk' => ['SKK Panjat Tebing', 'SKK Turun Tebing (Rappelling)', 'SKK Pelintasan Kering', 'SKK Pelintasan Basah (Traversing)']],
            ['slug' => 'survival', 'name' => 'Survival', 'overview' => 'Botani/zoologi praktis, survival hutan gunung & ralasuntai, survival kit, dan sanjak.', 'skk' => ['SKK Jenis-Jenis Tumbuhan', 'SKK Jenis-Jenis Binatang', 'SKK Survival Hutan Gunung & Ralasuntai', 'SKK Survival Kit & Sanjak']],
            ['slug' => 'bencana', 'name' => 'Penanggulangan Bencana', 'overview' => 'Manajemen penanggulangan bencana, PPGD, komunikasi radio, dan tata memasak darurat.', 'skk' => ['SKK Manajemen Penanggulangan Bencana', 'SKK Pertolongan Pertama Gawat Darurat (PPGD)', 'SKK Komunikasi Radio', 'SKK Tata Memasak Darurat']],
        ];

        foreach ($kridas as $data) {
            $krida = Krida::updateOrCreate(
                ['slug' => $data['slug']],
                ['name' => $data['name'], 'overview' => $data['overview'], 'pdf_filename' => 'Modul_Krida_' . str_replace(' ', '_', $data['name']) . '_SWK.pdf']
            );

            foreach ($data['skk'] as $index => $title) {
                KridaSkk::updateOrCreate(
                    ['krida_id' => $krida->id, 'title' => $title],
                    ['sort_order' => $index + 1]
                );
            }
        }
    }
}
