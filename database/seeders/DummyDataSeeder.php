<?php

namespace Database\Seeders;

use App\Models\Coach;
use App\Models\Player;
use App\Models\Program;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Pelatih Futsal
        $coach1 = Coach::firstOrCreate(
            ['nama' => 'Hendra Kurniawan'],
            [
                'no_telepon' => '081234567801',
                'email' => 'hendra@bfc-academy.com',
                'spesialisasi' => 'Head Coach & Taktik Formasi',
                'status' => 'aktif',
            ]
        );

        $coach2 = Coach::firstOrCreate(
            ['nama' => 'Bambang Supriyanto'],
            [
                'no_telepon' => '081234567802',
                'email' => 'bambang@bfc-academy.com',
                'spesialisasi' => 'Pelatih Kiper (Goalkeeper Specialist)',
                'status' => 'aktif',
            ]
        );

        $coach3 = Coach::firstOrCreate(
            ['nama' => 'Rizky Ramadhan'],
            [
                'no_telepon' => '081234567803',
                'email' => 'rizky@bfc-academy.com',
                'spesialisasi' => 'Fisik & Agility Pemain Muda',
                'status' => 'aktif',
            ]
        );

        // 2. Program Latihan Futsal
        $program1 = Program::firstOrCreate(
            ['nama_program' => 'Kelompok Usia U-12 (Junior)'],
            [
                'deskripsi' => 'Pengembangan teknik dasar futsal, passing, dribbling, shooting, serta pembentukan karakter sportivitas anak usia 8-12 tahun.',
                'jadwal' => 'Sabtu & Minggu, 08:00 - 10:00 WIB',
                'biaya' => 250000,
                'coach_id' => $coach3->id,
                'status' => 'aktif',
            ]
        );

        $program2 = Program::firstOrCreate(
            ['nama_program' => 'Kelompok Usia U-16 (Reguler)'],
            [
                'deskripsi' => 'Pendalaman taktik bermain rotasi 3-1 dan 4-0, transisi bertahan ke menyerang, dan persiapan turnamen regional.',
                'jadwal' => 'Selasa & Kamis, 16:00 - 18:00 WIB',
                'biaya' => 300000,
                'coach_id' => $coach1->id,
                'status' => 'aktif',
            ]
        );

        $program3 = Program::firstOrCreate(
            ['nama_program' => 'Special Class: Goalkeeper Clinic'],
            [
                'deskripsi' => 'Program pelatihan intensif posisi kiper futsal: blocking split, positioning sudut sempit, dan lemparan akurat.',
                'jadwal' => 'Jumat, 16:00 - 18:00 WIB',
                'biaya' => 200000,
                'coach_id' => $coach2->id,
                'status' => 'aktif',
            ]
        );

        // 3. Data Pemain Futsal
        $player1 = Player::firstOrCreate(
            ['nama' => 'Muhammad Fathan'],
            [
                'tanggal_lahir' => '2012-05-14',
                'jenis_kelamin' => 'L',
                'no_telepon' => '082198765401',
                'alamat' => 'Jl. Merdeka No. 12, Bandung',
                'tanggal_bergabung' => '2024-01-10',
                'status' => 'aktif',
            ]
        );

        $player2 = Player::firstOrCreate(
            ['nama' => 'Aditya Pratama'],
            [
                'tanggal_lahir' => '2010-08-20',
                'jenis_kelamin' => 'L',
                'no_telepon' => '082198765402',
                'alamat' => 'Komplek Permata Indah Blok C3, Bandung',
                'tanggal_bergabung' => '2024-01-15',
                'status' => 'aktif',
            ]
        );

        $player3 = Player::firstOrCreate(
            ['nama' => 'Kevin Sanjaya'],
            [
                'tanggal_lahir' => '2009-11-03',
                'jenis_kelamin' => 'L',
                'no_telepon' => '082198765403',
                'alamat' => 'Jl. Cibaduyut Raya No. 45, Bandung',
                'tanggal_bergabung' => '2024-02-01',
                'status' => 'aktif',
            ]
        );

        $player4 = Player::firstOrCreate(
            ['nama' => 'Siti Aisyah'],
            [
                'tanggal_lahir' => '2011-03-25',
                'jenis_kelamin' => 'P',
                'no_telepon' => '082198765404',
                'alamat' => 'Jl. Buah Batu No. 88, Bandung',
                'tanggal_bergabung' => '2024-02-15',
                'status' => 'aktif',
            ]
        );

        // 4. Data Transaksi Pembayaran
        Payment::firstOrCreate(
            [
                'player_id' => $player1->id,
                'program_id' => $program1->id,
                'tanggal_bayar' => Carbon::now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'jumlah' => 250000,
                'metode_pembayaran' => 'transfer',
                'status' => 'lunas',
                'keterangan' => 'Iuran bulanan akademi futsal BFC',
            ]
        );

        Payment::firstOrCreate(
            [
                'player_id' => $player2->id,
                'program_id' => $program2->id,
                'tanggal_bayar' => Carbon::now()->subDays(2)->format('Y-m-d'),
            ],
            [
                'jumlah' => 300000,
                'metode_pembayaran' => 'tunai',
                'status' => 'lunas',
                'keterangan' => 'Iuran latihan U-16 via kasir lapangan',
            ]
        );

        Payment::firstOrCreate(
            [
                'player_id' => $player3->id,
                'program_id' => $program3->id,
                'tanggal_bayar' => Carbon::now()->subDays(1)->format('Y-m-d'),
            ],
            [
                'jumlah' => 200000,
                'metode_pembayaran' => 'transfer',
                'status' => 'lunas',
                'keterangan' => 'Registrasi Goalkeeper Clinic',
            ]
        );

        Payment::firstOrCreate(
            [
                'player_id' => $player4->id,
                'program_id' => $program1->id,
                'tanggal_bayar' => Carbon::now()->format('Y-m-d'),
            ],
            [
                'jumlah' => 250000,
                'metode_pembayaran' => 'tunai',
                'status' => 'belum_lunas',
                'keterangan' => 'Menunggu konfirmasi pembayaran',
            ]
        );
    }
}
