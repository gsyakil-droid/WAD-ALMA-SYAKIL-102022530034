<?php

namespace Database\Seeders;

use App\Models\Peserta;
use Illuminate\Database\Seeder;

class PesertaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pesertaData = [
            [
                'nama' => 'Syakil Gufran',
                'institution' => 'Telkom University',
                'department' => 'S1 Informatika',
                'phone' => '081234567890',
                'email' => 'syakil.gufran@student.telkomuniversity.ac.id',
                'event' => 'Workshop RESTful API Architecture dengan Laravel',
                'bio' => 'Mahasiswa Informatika yang fokus pada backend development dan arsitektur database relasional.',
            ],
            [
                'nama' => 'Nabila Putri Rahmawati',
                'institution' => 'Institut Teknologi Bandung',
                'department' => 'Teknik Elektro & Informatika',
                'phone' => '082155667788',
                'email' => 'nabila.putri@itb.ac.id',
                'event' => 'Pelatihan Cloud Infrastructure & Kubernetes',
                'bio' => 'Tertarik pada riset cloud computing dan container orchestration.',
            ],
            [
                'nama' => 'Aditya Pratama',
                'institution' => 'PT Telekomunikasi Indonesia',
                'department' => 'Digital Platform & Backend',
                'phone' => '081399887766',
                'email' => 'aditya.pratama@telkom.co.id',
                'event' => 'Workshop RESTful API Architecture dengan Laravel',
                'bio' => 'Software Engineer profesional yang mengasah kompetensi arsitektur mikroservis.',
            ],
        ];

        foreach ($pesertaData as $data) {
            Peserta::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
