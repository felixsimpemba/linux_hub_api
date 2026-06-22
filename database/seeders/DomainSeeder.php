<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lfca = \App\Models\Certification::where('name', 'LFCA')->first();

        $domains = [
            'Linux Fundamentals',
            'System Administration',
            'Cloud Computing',
            'Security',
            'DevOps Fundamentals',
            'Networking',
            'Storage',
        ];

        foreach ($domains as $name) {
            \App\Models\Domain::firstOrCreate(
                ['certification_id' => $lfca->id, 'name' => $name]
            );
        }
    }
}
