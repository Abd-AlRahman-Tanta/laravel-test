<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ["title" => "math", "code" => 000],
            ["title" => "science", "code" => 001],
            ["title" => "phisics", "code" => 010]
        ];
        foreach ($subjects as $subject) {
            Subject::create(["title" => $subject["title"], "code" => $subject["code"]]);
        }
    }
}
