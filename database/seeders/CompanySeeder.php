<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            Company::create([
                'name' => "Demo Company {$i}",
                'email' => null,
                'website' => null,
                'logo' => null,
            ]);
        }
    }
}
