<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RuleCheck::query()->updateOrCreate(
            ['rule_name' => 'Rule 1'],
            [
                'rule_name' => 'Rule 1',
                'checked_on' => '2026-12-02',
                'kept' => true,
                'slip' => 'Slip 1',
                'streak' => 3,
                'sphere' => 'prayer',
                'examen' => 'Notes for examen on record 1.'
            ]
        );
        \App\Models\RuleCheck::query()->updateOrCreate(
            ['rule_name' => 'Rule 2'],
            [
                'rule_name' => 'Rule 2',
                'checked_on' => '2026-12-03',
                'kept' => false,
                'slip' => 'Slip 2',
                'streak' => 7,
                'sphere' => 'scripture',
                'examen' => 'Notes for examen on record 2.'
            ]
        );
        \App\Models\RuleCheck::query()->updateOrCreate(
            ['rule_name' => 'Rule 3'],
            [
                'rule_name' => 'Rule 3',
                'checked_on' => '2026-12-04',
                'kept' => true,
                'slip' => 'Slip 3',
                'streak' => 11,
                'sphere' => 'fasting',
                'examen' => 'Notes for examen on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Rulelife Ministry',
                'reach' => 'desk1@christian-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Rulelife Ministry',
                'reach' => 'desk2@christian-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Rulelife Ministry',
                'reach' => 'desk3@christian-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
