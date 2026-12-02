<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Employee;
use App\Models\LeaderProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data uji untuk pengujian KF-01 s.d. KF-35.
 *
 * Seeder ini idempotent: aman dijalankan berulang tanpa membuat data ganda.
 * Jalankan dengan:
 *   php artisan db:seed --class=TestDataSeeder --force
 *
 * Hapus akun uji setelah pengujian selesai.
 */
class TestDataSeeder extends Seeder
{
    private const PASSWORD = 'Test12345!';

    public function run(): void
    {
        $divisionA = Division::orderBy('id')->first();

        if (!$divisionA) {
            $divisionA = Division::updateOrCreate(
                ['division_name' => 'Divisi A - Pengujian'],
                ['description' => 'Divisi uji utama']
            );
        }

        $divisionB = Division::updateOrCreate(
            ['division_name' => 'Divisi B - Pengujian'],
            ['description' => 'Divisi pembanding untuk uji pembatasan antar-divisi']
        );

        $leaderA = $this->createLeader(
            'ketua.a.test@ewf.test',
            'Ketua Divisi A (Uji)',
            $divisionA->id
        );

        $leaderB = $this->createLeader(
            'ketua.b.test@ewf.test',
            'Ketua Divisi B (Uji)',
            $divisionB->id
        );

        $employeeA1 = $this->createEmployee(
            'karyawan.a1.test@ewf.test',
            'Karyawan A1 (Uji)',
            $divisionA->id
        );

        $employeeA2 = $this->createEmployee(
            'karyawan.a2.test@ewf.test',
            'Karyawan A2 (Uji)',
            $divisionA->id
        );

        $employeeB1 = $this->createEmployee(
            'karyawan.b1.test@ewf.test',
            'Karyawan B1 (Uji)',
            $divisionB->id
        );

        if ($this->command) {
            $this->command->info('Data uji siap. Password semua akun uji: ' . self::PASSWORD);
            $this->command->table(
                ['Peran', 'Divisi', 'Email'],
                [
                    ['Ketua', $divisionA->division_name, $leaderA->email],
                    ['Ketua', $divisionB->division_name, $leaderB->email],
                    ['Karyawan', $divisionA->division_name, $employeeA1->email],
                    ['Karyawan', $divisionA->division_name, $employeeA2->email],
                    ['Karyawan', $divisionB->division_name, $employeeB1->email],
                ]
            );
        }
    }

    private function createLeader(string $email, string $name, int $divisionId): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'division_id' => $divisionId,
                'name' => $name,
                'password' => Hash::make(self::PASSWORD),
                'role' => 'leader',
            ]
        );

        LeaderProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'position' => 'Ketua Ruangan',
                'phone' => '081200000001',
                'address' => 'Lokasi Uji',
            ]
        );

        return $user;
    }

    private function createEmployee(string $email, string $name, int $divisionId): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'division_id' => $divisionId,
                'name' => $name,
                'password' => Hash::make(self::PASSWORD),
                'role' => 'employee',
            ]
        );

        Employee::updateOrCreate(
            ['user_id' => $user->id],
            [
                'position' => 'Staff Uji',
                'phone' => '081200000002',
                'address' => 'Lokasi Uji',
            ]
        );

        return $user;
    }
}
