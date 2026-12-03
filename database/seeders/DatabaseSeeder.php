<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationExtraRecord;
use App\Models\EducationExtraParty;
use App\Models\EducationExtraCash;
use App\Models\EducationExtraCrew;
use App\Models\EducationExtraSupply;
use App\Models\EducationExtraDiary;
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
                'name' => 'Fieldpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000908',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-extra.test'],
            [
                'name' => 'Amara Bello Fieldpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000009081',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-extra.test'],
            [
                'name' => 'Chika Diallo Fieldpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000009082',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldpoint',
            'legal_name' => 'Fieldpoint Education Extra',
            'tagline' => 'Education Extra in Addis Ababa',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '1008 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000908',
            'company_email' => 'hello@education-extra.test',
            'whatsapp' => '25100000908',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'FIEL-0908',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Education Extra record 1 · Amara Bello Fieldpoint · Fieldpoint'],
            [
                'job_title' => 'Education Extra record 1 · Amara Bello Fieldpoint · Fieldpoint',
                'booked_for' => '2026-12-18 08:15:00',
                'charge_amt' => 2892.00,
                'priority_band' => 'low',
                'location_name' => 'Amara Bello Fieldpoint',
                'window_end' => '2026-12-18 08:15:00'
            ]
        );
        EducationExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Education Extra record 2 · Chika Diallo Fieldpoint · Fieldpoint'],
            [
                'job_title' => 'Education Extra record 2 · Chika Diallo Fieldpoint · Fieldpoint',
                'booked_for' => '2026-12-19 09:15:00',
                'charge_amt' => 2916.00,
                'priority_band' => 'normal',
                'location_name' => 'Chika Diallo Fieldpoint',
                'window_end' => '2026-12-19 09:15:00'
            ]
        );
        EducationExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Education Extra record 3 · Kwame Bello Fieldpoint · Fieldpoint'],
            [
                'job_title' => 'Education Extra record 3 · Kwame Bello Fieldpoint · Fieldpoint',
                'booked_for' => '2026-12-20 10:15:00',
                'charge_amt' => 2940.00,
                'priority_band' => 'high',
                'location_name' => 'Kwame Bello Fieldpoint',
                'window_end' => '2026-12-20 10:15:00'
            ]
        );
        EducationExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Education Extra record 4 · Amina Diallo Fieldpoint · Fieldpoint'],
            [
                'job_title' => 'Education Extra record 4 · Amina Diallo Fieldpoint · Fieldpoint',
                'booked_for' => '2026-12-21 11:15:00',
                'charge_amt' => 2964.00,
                'priority_band' => 'urgent',
                'location_name' => 'Amina Diallo Fieldpoint',
                'window_end' => '2026-12-21 11:15:00'
            ]
        );
        EducationExtraParty::query()->updateOrCreate(
            ['account_name' => 'Education Extra party 1 · Jelani Bello Fieldpoint · Fieldpoint'],
            [
                'account_name' => 'Education Extra party 1 · Jelani Bello Fieldpoint · Fieldpoint',
                'phone_no' => 'Addis Ababa Phone 1',
                'city_name' => 'Jelani Bello Fieldpoint',
                'credit_ok' => true,
                'channel_name' => 'Jelani Bello Fieldpoint',
                'renewal_on' => '2026-12-18'
            ]
        );
        EducationExtraParty::query()->updateOrCreate(
            ['account_name' => 'Education Extra party 2 · Zuri Diallo Fieldpoint · Fieldpoint'],
            [
                'account_name' => 'Education Extra party 2 · Zuri Diallo Fieldpoint · Fieldpoint',
                'phone_no' => 'Addis Ababa Phone 2',
                'city_name' => 'Zuri Diallo Fieldpoint',
                'credit_ok' => false,
                'channel_name' => 'Zuri Diallo Fieldpoint',
                'renewal_on' => '2026-12-19'
            ]
        );
        EducationExtraParty::query()->updateOrCreate(
            ['account_name' => 'Education Extra party 3 · Kofi Bello Fieldpoint · Fieldpoint'],
            [
                'account_name' => 'Education Extra party 3 · Kofi Bello Fieldpoint · Fieldpoint',
                'phone_no' => 'Addis Ababa Phone 3',
                'city_name' => 'Kofi Bello Fieldpoint',
                'credit_ok' => true,
                'channel_name' => 'Kofi Bello Fieldpoint',
                'renewal_on' => '2026-12-20'
            ]
        );
        EducationExtraParty::query()->updateOrCreate(
            ['account_name' => 'Education Extra party 4 · Ayo Diallo Fieldpoint · Fieldpoint'],
            [
                'account_name' => 'Education Extra party 4 · Ayo Diallo Fieldpoint · Fieldpoint',
                'phone_no' => 'Addis Ababa Phone 4',
                'city_name' => 'Ayo Diallo Fieldpoint',
                'credit_ok' => false,
                'channel_name' => 'Ayo Diallo Fieldpoint',
                'renewal_on' => '2026-12-21'
            ]
        );
        EducationExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Education Extra cash 1 · Imani Bello Fieldpoint · Fieldpoint'],
            [
                'reference_code' => 'Education Extra cash 1 · Imani Bello Fieldpoint · Fieldpoint',
                'chase_on' => '2026-12-18',
                'currency_code' => 'Addis Ababa Currency 1',
                'tax_amount' => 2914.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        EducationExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Education Extra cash 2 · Thabo Diallo Fieldpoint · Fieldpoint'],
            [
                'reference_code' => 'Education Extra cash 2 · Thabo Diallo Fieldpoint · Fieldpoint',
                'chase_on' => '2026-12-19',
                'currency_code' => 'Addis Ababa Currency 2',
                'tax_amount' => 2938.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        EducationExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Education Extra cash 3 · Nia Bello Fieldpoint · Fieldpoint'],
            [
                'reference_code' => 'Education Extra cash 3 · Nia Bello Fieldpoint · Fieldpoint',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Addis Ababa Currency 3',
                'tax_amount' => 2962.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        EducationExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Education Extra cash 4 · Sefu Diallo Fieldpoint · Fieldpoint'],
            [
                'reference_code' => 'Education Extra cash 4 · Sefu Diallo Fieldpoint · Fieldpoint',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Addis Ababa Currency 4',
                'tax_amount' => 2986.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        EducationExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Education Extra crew 1 · Amara Bello Fieldpoint · Fieldpoint'],
            [
                'station_name' => 'Education Extra crew 1 · Amara Bello Fieldpoint · Fieldpoint',
                'skill_name' => 'Amara Bello Fieldpoint',
                'overtime_ok' => true,
                'crew_note' => 'Education Extra crew 1 · Amara Bello Fieldpoint · Fieldpoint is a local business row for Fieldpoint in Addis Ababa, Ethiopia. The amount on this row is 2925.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'hours_week' => 10,
                'active_crew' => true
            ]
        );
        EducationExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Education Extra crew 2 · Chika Diallo Fieldpoint · Fieldpoint'],
            [
                'station_name' => 'Education Extra crew 2 · Chika Diallo Fieldpoint · Fieldpoint',
                'skill_name' => 'Chika Diallo Fieldpoint',
                'overtime_ok' => false,
                'crew_note' => 'Education Extra crew 2 · Chika Diallo Fieldpoint · Fieldpoint is a local business row for Fieldpoint in Addis Ababa, Ethiopia. The amount on this row is 2949.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'hours_week' => 15,
                'active_crew' => false
            ]
        );
        EducationExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Education Extra crew 3 · Kwame Bello Fieldpoint · Fieldpoint'],
            [
                'station_name' => 'Education Extra crew 3 · Kwame Bello Fieldpoint · Fieldpoint',
                'skill_name' => 'Kwame Bello Fieldpoint',
                'overtime_ok' => true,
                'crew_note' => 'Education Extra crew 3 · Kwame Bello Fieldpoint · Fieldpoint is a local business row for Fieldpoint in Addis Ababa, Ethiopia. The amount on this row is 2973.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'hours_week' => 20,
                'active_crew' => true
            ]
        );
        EducationExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Education Extra crew 4 · Amina Diallo Fieldpoint · Fieldpoint'],
            [
                'station_name' => 'Education Extra crew 4 · Amina Diallo Fieldpoint · Fieldpoint',
                'skill_name' => 'Amina Diallo Fieldpoint',
                'overtime_ok' => false,
                'crew_note' => 'Education Extra crew 4 · Amina Diallo Fieldpoint · Fieldpoint is a local business row for Fieldpoint in Addis Ababa, Ethiopia. The amount on this row is 2997.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'hours_week' => 25,
                'active_crew' => false
            ]
        );
        EducationExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Extra supply 1 · Jelani Bello Fieldpoint · Fieldpoint'],
            [
                'contact_name' => 'Education Extra supply 1 · Jelani Bello Fieldpoint · Fieldpoint',
                'min_order' => 10,
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Bello Fieldpoint',
                'tax_number' => 'Addis Ababa Tax number 1',
                'preferred' => true
            ]
        );
        EducationExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Extra supply 2 · Zuri Diallo Fieldpoint · Fieldpoint'],
            [
                'contact_name' => 'Education Extra supply 2 · Zuri Diallo Fieldpoint · Fieldpoint',
                'min_order' => 15,
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Diallo Fieldpoint',
                'tax_number' => 'Addis Ababa Tax number 2',
                'preferred' => false
            ]
        );
        EducationExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Extra supply 3 · Kofi Bello Fieldpoint · Fieldpoint'],
            [
                'contact_name' => 'Education Extra supply 3 · Kofi Bello Fieldpoint · Fieldpoint',
                'min_order' => 20,
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Bello Fieldpoint',
                'tax_number' => 'Addis Ababa Tax number 3',
                'preferred' => true
            ]
        );
        EducationExtraSupply::query()->updateOrCreate(
            ['contact_name' => 'Education Extra supply 4 · Ayo Diallo Fieldpoint · Fieldpoint'],
            [
                'contact_name' => 'Education Extra supply 4 · Ayo Diallo Fieldpoint · Fieldpoint',
                'min_order' => 25,
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Diallo Fieldpoint',
                'tax_number' => 'Addis Ababa Tax number 4',
                'preferred' => false
            ]
        );
        EducationExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Education Extra diary 1 · Imani Bello Fieldpoint · Fieldpoint'],
            [
                'entry_title' => 'Education Extra diary 1 · Imani Bello Fieldpoint · Fieldpoint',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 08:15:00',
                'owner_name' => 'Imani Bello Fieldpoint',
                'minutes_spent' => 10,
                'next_step' => 'Addis Ababa Next step 1'
            ]
        );
        EducationExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Education Extra diary 2 · Thabo Diallo Fieldpoint · Fieldpoint'],
            [
                'entry_title' => 'Education Extra diary 2 · Thabo Diallo Fieldpoint · Fieldpoint',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 09:15:00',
                'owner_name' => 'Thabo Diallo Fieldpoint',
                'minutes_spent' => 15,
                'next_step' => 'Addis Ababa Next step 2'
            ]
        );
        EducationExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Education Extra diary 3 · Nia Bello Fieldpoint · Fieldpoint'],
            [
                'entry_title' => 'Education Extra diary 3 · Nia Bello Fieldpoint · Fieldpoint',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 10:15:00',
                'owner_name' => 'Nia Bello Fieldpoint',
                'minutes_spent' => 20,
                'next_step' => 'Addis Ababa Next step 3'
            ]
        );
        EducationExtraDiary::query()->updateOrCreate(
            ['entry_title' => 'Education Extra diary 4 · Sefu Diallo Fieldpoint · Fieldpoint'],
            [
                'entry_title' => 'Education Extra diary 4 · Sefu Diallo Fieldpoint · Fieldpoint',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 11:15:00',
                'owner_name' => 'Sefu Diallo Fieldpoint',
                'minutes_spent' => 25,
                'next_step' => 'Addis Ababa Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-extra-open'],
            [
                'title' => 'How Fieldpoint opens Education Extra',
                'excerpt' => 'Education Extra at Fieldpoint is how a Addis Ababa desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fieldpoint in Addis Ababa runs Education Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-extra-monday'],
            [
                'title' => 'Education Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Education Extra, then Money · Fieldpoint, then Diary · Fieldpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
