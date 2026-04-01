<?php

namespace Database\Seeders;

use App\Models\Company;

use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::updateOrCreate(
            ['id' => 1],
            [
                // Info Dasar
                'name'             => 'My Company',
                'tagline'          => 'Building something great',
                'code'             => 'MYC',
                'description'      => 'Deskripsi singkat tentang perusahaan Anda.',
                'email'            => 'hello@mycompany.com',
                'phone'            => '+62 21 1234 5678',
                'whatsapp'         => '+62 812 3456 7890',
                'address'          => 'Jl. Contoh No. 1',
                'city'             => 'Jakarta',
                'country'          => 'Indonesia',
                'postal_code'      => '12345',
 
                // Logo & Favicon (kosong dulu, diisi via form)
                'logo'             => null,
                'logo_dark'        => null,
                'favicon'          => null,
 
                // Social Media
                'instagram'        => 'https://instagram.com/mycompany',
                'facebook'         => null,
                'twitter'          => null,
                'linkedin'         => null,
                'youtube'          => null,
                'github'           => null,
 
                // Business Hours
                'open_days'        => 'Senin - Jumat',
                'open_hours'       => '08:00 - 17:00',
                'is_open_weekend'  => false,
            ]
        );
    }
}
