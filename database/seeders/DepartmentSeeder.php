<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'DIR',  'name' => 'Direksi',             'description' => 'Manajemen puncak perusahaan.'],
            ['code' => 'FIN',  'name' => 'Finance',             'description' => 'Pengelolaan keuangan perusahaan.'],
            ['code' => 'PRC',  'name' => 'Purchasing',          'description' => 'Pengadaan barang dan jasa.'],
            ['code' => 'WHS',  'name' => 'Warehouse',           'description' => 'Pengelolaan gudang dan stok.'],
            ['code' => 'MGT',  'name' => 'Management',          'description' => 'Perencanaan dan pengawasan operasional.'],
            ['code' => 'IT',   'name' => 'Information Technology', 'description' => 'Pengelolaan sistem dan infrastruktur IT.'],
            ['code' => 'HR',   'name' => 'Human Resource',      'description' => 'Pengelolaan sumber daya manusia.'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(
                ['code' => $dept['code']],
                [...$dept, 'is_active' => true]
            );
        }

        $this->command->info('✅ Department seeder selesai.');
    }
}