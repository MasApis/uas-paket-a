<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@kampus.test',
            'password' => $password,
            'role' => 'admin',
        ]);

        $pemohon1 = User::create([
            'name' => 'pemohon_1',
            'email' => 'pemohon1@kampus.test',
            'password' => $password,
            'role' => 'pemohon',
        ]);

        $pemohon2 = User::create([
            'name' => 'pemohon_2',
            'email' => 'pemohon2@kampus.test',
            'password' => $password,
            'role' => 'pemohon',
        ]);

        $rg01 = Ruang::create(['kode' => 'RG01', 'nama' => 'Lab Komputer']);
        $rg02 = Ruang::create(['kode' => 'RG02', 'nama' => 'Ruang Seminar']);

        $rs01 = new Permintaan([
            'ruang_id' => $rg01->id,
            'catatan' => 'Praktikum basis data',
        ]);
        $rs01->kode = 'RS01';
        $rs01->user_id = $pemohon1->id;
        $rs01->status = Permintaan::STATUS_MENUNGGU;
        $rs01->save();

        $rs02 = new Permintaan([
            'ruang_id' => $rg02->id,
            'catatan' => 'Seminar proposal',
        ]);
        $rs02->kode = 'RS02';
        $rs02->user_id = $pemohon2->id;
        $rs02->status = Permintaan::STATUS_MENUNGGU;
        $rs02->save();
    }
}
