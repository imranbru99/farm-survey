<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmSurveyRecord;
use App\Models\FarmSurveyParty;
use App\Models\FarmSurveyCash;
use App\Models\FarmSurveyCrew;
use App\Models\FarmSurveySupply;
use App\Models\FarmSurveyDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Driftpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000530',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-survey.test'],
            [
                'name' => 'Omar Saleh Driftpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000005301',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-survey.test'],
            [
                'name' => 'Layla Mansour Driftpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000005302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Driftpost',
            'legal_name' => 'Driftpost Farm Survey',
            'tagline' => 'Farm Survey in Istanbul',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '630 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000530',
            'company_email' => 'hello@farm-survey.test',
            'whatsapp' => '9000000530',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'DRIF-0530',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmSurveyRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Survey record 1 · Omar Saleh Driftpost · Driftpost'],
            [
                'field_code' => 'Farm Survey record 1 · Omar Saleh Driftpost · Driftpost',
                'crop_name' => 'Omar Saleh Driftpost',
                'field_note' => 'Farm Survey record 1 · Omar Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 510.00 TRY. It belongs on the Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 1',
                'opened_on' => '2026-12-18',
                'balance_due' => 510.00
            ]
        );
        FarmSurveyRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Survey record 2 · Layla Mansour Driftpost · Driftpost'],
            [
                'field_code' => 'Farm Survey record 2 · Layla Mansour Driftpost · Driftpost',
                'crop_name' => 'Layla Mansour Driftpost',
                'field_note' => 'Farm Survey record 2 · Layla Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 534.00 TRY. It belongs on the Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 2',
                'opened_on' => '2026-12-19',
                'balance_due' => 534.00
            ]
        );
        FarmSurveyRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Survey record 3 · Hassan Saleh Driftpost · Driftpost'],
            [
                'field_code' => 'Farm Survey record 3 · Hassan Saleh Driftpost · Driftpost',
                'crop_name' => 'Hassan Saleh Driftpost',
                'field_note' => 'Farm Survey record 3 · Hassan Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 558.00 TRY. It belongs on the Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 3',
                'opened_on' => '2026-12-20',
                'balance_due' => 558.00
            ]
        );
        FarmSurveyRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Survey record 4 · Yara Mansour Driftpost · Driftpost'],
            [
                'field_code' => 'Farm Survey record 4 · Yara Mansour Driftpost · Driftpost',
                'crop_name' => 'Yara Mansour Driftpost',
                'field_note' => 'Farm Survey record 4 · Yara Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 582.00 TRY. It belongs on the Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 4',
                'opened_on' => '2026-12-21',
                'balance_due' => 582.00
            ]
        );
        FarmSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Survey party 1 · Karim Saleh Driftpost · Driftpost'],
            [
                'account_name' => 'Farm Survey party 1 · Karim Saleh Driftpost · Driftpost',
                'contact_name' => 'Karim Saleh Driftpost',
                'account_note' => 'Farm Survey party 1 · Karim Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 521.00 TRY. It belongs on the Accounts · Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 1',
                'approved_flag' => true,
                'source_name' => 'Karim Saleh Driftpost'
            ]
        );
        FarmSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Survey party 2 · Hiba Mansour Driftpost · Driftpost'],
            [
                'account_name' => 'Farm Survey party 2 · Hiba Mansour Driftpost · Driftpost',
                'contact_name' => 'Hiba Mansour Driftpost',
                'account_note' => 'Farm Survey party 2 · Hiba Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 545.00 TRY. It belongs on the Accounts · Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 2',
                'approved_flag' => false,
                'source_name' => 'Hiba Mansour Driftpost'
            ]
        );
        FarmSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Survey party 3 · Samir Saleh Driftpost · Driftpost'],
            [
                'account_name' => 'Farm Survey party 3 · Samir Saleh Driftpost · Driftpost',
                'contact_name' => 'Samir Saleh Driftpost',
                'account_note' => 'Farm Survey party 3 · Samir Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 569.00 TRY. It belongs on the Accounts · Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 3',
                'approved_flag' => true,
                'source_name' => 'Samir Saleh Driftpost'
            ]
        );
        FarmSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Farm Survey party 4 · Dina Mansour Driftpost · Driftpost'],
            [
                'account_name' => 'Farm Survey party 4 · Dina Mansour Driftpost · Driftpost',
                'contact_name' => 'Dina Mansour Driftpost',
                'account_note' => 'Farm Survey party 4 · Dina Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 593.00 TRY. It belongs on the Accounts · Farm Survey book and is not reused by another application.',
                'reference_code' => 'Istanbul Reference 4',
                'approved_flag' => false,
                'source_name' => 'Dina Mansour Driftpost'
            ]
        );
        FarmSurveyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Survey cash 1 · Rashid Saleh Driftpost · Driftpost'],
            [
                'money_title' => 'Farm Survey cash 1 · Rashid Saleh Driftpost · Driftpost',
                'issued_on' => '2026-12-18',
                'net_amount' => 532.00,
                'tax_amount' => 532.00,
                'reference_code' => 'Istanbul Reference 1',
                'currency_code' => 'Istanbul Currency 1'
            ]
        );
        FarmSurveyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Survey cash 2 · Salma Mansour Driftpost · Driftpost'],
            [
                'money_title' => 'Farm Survey cash 2 · Salma Mansour Driftpost · Driftpost',
                'issued_on' => '2026-12-19',
                'net_amount' => 556.00,
                'tax_amount' => 556.00,
                'reference_code' => 'Istanbul Reference 2',
                'currency_code' => 'Istanbul Currency 2'
            ]
        );
        FarmSurveyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Survey cash 3 · Farid Saleh Driftpost · Driftpost'],
            [
                'money_title' => 'Farm Survey cash 3 · Farid Saleh Driftpost · Driftpost',
                'issued_on' => '2026-12-20',
                'net_amount' => 580.00,
                'tax_amount' => 580.00,
                'reference_code' => 'Istanbul Reference 3',
                'currency_code' => 'Istanbul Currency 3'
            ]
        );
        FarmSurveyCash::query()->updateOrCreate(
            ['money_title' => 'Farm Survey cash 4 · Amira Mansour Driftpost · Driftpost'],
            [
                'money_title' => 'Farm Survey cash 4 · Amira Mansour Driftpost · Driftpost',
                'issued_on' => '2026-12-21',
                'net_amount' => 604.00,
                'tax_amount' => 604.00,
                'reference_code' => 'Istanbul Reference 4',
                'currency_code' => 'Istanbul Currency 4'
            ]
        );
        FarmSurveyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Survey crew 1 · Omar Saleh Driftpost · Driftpost'],
            [
                'crew_name' => 'Farm Survey crew 1 · Omar Saleh Driftpost · Driftpost',
                'shift_name' => 'open',
                'phone_no' => 'Istanbul Phone 1',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 1',
                'language_name' => 'Omar Saleh Driftpost'
            ]
        );
        FarmSurveyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Survey crew 2 · Layla Mansour Driftpost · Driftpost'],
            [
                'crew_name' => 'Farm Survey crew 2 · Layla Mansour Driftpost · Driftpost',
                'shift_name' => 'mid',
                'phone_no' => 'Istanbul Phone 2',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 2',
                'language_name' => 'Layla Mansour Driftpost'
            ]
        );
        FarmSurveyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Survey crew 3 · Hassan Saleh Driftpost · Driftpost'],
            [
                'crew_name' => 'Farm Survey crew 3 · Hassan Saleh Driftpost · Driftpost',
                'shift_name' => 'close',
                'phone_no' => 'Istanbul Phone 3',
                'overtime_ok' => true,
                'badge_code' => 'Istanbul Badge 3',
                'language_name' => 'Hassan Saleh Driftpost'
            ]
        );
        FarmSurveyCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Survey crew 4 · Yara Mansour Driftpost · Driftpost'],
            [
                'crew_name' => 'Farm Survey crew 4 · Yara Mansour Driftpost · Driftpost',
                'shift_name' => 'night',
                'phone_no' => 'Istanbul Phone 4',
                'overtime_ok' => false,
                'badge_code' => 'Istanbul Badge 4',
                'language_name' => 'Yara Mansour Driftpost'
            ]
        );
        FarmSurveySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Survey supply 1 · Karim Saleh Driftpost · Driftpost'],
            [
                'supplier_name' => 'Farm Survey supply 1 · Karim Saleh Driftpost · Driftpost',
                'sku_code' => 'Istanbul Supplier SKU 1',
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'contact_name' => 'Karim Saleh Driftpost',
                'warehouse_name' => 'Karim Saleh Driftpost'
            ]
        );
        FarmSurveySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Survey supply 2 · Hiba Mansour Driftpost · Driftpost'],
            [
                'supplier_name' => 'Farm Survey supply 2 · Hiba Mansour Driftpost · Driftpost',
                'sku_code' => 'Istanbul Supplier SKU 2',
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'contact_name' => 'Hiba Mansour Driftpost',
                'warehouse_name' => 'Hiba Mansour Driftpost'
            ]
        );
        FarmSurveySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Survey supply 3 · Samir Saleh Driftpost · Driftpost'],
            [
                'supplier_name' => 'Farm Survey supply 3 · Samir Saleh Driftpost · Driftpost',
                'sku_code' => 'Istanbul Supplier SKU 3',
                'next_delivery' => '2026-12-20',
                'preferred' => true,
                'contact_name' => 'Samir Saleh Driftpost',
                'warehouse_name' => 'Samir Saleh Driftpost'
            ]
        );
        FarmSurveySupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Survey supply 4 · Dina Mansour Driftpost · Driftpost'],
            [
                'supplier_name' => 'Farm Survey supply 4 · Dina Mansour Driftpost · Driftpost',
                'sku_code' => 'Istanbul Supplier SKU 4',
                'next_delivery' => '2026-12-21',
                'preferred' => false,
                'contact_name' => 'Dina Mansour Driftpost',
                'warehouse_name' => 'Dina Mansour Driftpost'
            ]
        );
        FarmSurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Survey diary 1 · Rashid Saleh Driftpost · Driftpost'],
            [
                'entry_title' => 'Farm Survey diary 1 · Rashid Saleh Driftpost · Driftpost',
                'happened_at' => '2026-12-18 08:15:00',
                'entry_body' => 'Farm Survey diary 1 · Rashid Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 565.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.',
                'minutes_spent' => 82,
                'public_flag' => true,
                'diary_note' => 'Farm Survey diary 1 · Rashid Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 565.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.'
            ]
        );
        FarmSurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Survey diary 2 · Salma Mansour Driftpost · Driftpost'],
            [
                'entry_title' => 'Farm Survey diary 2 · Salma Mansour Driftpost · Driftpost',
                'happened_at' => '2026-12-19 09:15:00',
                'entry_body' => 'Farm Survey diary 2 · Salma Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 589.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.',
                'minutes_spent' => 87,
                'public_flag' => false,
                'diary_note' => 'Farm Survey diary 2 · Salma Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 589.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.'
            ]
        );
        FarmSurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Survey diary 3 · Farid Saleh Driftpost · Driftpost'],
            [
                'entry_title' => 'Farm Survey diary 3 · Farid Saleh Driftpost · Driftpost',
                'happened_at' => '2026-12-20 10:15:00',
                'entry_body' => 'Farm Survey diary 3 · Farid Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 613.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.',
                'minutes_spent' => 2,
                'public_flag' => true,
                'diary_note' => 'Farm Survey diary 3 · Farid Saleh Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 613.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.'
            ]
        );
        FarmSurveyDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Survey diary 4 · Amira Mansour Driftpost · Driftpost'],
            [
                'entry_title' => 'Farm Survey diary 4 · Amira Mansour Driftpost · Driftpost',
                'happened_at' => '2026-12-21 11:15:00',
                'entry_body' => 'Farm Survey diary 4 · Amira Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 637.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.',
                'minutes_spent' => 7,
                'public_flag' => false,
                'diary_note' => 'Farm Survey diary 4 · Amira Mansour Driftpost · Driftpost is a agriculture row for Driftpost in Istanbul, Turkey. The amount on this row is 637.00 TRY. It belongs on the Diary · Driftpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-survey-open'],
            [
                'title' => 'How Driftpost opens Farm Survey',
                'excerpt' => 'In Istanbul, Driftpost runs Farm Survey as the daily book of the farm, from the first quote to the paid invoice.',
                'body' => 'Driftpost in Istanbul runs Farm Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-survey-monday'],
            [
                'title' => 'Farm Survey Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Survey, then Money · Driftpost, then Diary · Driftpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
