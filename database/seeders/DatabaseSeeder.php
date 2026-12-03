<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FuelTrackerRecord;
use App\Models\FuelTrackerParty;
use App\Models\FuelTrackerCash;
use App\Models\FuelTrackerCrew;
use App\Models\FuelTrackerSupply;
use App\Models\FuelTrackerDiary;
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
                'name' => 'Fieldline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6300000458',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fuel-tracker.test'],
            [
                'name' => 'Hana Kim Fieldline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+63000004581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@fuel-tracker.test'],
            [
                'name' => 'Kenji Park Fieldline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+63000004582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldline',
            'legal_name' => 'Fieldline Fuel Tracker',
            'tagline' => 'Fuel Tracker in Manila',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Philippines',
            'city' => 'Manila',
            'currency' => 'PHP',
            'address' => '558 Ayala Avenue, Manila, Philippines',
            'timezone' => 'Asia/Manila',
            'locale' => 'en_PH',
            'company_phone' => '+6300000458',
            'company_email' => 'hello@fuel-tracker.test',
            'whatsapp' => '6300000458',
            'service_area' => 'Manila, Philippines',
            'tax_name' => 'VAT',
            'tax_rate' => '12',
            'invoice_prefix' => 'FIEL-0458',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FuelTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Fuel Tracker record 1 · Hana Kim Fieldline · Fieldline'],
            [
                'unit_code' => 'Fuel Tracker record 1 · Hana Kim Fieldline · Fieldline',
                'plate_no' => 'Manila Plate 1',
                'delivered' => true,
                'run_note' => 'Fuel Tracker record 1 · Hana Kim Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 3942.00 PHP. It belongs on the Fuel Tracker book and is not reused by another application.',
                'money_amount' => 3942.00,
                'sequence_no' => 10
            ]
        );
        FuelTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Fuel Tracker record 2 · Kenji Park Fieldline · Fieldline'],
            [
                'unit_code' => 'Fuel Tracker record 2 · Kenji Park Fieldline · Fieldline',
                'plate_no' => 'Manila Plate 2',
                'delivered' => false,
                'run_note' => 'Fuel Tracker record 2 · Kenji Park Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 3966.00 PHP. It belongs on the Fuel Tracker book and is not reused by another application.',
                'money_amount' => 3966.00,
                'sequence_no' => 15
            ]
        );
        FuelTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Fuel Tracker record 3 · Mei Kim Fieldline · Fieldline'],
            [
                'unit_code' => 'Fuel Tracker record 3 · Mei Kim Fieldline · Fieldline',
                'plate_no' => 'Manila Plate 3',
                'delivered' => true,
                'run_note' => 'Fuel Tracker record 3 · Mei Kim Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 3990.00 PHP. It belongs on the Fuel Tracker book and is not reused by another application.',
                'money_amount' => 3990.00,
                'sequence_no' => 20
            ]
        );
        FuelTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Fuel Tracker record 4 · Sora Park Fieldline · Fieldline'],
            [
                'unit_code' => 'Fuel Tracker record 4 · Sora Park Fieldline · Fieldline',
                'plate_no' => 'Manila Plate 4',
                'delivered' => false,
                'run_note' => 'Fuel Tracker record 4 · Sora Park Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 4014.00 PHP. It belongs on the Fuel Tracker book and is not reused by another application.',
                'money_amount' => 4014.00,
                'sequence_no' => 25
            ]
        );
        FuelTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Fuel Tracker party 1 · Minh Kim Fieldline · Fieldline'],
            [
                'account_name' => 'Fuel Tracker party 1 · Minh Kim Fieldline · Fieldline',
                'contact_name' => 'Minh Kim Fieldline',
                'credit_ok' => true,
                'reference_code' => 'Manila Reference 1',
                'channel_name' => 'Minh Kim Fieldline',
                'external_ref' => 'Manila External reference 1'
            ]
        );
        FuelTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Fuel Tracker party 2 · Aya Park Fieldline · Fieldline'],
            [
                'account_name' => 'Fuel Tracker party 2 · Aya Park Fieldline · Fieldline',
                'contact_name' => 'Aya Park Fieldline',
                'credit_ok' => false,
                'reference_code' => 'Manila Reference 2',
                'channel_name' => 'Aya Park Fieldline',
                'external_ref' => 'Manila External reference 2'
            ]
        );
        FuelTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Fuel Tracker party 3 · Wei Kim Fieldline · Fieldline'],
            [
                'account_name' => 'Fuel Tracker party 3 · Wei Kim Fieldline · Fieldline',
                'contact_name' => 'Wei Kim Fieldline',
                'credit_ok' => true,
                'reference_code' => 'Manila Reference 3',
                'channel_name' => 'Wei Kim Fieldline',
                'external_ref' => 'Manila External reference 3'
            ]
        );
        FuelTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Fuel Tracker party 4 · Haruto Park Fieldline · Fieldline'],
            [
                'account_name' => 'Fuel Tracker party 4 · Haruto Park Fieldline · Fieldline',
                'contact_name' => 'Haruto Park Fieldline',
                'credit_ok' => false,
                'reference_code' => 'Manila Reference 4',
                'channel_name' => 'Haruto Park Fieldline',
                'external_ref' => 'Manila External reference 4'
            ]
        );
        FuelTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Fuel Tracker cash 1 · Linh Kim Fieldline · Fieldline'],
            [
                'money_title' => 'Fuel Tracker cash 1 · Linh Kim Fieldline · Fieldline',
                'payer_name' => 'Linh Kim Fieldline',
                'issued_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'paid_amount' => 3964.00,
                'reference_code' => 'Manila Reference 1'
            ]
        );
        FuelTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Fuel Tracker cash 2 · Jiwoo Park Fieldline · Fieldline'],
            [
                'money_title' => 'Fuel Tracker cash 2 · Jiwoo Park Fieldline · Fieldline',
                'payer_name' => 'Jiwoo Park Fieldline',
                'issued_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'paid_amount' => 3988.00,
                'reference_code' => 'Manila Reference 2'
            ]
        );
        FuelTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Fuel Tracker cash 3 · An Kim Fieldline · Fieldline'],
            [
                'money_title' => 'Fuel Tracker cash 3 · An Kim Fieldline · Fieldline',
                'payer_name' => 'An Kim Fieldline',
                'issued_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'paid_amount' => 4012.00,
                'reference_code' => 'Manila Reference 3'
            ]
        );
        FuelTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Fuel Tracker cash 4 · Riku Park Fieldline · Fieldline'],
            [
                'money_title' => 'Fuel Tracker cash 4 · Riku Park Fieldline · Fieldline',
                'payer_name' => 'Riku Park Fieldline',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'paid_amount' => 4036.00,
                'reference_code' => 'Manila Reference 4'
            ]
        );
        FuelTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Fuel Tracker crew 1 · Hana Kim Fieldline · Fieldline'],
            [
                'crew_name' => 'Fuel Tracker crew 1 · Hana Kim Fieldline · Fieldline',
                'role_title' => 'Manila Role title 1',
                'shift_name' => 'open',
                'hired_on' => '2026-12-27',
                'review_on' => '2026-12-27',
                'emergency_name' => 'Hana Kim Fieldline'
            ]
        );
        FuelTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Fuel Tracker crew 2 · Kenji Park Fieldline · Fieldline'],
            [
                'crew_name' => 'Fuel Tracker crew 2 · Kenji Park Fieldline · Fieldline',
                'role_title' => 'Manila Role title 2',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-01',
                'review_on' => '2026-12-01',
                'emergency_name' => 'Kenji Park Fieldline'
            ]
        );
        FuelTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Fuel Tracker crew 3 · Mei Kim Fieldline · Fieldline'],
            [
                'crew_name' => 'Fuel Tracker crew 3 · Mei Kim Fieldline · Fieldline',
                'role_title' => 'Manila Role title 3',
                'shift_name' => 'close',
                'hired_on' => '2026-12-02',
                'review_on' => '2026-12-02',
                'emergency_name' => 'Mei Kim Fieldline'
            ]
        );
        FuelTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Fuel Tracker crew 4 · Sora Park Fieldline · Fieldline'],
            [
                'crew_name' => 'Fuel Tracker crew 4 · Sora Park Fieldline · Fieldline',
                'role_title' => 'Manila Role title 4',
                'shift_name' => 'night',
                'hired_on' => '2026-12-03',
                'review_on' => '2026-12-03',
                'emergency_name' => 'Sora Park Fieldline'
            ]
        );
        FuelTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Fuel Tracker supply 1 · Minh Kim Fieldline · Fieldline'],
            [
                'supplier_name' => 'Fuel Tracker supply 1 · Minh Kim Fieldline · Fieldline',
                'item_name' => 'Minh Kim Fieldline',
                'sku_code' => 'Manila Supplier SKU 1',
                'supply_note' => 'Fuel Tracker supply 1 · Minh Kim Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 3986.00 PHP. It belongs on the Suppliers · Fuel Tracker book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 1',
                'currency_code' => 'Manila Currency 1'
            ]
        );
        FuelTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Fuel Tracker supply 2 · Aya Park Fieldline · Fieldline'],
            [
                'supplier_name' => 'Fuel Tracker supply 2 · Aya Park Fieldline · Fieldline',
                'item_name' => 'Aya Park Fieldline',
                'sku_code' => 'Manila Supplier SKU 2',
                'supply_note' => 'Fuel Tracker supply 2 · Aya Park Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 4010.00 PHP. It belongs on the Suppliers · Fuel Tracker book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 2',
                'currency_code' => 'Manila Currency 2'
            ]
        );
        FuelTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Fuel Tracker supply 3 · Wei Kim Fieldline · Fieldline'],
            [
                'supplier_name' => 'Fuel Tracker supply 3 · Wei Kim Fieldline · Fieldline',
                'item_name' => 'Wei Kim Fieldline',
                'sku_code' => 'Manila Supplier SKU 3',
                'supply_note' => 'Fuel Tracker supply 3 · Wei Kim Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 4034.00 PHP. It belongs on the Suppliers · Fuel Tracker book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 3',
                'currency_code' => 'Manila Currency 3'
            ]
        );
        FuelTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Fuel Tracker supply 4 · Haruto Park Fieldline · Fieldline'],
            [
                'supplier_name' => 'Fuel Tracker supply 4 · Haruto Park Fieldline · Fieldline',
                'item_name' => 'Haruto Park Fieldline',
                'sku_code' => 'Manila Supplier SKU 4',
                'supply_note' => 'Fuel Tracker supply 4 · Haruto Park Fieldline · Fieldline is a transport row for Fieldline in Manila, Philippines. The amount on this row is 4058.00 PHP. It belongs on the Suppliers · Fuel Tracker book and is not reused by another application.',
                'tax_number' => 'Manila Tax number 4',
                'currency_code' => 'Manila Currency 4'
            ]
        );
        FuelTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Fuel Tracker diary 1 · Linh Kim Fieldline · Fieldline'],
            [
                'entry_title' => 'Fuel Tracker diary 1 · Linh Kim Fieldline · Fieldline',
                'happened_on' => '2026-12-27',
                'owner_name' => 'Linh Kim Fieldline',
                'closed_flag' => true,
                'cost_impact' => 3997.00,
                'public_flag' => true
            ]
        );
        FuelTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Fuel Tracker diary 2 · Jiwoo Park Fieldline · Fieldline'],
            [
                'entry_title' => 'Fuel Tracker diary 2 · Jiwoo Park Fieldline · Fieldline',
                'happened_on' => '2026-12-01',
                'owner_name' => 'Jiwoo Park Fieldline',
                'closed_flag' => false,
                'cost_impact' => 4021.00,
                'public_flag' => false
            ]
        );
        FuelTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Fuel Tracker diary 3 · An Kim Fieldline · Fieldline'],
            [
                'entry_title' => 'Fuel Tracker diary 3 · An Kim Fieldline · Fieldline',
                'happened_on' => '2026-12-02',
                'owner_name' => 'An Kim Fieldline',
                'closed_flag' => true,
                'cost_impact' => 4045.00,
                'public_flag' => true
            ]
        );
        FuelTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Fuel Tracker diary 4 · Riku Park Fieldline · Fieldline'],
            [
                'entry_title' => 'Fuel Tracker diary 4 · Riku Park Fieldline · Fieldline',
                'happened_on' => '2026-12-03',
                'owner_name' => 'Riku Park Fieldline',
                'closed_flag' => false,
                'cost_impact' => 4069.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'fuel-tracker-open'],
            [
                'title' => 'How Fieldline opens Fuel Tracker',
                'excerpt' => 'In Manila, Fieldline runs Fuel Tracker as the daily book of the fleet, from the first quote to the paid invoice.',
                'body' => 'Fieldline in Manila runs Fuel Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'fuel-tracker-monday'],
            [
                'title' => 'Fuel Tracker Monday checklist',
                'category' => 'transport',
                'body' => 'Open Fuel Tracker, then Money · Fieldline, then Diary · Fieldline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
