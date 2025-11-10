<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Election;
use App\Models\Candidate;

class DemoElectionSeeder extends Seeder
{
    public function run(): void
    {
        $e = Election::create([
            'title'     => 'College Election 2025',
            'starts_at' => now()->subHour(),
            'ends_at'   => now()->addDay(),
            'status'    => 'open',
        ]);

        foreach (['Raj','Manish','Anubhav'] as $name) {
            Candidate::create(['election_id' => $e->id, 'name' => $name]);
        }
    }
}
