<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeamMemberSeeder extends Seeder
{
    /** Runs on every deploy, so it only fills an empty table. */
    public function run(): void
    {
        if (TeamMember::query()->exists()) {
            return;
        }

        $members = [
            'Prabhat Mishra' => 'images/prabhat-mishra.jpg',
            'Sachin Maurya' => null,
            'Nilesh Yadav' => null,
            'Shashank Pal' => null,
        ];

        $order = 0;

        foreach ($members as $name => $photo) {
            TeamMember::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'photo' => $photo,
                'sort_order' => ++$order,
            ]);
        }
    }
}
