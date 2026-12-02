<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailPaymentTrackerRecord;
use App\Models\RetailPaymentTrackerParty;
use App\Models\RetailPaymentTrackerCash;
use App\Models\RetailPaymentTrackerCrew;
use App\Models\RetailPaymentTrackerSupply;
use App\Models\RetailPaymentTrackerDiary;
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
                'name' => 'Riverworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000061',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-payment-tracker.test'],
            [
                'name' => 'Elena Berg Riverworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000000611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-payment-tracker.test'],
            [
                'name' => 'Jonas Rossi Riverworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000000612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverworks',
            'legal_name' => 'Riverworks Retail Payment Tracker',
            'tagline' => 'Retail Payment Tracker in Berlin',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '161 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000061',
            'company_email' => 'hello@retail-payment-tracker.test',
            'whatsapp' => '4900000061',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'RIVE-0061',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailPaymentTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Payment Tracker record 1 · Elena Berg Riverworks · Riverworks'],
            [
                'counter_name' => 'Retail Payment Tracker record 1 · Elena Berg Riverworks · Riverworks',
                'sku_code' => 'Berlin SKU 1',
                'aisle_code' => 'Berlin Aisle 1',
                'floor_note' => 'Retail Payment Tracker record 1 · Elena Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1199.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-08',
                'condition_note' => 'Retail Payment Tracker record 1 · Elena Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1199.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Payment Tracker record 2 · Jonas Rossi Riverworks · Riverworks'],
            [
                'counter_name' => 'Retail Payment Tracker record 2 · Jonas Rossi Riverworks · Riverworks',
                'sku_code' => 'Berlin SKU 2',
                'aisle_code' => 'Berlin Aisle 2',
                'floor_note' => 'Retail Payment Tracker record 2 · Jonas Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1223.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-09',
                'condition_note' => 'Retail Payment Tracker record 2 · Jonas Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1223.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Payment Tracker record 3 · Ines Berg Riverworks · Riverworks'],
            [
                'counter_name' => 'Retail Payment Tracker record 3 · Ines Berg Riverworks · Riverworks',
                'sku_code' => 'Berlin SKU 3',
                'aisle_code' => 'Berlin Aisle 3',
                'floor_note' => 'Retail Payment Tracker record 3 · Ines Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1247.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-10',
                'condition_note' => 'Retail Payment Tracker record 3 · Ines Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1247.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Payment Tracker record 4 · Hugo Rossi Riverworks · Riverworks'],
            [
                'counter_name' => 'Retail Payment Tracker record 4 · Hugo Rossi Riverworks · Riverworks',
                'sku_code' => 'Berlin SKU 4',
                'aisle_code' => 'Berlin Aisle 4',
                'floor_note' => 'Retail Payment Tracker record 4 · Hugo Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1271.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-11',
                'condition_note' => 'Retail Payment Tracker record 4 · Hugo Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1271.00 EUR. It belongs on the Retail Payment Tracker book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payment Tracker party 1 · Greta Berg Riverworks · Riverworks'],
            [
                'shopper_name' => 'Retail Payment Tracker party 1 · Greta Berg Riverworks · Riverworks',
                'loyalty_code' => 'Berlin Loyalty code 1',
                'visit_count' => 63,
                'last_visit_on' => '2026-12-08',
                'since_on' => '2026-12-08',
                'location_name' => 'Greta Berg Riverworks'
            ]
        );
        RetailPaymentTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payment Tracker party 2 · Luca Rossi Riverworks · Riverworks'],
            [
                'shopper_name' => 'Retail Payment Tracker party 2 · Luca Rossi Riverworks · Riverworks',
                'loyalty_code' => 'Berlin Loyalty code 2',
                'visit_count' => 68,
                'last_visit_on' => '2026-12-09',
                'since_on' => '2026-12-09',
                'location_name' => 'Luca Rossi Riverworks'
            ]
        );
        RetailPaymentTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payment Tracker party 3 · Freya Berg Riverworks · Riverworks'],
            [
                'shopper_name' => 'Retail Payment Tracker party 3 · Freya Berg Riverworks · Riverworks',
                'loyalty_code' => 'Berlin Loyalty code 3',
                'visit_count' => 73,
                'last_visit_on' => '2026-12-10',
                'since_on' => '2026-12-10',
                'location_name' => 'Freya Berg Riverworks'
            ]
        );
        RetailPaymentTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payment Tracker party 4 · Mateo Rossi Riverworks · Riverworks'],
            [
                'shopper_name' => 'Retail Payment Tracker party 4 · Mateo Rossi Riverworks · Riverworks',
                'loyalty_code' => 'Berlin Loyalty code 4',
                'visit_count' => 78,
                'last_visit_on' => '2026-12-11',
                'since_on' => '2026-12-11',
                'location_name' => 'Mateo Rossi Riverworks'
            ]
        );
        RetailPaymentTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payment Tracker cash 1 · Clara Berg Riverworks · Riverworks'],
            [
                'money_title' => 'Retail Payment Tracker cash 1 · Clara Berg Riverworks · Riverworks',
                'issued_on' => '2026-12-08',
                'net_amount' => 1221.00,
                'paid_amount' => 1221.00,
                'reference_code' => 'Berlin Reference 1',
                'receipt_sent' => true
            ]
        );
        RetailPaymentTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payment Tracker cash 2 · Soren Rossi Riverworks · Riverworks'],
            [
                'money_title' => 'Retail Payment Tracker cash 2 · Soren Rossi Riverworks · Riverworks',
                'issued_on' => '2026-12-09',
                'net_amount' => 1245.00,
                'paid_amount' => 1245.00,
                'reference_code' => 'Berlin Reference 2',
                'receipt_sent' => false
            ]
        );
        RetailPaymentTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payment Tracker cash 3 · Petra Berg Riverworks · Riverworks'],
            [
                'money_title' => 'Retail Payment Tracker cash 3 · Petra Berg Riverworks · Riverworks',
                'issued_on' => '2026-12-10',
                'net_amount' => 1269.00,
                'paid_amount' => 1269.00,
                'reference_code' => 'Berlin Reference 3',
                'receipt_sent' => true
            ]
        );
        RetailPaymentTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payment Tracker cash 4 · Nolan Rossi Riverworks · Riverworks'],
            [
                'money_title' => 'Retail Payment Tracker cash 4 · Nolan Rossi Riverworks · Riverworks',
                'issued_on' => '2026-12-11',
                'net_amount' => 1293.00,
                'paid_amount' => 1293.00,
                'reference_code' => 'Berlin Reference 4',
                'receipt_sent' => false
            ]
        );
        RetailPaymentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payment Tracker crew 1 · Elena Berg Riverworks · Riverworks'],
            [
                'crew_name' => 'Retail Payment Tracker crew 1 · Elena Berg Riverworks · Riverworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-08',
                'hours_week' => 63,
                'overtime_ok' => true,
                'crew_note' => 'Retail Payment Tracker crew 1 · Elena Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1232.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payment Tracker crew 2 · Jonas Rossi Riverworks · Riverworks'],
            [
                'crew_name' => 'Retail Payment Tracker crew 2 · Jonas Rossi Riverworks · Riverworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-09',
                'hours_week' => 68,
                'overtime_ok' => false,
                'crew_note' => 'Retail Payment Tracker crew 2 · Jonas Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1256.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payment Tracker crew 3 · Ines Berg Riverworks · Riverworks'],
            [
                'crew_name' => 'Retail Payment Tracker crew 3 · Ines Berg Riverworks · Riverworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-10',
                'hours_week' => 73,
                'overtime_ok' => true,
                'crew_note' => 'Retail Payment Tracker crew 3 · Ines Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1280.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payment Tracker crew 4 · Hugo Rossi Riverworks · Riverworks'],
            [
                'crew_name' => 'Retail Payment Tracker crew 4 · Hugo Rossi Riverworks · Riverworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-11',
                'hours_week' => 78,
                'overtime_ok' => false,
                'crew_note' => 'Retail Payment Tracker crew 4 · Hugo Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1304.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payment Tracker supply 1 · Greta Berg Riverworks · Riverworks'],
            [
                'supplier_name' => 'Retail Payment Tracker supply 1 · Greta Berg Riverworks · Riverworks',
                'sku_code' => 'Berlin Supplier SKU 1',
                'next_delivery' => '2026-12-08',
                'contact_name' => 'Greta Berg Riverworks',
                'contract_until' => '2026-12-08',
                'currency_code' => 'Berlin Currency 1'
            ]
        );
        RetailPaymentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payment Tracker supply 2 · Luca Rossi Riverworks · Riverworks'],
            [
                'supplier_name' => 'Retail Payment Tracker supply 2 · Luca Rossi Riverworks · Riverworks',
                'sku_code' => 'Berlin Supplier SKU 2',
                'next_delivery' => '2026-12-09',
                'contact_name' => 'Luca Rossi Riverworks',
                'contract_until' => '2026-12-09',
                'currency_code' => 'Berlin Currency 2'
            ]
        );
        RetailPaymentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payment Tracker supply 3 · Freya Berg Riverworks · Riverworks'],
            [
                'supplier_name' => 'Retail Payment Tracker supply 3 · Freya Berg Riverworks · Riverworks',
                'sku_code' => 'Berlin Supplier SKU 3',
                'next_delivery' => '2026-12-10',
                'contact_name' => 'Freya Berg Riverworks',
                'contract_until' => '2026-12-10',
                'currency_code' => 'Berlin Currency 3'
            ]
        );
        RetailPaymentTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payment Tracker supply 4 · Mateo Rossi Riverworks · Riverworks'],
            [
                'supplier_name' => 'Retail Payment Tracker supply 4 · Mateo Rossi Riverworks · Riverworks',
                'sku_code' => 'Berlin Supplier SKU 4',
                'next_delivery' => '2026-12-11',
                'contact_name' => 'Mateo Rossi Riverworks',
                'contract_until' => '2026-12-11',
                'currency_code' => 'Berlin Currency 4'
            ]
        );
        RetailPaymentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payment Tracker diary 1 · Clara Berg Riverworks · Riverworks'],
            [
                'entry_title' => 'Retail Payment Tracker diary 1 · Clara Berg Riverworks · Riverworks',
                'happened_at' => '2026-12-08 08:15:00',
                'severity' => 'info',
                'minutes_spent' => 63,
                'public_flag' => true,
                'diary_note' => 'Retail Payment Tracker diary 1 · Clara Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1254.00 EUR. It belongs on the Diary · Riverworks book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payment Tracker diary 2 · Soren Rossi Riverworks · Riverworks'],
            [
                'entry_title' => 'Retail Payment Tracker diary 2 · Soren Rossi Riverworks · Riverworks',
                'happened_at' => '2026-12-09 09:15:00',
                'severity' => 'watch',
                'minutes_spent' => 68,
                'public_flag' => false,
                'diary_note' => 'Retail Payment Tracker diary 2 · Soren Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1278.00 EUR. It belongs on the Diary · Riverworks book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payment Tracker diary 3 · Petra Berg Riverworks · Riverworks'],
            [
                'entry_title' => 'Retail Payment Tracker diary 3 · Petra Berg Riverworks · Riverworks',
                'happened_at' => '2026-12-10 10:15:00',
                'severity' => 'act',
                'minutes_spent' => 73,
                'public_flag' => true,
                'diary_note' => 'Retail Payment Tracker diary 3 · Petra Berg Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1302.00 EUR. It belongs on the Diary · Riverworks book and is not reused by another application.'
            ]
        );
        RetailPaymentTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payment Tracker diary 4 · Nolan Rossi Riverworks · Riverworks'],
            [
                'entry_title' => 'Retail Payment Tracker diary 4 · Nolan Rossi Riverworks · Riverworks',
                'happened_at' => '2026-12-11 11:15:00',
                'severity' => 'stop',
                'minutes_spent' => 78,
                'public_flag' => false,
                'diary_note' => 'Retail Payment Tracker diary 4 · Nolan Rossi Riverworks · Riverworks is a retail row for Riverworks in Berlin, Germany. The amount on this row is 1326.00 EUR. It belongs on the Diary · Riverworks book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-payment-tracker-open'],
            [
                'title' => 'How Riverworks opens Retail Payment Tracker',
                'excerpt' => 'Open Riverworks when the shop in Berlin needs Retail Payment Tracker handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Riverworks in Berlin runs Retail Payment Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-payment-tracker-monday'],
            [
                'title' => 'Retail Payment Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Payment Tracker, then Money · Riverworks, then Diary · Riverworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
