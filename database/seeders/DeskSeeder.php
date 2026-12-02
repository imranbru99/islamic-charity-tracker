<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CharityGift::query()->updateOrCreate(
            ['gift_label' => 'Gift 1'],
            [
                'gift_label' => 'Gift 1',
                'kind' => 'zakat',
                'given_on' => '2026-12-02',
                'amount' => 18.50,
                'recipient' => 'poor',
                'handed' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\CharityGift::query()->updateOrCreate(
            ['gift_label' => 'Gift 2'],
            [
                'gift_label' => 'Gift 2',
                'kind' => 'sadaqah',
                'given_on' => '2026-12-03',
                'amount' => 36.50,
                'recipient' => 'masjid',
                'handed' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\CharityGift::query()->updateOrCreate(
            ['gift_label' => 'Gift 3'],
            [
                'gift_label' => 'Gift 3',
                'kind' => 'fidya',
                'given_on' => '2026-12-04',
                'amount' => 54.50,
                'recipient' => 'student',
                'handed' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Zakatjar Masjid',
                'reach' => 'desk1@islamic-charity-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Zakatjar Masjid',
                'reach' => 'desk2@islamic-charity-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Zakatjar Masjid',
                'reach' => 'desk3@islamic-charity-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
