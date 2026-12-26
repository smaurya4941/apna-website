<?php

namespace Database\Seeders;

use App\Models\Industry;
use App\Models\Project;
use App\Models\Service;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    /** Runs on every deploy, so it only fills an empty table. */
    public function run(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        foreach (require __DIR__.'/data/projects.php' as $index => $data) {
            $industry = Industry::firstOrCreate(['slug' => Str::slug($data['industry'])], ['name' => $data['industry']]);

            $project = Project::create([
                ...Arr::except($data, ['industry', 'technologies', 'services']),
                'industry_id' => $industry->id,
                'sort_order' => $index + 1,
            ]);

            $technologies = array_map(
                fn (string $name) => Technology::firstOrCreate(['slug' => Str::slug($name, dictionary: ['.' => '-'])], ['name' => $name])->id,
                $data['technologies'],
            );

            $project->technologies()->sync($technologies);
            $project->services()->sync(Service::whereIn('slug', $data['services'])->pluck('id'));
        }
    }
}
