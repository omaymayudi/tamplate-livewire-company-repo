<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;



class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat role admin jika belum ada
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Buat akun kamu
        $user = User::firstOrCreate(
            ['email' => 'omaymayud@gmail.com'],
            [
                'name'              => 'Mayudi',
                'username'          => 'mayudi',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
            ]
        );

        $user->assignRole($adminRole);

        // 4. Update data Profile (Gunakan update atau create)
    // Saya asumsikan kolom-kolom profil ada di tabel 'users' atau model 'User'
    $user->profile()->updateOrCreate(
    ['user_id' => $user->id], // Cari berdasarkan user_id agar tidak double
    [
        'job_title'   => 'Full-Stack Developer',
        'phone'       => '+6283875280443',
        'bio'         => "I started my journey as an IT professional and spent 7 years solving real-world tech problems. Now I'm diving deep into full-stack development with Laravel, turning that hands-on experience into code that actually works.",
        'address'     => 'Penancangan Pasir Rt. 06/04 Kel. Kaligandu Kec. Serang',
        'city'        => 'Serang',
        'state'       => 'Banten',
        'country'     => 'Indonesia',
        'postal_code' => '42116',
        'website'     => 'https://mayudi.dev',
        'github'      => 'https://github.com/mayudi',
        'linkedin'    => 'https://linkedin.com/in/mayudi',
        'twitter'     => 'https://twitter.com/mayudi',
        'instagram'   => 'https://instagram.com/mayudi',
        'youtube'     => 'https://youtube.com/@mayudi',
        'facebook'    => 'https://facebook.com/mayudi',
        'tiktok'      => 'https://tiktok.com/@mayudi',
        'dribbble'    => 'https://dribbble.com/mayudi',
        'behance'     => 'https://behance.net/mayudi',
    ]
);

        $this->command->info('✅ Akun berhasil dibuat!');
        $this->command->info('   Email    : mayudi@portfolio.com');
        $this->command->info('   Username : mayudi');
        $this->command->info('   Password : password');
    }
    
}
