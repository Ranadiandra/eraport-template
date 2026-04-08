<?php

namespace Database\Seeders;

use App\Models\Walas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WalasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            [
                'nig' => '99001111',
                'nama_walas' => 'Budi',
                'kelas_id' => 1,
                'password' => bcrypt('1234'),
            ],
            [
                'nig' => '99001112',
                'nama_walas' => 'Sinta',
                'kelas_id' => 2,
                'password' => bcrypt('1234'),
            ],
        ];
        foreach ($data as $walas) {
            Walas::create($walas);
        }
    }
}
