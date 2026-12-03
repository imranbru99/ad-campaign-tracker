<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AdCampaignTrackerRecord;
use App\Models\AdCampaignTrackerParty;
use App\Models\AdCampaignTrackerCash;
use App\Models\AdCampaignTrackerCrew;
use App\Models\AdCampaignTrackerSupply;
use App\Models\AdCampaignTrackerDiary;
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
                'name' => 'Brightfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000656',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ad-campaign-tracker.test'],
            [
                'name' => 'Mateo Pereira Brightfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000006561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@ad-campaign-tracker.test'],
            [
                'name' => 'Sofia Silva Brightfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000006562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightfield',
            'legal_name' => 'Brightfield Ad Campaign Tracker',
            'tagline' => 'Ad Campaign Tracker in Santiago',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '756 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000656',
            'company_email' => 'hello@ad-campaign-tracker.test',
            'whatsapp' => '5600000656',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'BRIG-0656',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AdCampaignTrackerRecord::query()->updateOrCreate(
            ['matter_code' => 'Ad Campaign Tracker record 1 · Mateo Pereira Brightfield · Brightfield'],
            [
                'matter_code' => 'Ad Campaign Tracker record 1 · Mateo Pereira Brightfield · Brightfield',
                'opened_on' => '2026-12-09',
                'hours_logged' => 2904.00,
                'billable' => true,
                'money_amount' => 2904.00,
                'balance_due' => 2904.00
            ]
        );
        AdCampaignTrackerRecord::query()->updateOrCreate(
            ['matter_code' => 'Ad Campaign Tracker record 2 · Sofia Silva Brightfield · Brightfield'],
            [
                'matter_code' => 'Ad Campaign Tracker record 2 · Sofia Silva Brightfield · Brightfield',
                'opened_on' => '2026-12-10',
                'hours_logged' => 2928.00,
                'billable' => false,
                'money_amount' => 2928.00,
                'balance_due' => 2928.00
            ]
        );
        AdCampaignTrackerRecord::query()->updateOrCreate(
            ['matter_code' => 'Ad Campaign Tracker record 3 · Camila Pereira Brightfield · Brightfield'],
            [
                'matter_code' => 'Ad Campaign Tracker record 3 · Camila Pereira Brightfield · Brightfield',
                'opened_on' => '2026-12-11',
                'hours_logged' => 2952.00,
                'billable' => true,
                'money_amount' => 2952.00,
                'balance_due' => 2952.00
            ]
        );
        AdCampaignTrackerRecord::query()->updateOrCreate(
            ['matter_code' => 'Ad Campaign Tracker record 4 · Andre Silva Brightfield · Brightfield'],
            [
                'matter_code' => 'Ad Campaign Tracker record 4 · Andre Silva Brightfield · Brightfield',
                'opened_on' => '2026-12-12',
                'hours_logged' => 2976.00,
                'billable' => false,
                'money_amount' => 2976.00,
                'balance_due' => 2976.00
            ]
        );
        AdCampaignTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Ad Campaign Tracker party 1 · Lucia Pereira Brightfield · Brightfield'],
            [
                'account_name' => 'Ad Campaign Tracker party 1 · Lucia Pereira Brightfield · Brightfield',
                'contact_name' => 'Lucia Pereira Brightfield',
                'owner_name' => 'Lucia Pereira Brightfield',
                'due_on' => '2026-12-09',
                'money_amount' => 2915.00,
                'window_end' => '2026-12-09 08:15:00'
            ]
        );
        AdCampaignTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Ad Campaign Tracker party 2 · Diego Silva Brightfield · Brightfield'],
            [
                'account_name' => 'Ad Campaign Tracker party 2 · Diego Silva Brightfield · Brightfield',
                'contact_name' => 'Diego Silva Brightfield',
                'owner_name' => 'Diego Silva Brightfield',
                'due_on' => '2026-12-10',
                'money_amount' => 2939.00,
                'window_end' => '2026-12-10 09:15:00'
            ]
        );
        AdCampaignTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Ad Campaign Tracker party 3 · Valentina Pereira Brightfield · Brightfield'],
            [
                'account_name' => 'Ad Campaign Tracker party 3 · Valentina Pereira Brightfield · Brightfield',
                'contact_name' => 'Valentina Pereira Brightfield',
                'owner_name' => 'Valentina Pereira Brightfield',
                'due_on' => '2026-12-11',
                'money_amount' => 2963.00,
                'window_end' => '2026-12-11 10:15:00'
            ]
        );
        AdCampaignTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Ad Campaign Tracker party 4 · Noah Silva Brightfield · Brightfield'],
            [
                'account_name' => 'Ad Campaign Tracker party 4 · Noah Silva Brightfield · Brightfield',
                'contact_name' => 'Noah Silva Brightfield',
                'owner_name' => 'Noah Silva Brightfield',
                'due_on' => '2026-12-12',
                'money_amount' => 2987.00,
                'window_end' => '2026-12-12 11:15:00'
            ]
        );
        AdCampaignTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Ad Campaign Tracker cash 1 · Isabella Pereira Brightfield · Brightfield'],
            [
                'payer_name' => 'Ad Campaign Tracker cash 1 · Isabella Pereira Brightfield · Brightfield',
                'issued_on' => '2026-12-09',
                'tax_amount' => 2926.00,
                'paid_amount' => 2926.00,
                'method_name' => 'cash',
                'reference_code' => 'Santiago Reference 1'
            ]
        );
        AdCampaignTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Ad Campaign Tracker cash 2 · Leo Silva Brightfield · Brightfield'],
            [
                'payer_name' => 'Ad Campaign Tracker cash 2 · Leo Silva Brightfield · Brightfield',
                'issued_on' => '2026-12-10',
                'tax_amount' => 2950.00,
                'paid_amount' => 2950.00,
                'method_name' => 'card',
                'reference_code' => 'Santiago Reference 2'
            ]
        );
        AdCampaignTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Ad Campaign Tracker cash 3 · Maya Pereira Brightfield · Brightfield'],
            [
                'payer_name' => 'Ad Campaign Tracker cash 3 · Maya Pereira Brightfield · Brightfield',
                'issued_on' => '2026-12-11',
                'tax_amount' => 2974.00,
                'paid_amount' => 2974.00,
                'method_name' => 'transfer',
                'reference_code' => 'Santiago Reference 3'
            ]
        );
        AdCampaignTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Ad Campaign Tracker cash 4 · Owen Silva Brightfield · Brightfield'],
            [
                'payer_name' => 'Ad Campaign Tracker cash 4 · Owen Silva Brightfield · Brightfield',
                'issued_on' => '2026-12-12',
                'tax_amount' => 2998.00,
                'paid_amount' => 2998.00,
                'method_name' => 'credit',
                'reference_code' => 'Santiago Reference 4'
            ]
        );
        AdCampaignTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Ad Campaign Tracker crew 1 · Mateo Pereira Brightfield · Brightfield'],
            [
                'role_title' => 'Ad Campaign Tracker crew 1 · Mateo Pereira Brightfield · Brightfield',
                'shift_name' => 'open',
                'hours_week' => 28,
                'active_crew' => true,
                'skill_name' => 'Mateo Pereira Brightfield',
                'language_name' => 'Mateo Pereira Brightfield'
            ]
        );
        AdCampaignTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Ad Campaign Tracker crew 2 · Sofia Silva Brightfield · Brightfield'],
            [
                'role_title' => 'Ad Campaign Tracker crew 2 · Sofia Silva Brightfield · Brightfield',
                'shift_name' => 'mid',
                'hours_week' => 33,
                'active_crew' => false,
                'skill_name' => 'Sofia Silva Brightfield',
                'language_name' => 'Sofia Silva Brightfield'
            ]
        );
        AdCampaignTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Ad Campaign Tracker crew 3 · Camila Pereira Brightfield · Brightfield'],
            [
                'role_title' => 'Ad Campaign Tracker crew 3 · Camila Pereira Brightfield · Brightfield',
                'shift_name' => 'close',
                'hours_week' => 38,
                'active_crew' => true,
                'skill_name' => 'Camila Pereira Brightfield',
                'language_name' => 'Camila Pereira Brightfield'
            ]
        );
        AdCampaignTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Ad Campaign Tracker crew 4 · Andre Silva Brightfield · Brightfield'],
            [
                'role_title' => 'Ad Campaign Tracker crew 4 · Andre Silva Brightfield · Brightfield',
                'shift_name' => 'night',
                'hours_week' => 43,
                'active_crew' => false,
                'skill_name' => 'Andre Silva Brightfield',
                'language_name' => 'Andre Silva Brightfield'
            ]
        );
        AdCampaignTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Ad Campaign Tracker supply 1 · Lucia Pereira Brightfield · Brightfield'],
            [
                'item_name' => 'Ad Campaign Tracker supply 1 · Lucia Pereira Brightfield · Brightfield',
                'sku_code' => 'Santiago Supplier SKU 1',
                'contact_name' => 'Lucia Pereira Brightfield',
                'min_order' => 28,
                'contract_until' => '2026-12-09',
                'tax_number' => 'Santiago Tax number 1'
            ]
        );
        AdCampaignTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Ad Campaign Tracker supply 2 · Diego Silva Brightfield · Brightfield'],
            [
                'item_name' => 'Ad Campaign Tracker supply 2 · Diego Silva Brightfield · Brightfield',
                'sku_code' => 'Santiago Supplier SKU 2',
                'contact_name' => 'Diego Silva Brightfield',
                'min_order' => 33,
                'contract_until' => '2026-12-10',
                'tax_number' => 'Santiago Tax number 2'
            ]
        );
        AdCampaignTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Ad Campaign Tracker supply 3 · Valentina Pereira Brightfield · Brightfield'],
            [
                'item_name' => 'Ad Campaign Tracker supply 3 · Valentina Pereira Brightfield · Brightfield',
                'sku_code' => 'Santiago Supplier SKU 3',
                'contact_name' => 'Valentina Pereira Brightfield',
                'min_order' => 38,
                'contract_until' => '2026-12-11',
                'tax_number' => 'Santiago Tax number 3'
            ]
        );
        AdCampaignTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Ad Campaign Tracker supply 4 · Noah Silva Brightfield · Brightfield'],
            [
                'item_name' => 'Ad Campaign Tracker supply 4 · Noah Silva Brightfield · Brightfield',
                'sku_code' => 'Santiago Supplier SKU 4',
                'contact_name' => 'Noah Silva Brightfield',
                'min_order' => 43,
                'contract_until' => '2026-12-12',
                'tax_number' => 'Santiago Tax number 4'
            ]
        );
        AdCampaignTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Ad Campaign Tracker diary 1 · Isabella Pereira Brightfield · Brightfield'],
            [
                'owner_name' => 'Ad Campaign Tracker diary 1 · Isabella Pereira Brightfield · Brightfield',
                'location_name' => 'Isabella Pereira Brightfield',
                'closed_flag' => true,
                'witness_name' => 'Isabella Pereira Brightfield',
                'next_step' => 'Santiago Next step 1',
                'happened_on' => '2026-12-09'
            ]
        );
        AdCampaignTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Ad Campaign Tracker diary 2 · Leo Silva Brightfield · Brightfield'],
            [
                'owner_name' => 'Ad Campaign Tracker diary 2 · Leo Silva Brightfield · Brightfield',
                'location_name' => 'Leo Silva Brightfield',
                'closed_flag' => false,
                'witness_name' => 'Leo Silva Brightfield',
                'next_step' => 'Santiago Next step 2',
                'happened_on' => '2026-12-10'
            ]
        );
        AdCampaignTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Ad Campaign Tracker diary 3 · Maya Pereira Brightfield · Brightfield'],
            [
                'owner_name' => 'Ad Campaign Tracker diary 3 · Maya Pereira Brightfield · Brightfield',
                'location_name' => 'Maya Pereira Brightfield',
                'closed_flag' => true,
                'witness_name' => 'Maya Pereira Brightfield',
                'next_step' => 'Santiago Next step 3',
                'happened_on' => '2026-12-11'
            ]
        );
        AdCampaignTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Ad Campaign Tracker diary 4 · Owen Silva Brightfield · Brightfield'],
            [
                'owner_name' => 'Ad Campaign Tracker diary 4 · Owen Silva Brightfield · Brightfield',
                'location_name' => 'Owen Silva Brightfield',
                'closed_flag' => false,
                'witness_name' => 'Owen Silva Brightfield',
                'next_step' => 'Santiago Next step 4',
                'happened_on' => '2026-12-12'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'ad-campaign-tracker-open'],
            [
                'title' => 'How Brightfield opens Ad Campaign Tracker',
                'excerpt' => 'Brightfield in Santiago: For professional services in Santiago, Brightfield uses Ad Campaign Tracker instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Brightfield in Santiago runs Ad Campaign Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'ad-campaign-tracker-monday'],
            [
                'title' => 'Ad Campaign Tracker Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Ad Campaign Tracker, then Money · Brightfield, then Diary · Brightfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
