<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DeliveryTrackerManufacturingRecord;
use App\Models\DeliveryTrackerManufacturingParty;
use App\Models\DeliveryTrackerManufacturingCash;
use App\Models\DeliveryTrackerManufacturingCrew;
use App\Models\DeliveryTrackerManufacturingSupply;
use App\Models\DeliveryTrackerManufacturingDiary;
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
                'name' => 'Ivoryhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000185',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@delivery-tracker-manufacturing.test'],
            [
                'name' => 'Amina Akter Ivoryhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000001851',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@delivery-tracker-manufacturing.test'],
            [
                'name' => 'Yusuf Ali Ivoryhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000001852',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryhouse',
            'legal_name' => 'Ivoryhouse Delivery Tracker Manufacturing',
            'tagline' => 'Delivery Tracker Manufacturing in Dhaka',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '285 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000185',
            'company_email' => 'hello@delivery-tracker-manufacturing.test',
            'whatsapp' => '88000000185',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'IVOR-0185',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DeliveryTrackerManufacturingRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Tracker Manufacturing record 1 · Amina Akter Ivoryhouse · Ivoryhouse'],
            [
                'stop_name' => 'Delivery Tracker Manufacturing record 1 · Amina Akter Ivoryhouse · Ivoryhouse',
                'route_code' => 'Dhaka Route 1',
                'window_start' => '2026-12-24 08:15:00',
                'qty_good' => 7,
                'quantity_count' => 7,
                'approved_flag' => true
            ]
        );
        DeliveryTrackerManufacturingRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Tracker Manufacturing record 2 · Yusuf Ali Ivoryhouse · Ivoryhouse'],
            [
                'stop_name' => 'Delivery Tracker Manufacturing record 2 · Yusuf Ali Ivoryhouse · Ivoryhouse',
                'route_code' => 'Dhaka Route 2',
                'window_start' => '2026-12-25 09:15:00',
                'qty_good' => 12,
                'quantity_count' => 12,
                'approved_flag' => false
            ]
        );
        DeliveryTrackerManufacturingRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Tracker Manufacturing record 3 · Noor Akter Ivoryhouse · Ivoryhouse'],
            [
                'stop_name' => 'Delivery Tracker Manufacturing record 3 · Noor Akter Ivoryhouse · Ivoryhouse',
                'route_code' => 'Dhaka Route 3',
                'window_start' => '2026-12-26 10:15:00',
                'qty_good' => 17,
                'quantity_count' => 17,
                'approved_flag' => true
            ]
        );
        DeliveryTrackerManufacturingRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Tracker Manufacturing record 4 · Farid Ali Ivoryhouse · Ivoryhouse'],
            [
                'stop_name' => 'Delivery Tracker Manufacturing record 4 · Farid Ali Ivoryhouse · Ivoryhouse',
                'route_code' => 'Dhaka Route 4',
                'window_start' => '2026-12-27 11:15:00',
                'qty_good' => 22,
                'quantity_count' => 22,
                'approved_flag' => false
            ]
        );
        DeliveryTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Tracker Manufacturing party 1 · Hana Akter Ivoryhouse · Ivoryhouse'],
            [
                'account_name' => 'Delivery Tracker Manufacturing party 1 · Hana Akter Ivoryhouse · Ivoryhouse',
                'contact_name' => 'Hana Akter Ivoryhouse',
                'city_name' => 'Hana Akter Ivoryhouse',
                'reference_code' => 'Dhaka Reference 1',
                'channel_name' => 'Hana Akter Ivoryhouse',
                'external_ref' => 'Dhaka External reference 1'
            ]
        );
        DeliveryTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Tracker Manufacturing party 2 · Imran Ali Ivoryhouse · Ivoryhouse'],
            [
                'account_name' => 'Delivery Tracker Manufacturing party 2 · Imran Ali Ivoryhouse · Ivoryhouse',
                'contact_name' => 'Imran Ali Ivoryhouse',
                'city_name' => 'Imran Ali Ivoryhouse',
                'reference_code' => 'Dhaka Reference 2',
                'channel_name' => 'Imran Ali Ivoryhouse',
                'external_ref' => 'Dhaka External reference 2'
            ]
        );
        DeliveryTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Tracker Manufacturing party 3 · Sadia Akter Ivoryhouse · Ivoryhouse'],
            [
                'account_name' => 'Delivery Tracker Manufacturing party 3 · Sadia Akter Ivoryhouse · Ivoryhouse',
                'contact_name' => 'Sadia Akter Ivoryhouse',
                'city_name' => 'Sadia Akter Ivoryhouse',
                'reference_code' => 'Dhaka Reference 3',
                'channel_name' => 'Sadia Akter Ivoryhouse',
                'external_ref' => 'Dhaka External reference 3'
            ]
        );
        DeliveryTrackerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Delivery Tracker Manufacturing party 4 · Rahim Ali Ivoryhouse · Ivoryhouse'],
            [
                'account_name' => 'Delivery Tracker Manufacturing party 4 · Rahim Ali Ivoryhouse · Ivoryhouse',
                'contact_name' => 'Rahim Ali Ivoryhouse',
                'city_name' => 'Rahim Ali Ivoryhouse',
                'reference_code' => 'Dhaka Reference 4',
                'channel_name' => 'Rahim Ali Ivoryhouse',
                'external_ref' => 'Dhaka External reference 4'
            ]
        );
        DeliveryTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Delivery Tracker Manufacturing cash 1 · Lamia Akter Ivoryhouse · Ivoryhouse'],
            [
                'payer_name' => 'Delivery Tracker Manufacturing cash 1 · Lamia Akter Ivoryhouse · Ivoryhouse',
                'issued_on' => '2026-12-24',
                'tax_amount' => 3577.00,
                'paid_amount' => 3577.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-24'
            ]
        );
        DeliveryTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Delivery Tracker Manufacturing cash 2 · Kabir Ali Ivoryhouse · Ivoryhouse'],
            [
                'payer_name' => 'Delivery Tracker Manufacturing cash 2 · Kabir Ali Ivoryhouse · Ivoryhouse',
                'issued_on' => '2026-12-25',
                'tax_amount' => 3601.00,
                'paid_amount' => 3601.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-25'
            ]
        );
        DeliveryTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Delivery Tracker Manufacturing cash 3 · Nusrat Akter Ivoryhouse · Ivoryhouse'],
            [
                'payer_name' => 'Delivery Tracker Manufacturing cash 3 · Nusrat Akter Ivoryhouse · Ivoryhouse',
                'issued_on' => '2026-12-26',
                'tax_amount' => 3625.00,
                'paid_amount' => 3625.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-26'
            ]
        );
        DeliveryTrackerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Delivery Tracker Manufacturing cash 4 · Tariq Ali Ivoryhouse · Ivoryhouse'],
            [
                'payer_name' => 'Delivery Tracker Manufacturing cash 4 · Tariq Ali Ivoryhouse · Ivoryhouse',
                'issued_on' => '2026-12-27',
                'tax_amount' => 3649.00,
                'paid_amount' => 3649.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-27'
            ]
        );
        DeliveryTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Delivery Tracker Manufacturing crew 1 · Amina Akter Ivoryhouse · Ivoryhouse'],
            [
                'role_title' => 'Delivery Tracker Manufacturing crew 1 · Amina Akter Ivoryhouse · Ivoryhouse',
                'shift_name' => 'open',
                'hours_week' => 7,
                'active_crew' => true,
                'review_on' => '2026-12-24',
                'overtime_ok' => true
            ]
        );
        DeliveryTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Delivery Tracker Manufacturing crew 2 · Yusuf Ali Ivoryhouse · Ivoryhouse'],
            [
                'role_title' => 'Delivery Tracker Manufacturing crew 2 · Yusuf Ali Ivoryhouse · Ivoryhouse',
                'shift_name' => 'mid',
                'hours_week' => 12,
                'active_crew' => false,
                'review_on' => '2026-12-25',
                'overtime_ok' => false
            ]
        );
        DeliveryTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Delivery Tracker Manufacturing crew 3 · Noor Akter Ivoryhouse · Ivoryhouse'],
            [
                'role_title' => 'Delivery Tracker Manufacturing crew 3 · Noor Akter Ivoryhouse · Ivoryhouse',
                'shift_name' => 'close',
                'hours_week' => 17,
                'active_crew' => true,
                'review_on' => '2026-12-26',
                'overtime_ok' => true
            ]
        );
        DeliveryTrackerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Delivery Tracker Manufacturing crew 4 · Farid Ali Ivoryhouse · Ivoryhouse'],
            [
                'role_title' => 'Delivery Tracker Manufacturing crew 4 · Farid Ali Ivoryhouse · Ivoryhouse',
                'shift_name' => 'night',
                'hours_week' => 22,
                'active_crew' => false,
                'review_on' => '2026-12-27',
                'overtime_ok' => false
            ]
        );
        DeliveryTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Delivery Tracker Manufacturing supply 1 · Hana Akter Ivoryhouse · Ivoryhouse'],
            [
                'item_name' => 'Delivery Tracker Manufacturing supply 1 · Hana Akter Ivoryhouse · Ivoryhouse',
                'sku_code' => 'Dhaka Supplier SKU 1',
                'contact_name' => 'Hana Akter Ivoryhouse',
                'min_order' => 7,
                'contract_until' => '2026-12-24',
                'currency_code' => 'Dhaka Currency 1'
            ]
        );
        DeliveryTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Delivery Tracker Manufacturing supply 2 · Imran Ali Ivoryhouse · Ivoryhouse'],
            [
                'item_name' => 'Delivery Tracker Manufacturing supply 2 · Imran Ali Ivoryhouse · Ivoryhouse',
                'sku_code' => 'Dhaka Supplier SKU 2',
                'contact_name' => 'Imran Ali Ivoryhouse',
                'min_order' => 12,
                'contract_until' => '2026-12-25',
                'currency_code' => 'Dhaka Currency 2'
            ]
        );
        DeliveryTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Delivery Tracker Manufacturing supply 3 · Sadia Akter Ivoryhouse · Ivoryhouse'],
            [
                'item_name' => 'Delivery Tracker Manufacturing supply 3 · Sadia Akter Ivoryhouse · Ivoryhouse',
                'sku_code' => 'Dhaka Supplier SKU 3',
                'contact_name' => 'Sadia Akter Ivoryhouse',
                'min_order' => 17,
                'contract_until' => '2026-12-26',
                'currency_code' => 'Dhaka Currency 3'
            ]
        );
        DeliveryTrackerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Delivery Tracker Manufacturing supply 4 · Rahim Ali Ivoryhouse · Ivoryhouse'],
            [
                'item_name' => 'Delivery Tracker Manufacturing supply 4 · Rahim Ali Ivoryhouse · Ivoryhouse',
                'sku_code' => 'Dhaka Supplier SKU 4',
                'contact_name' => 'Rahim Ali Ivoryhouse',
                'min_order' => 22,
                'contract_until' => '2026-12-27',
                'currency_code' => 'Dhaka Currency 4'
            ]
        );
        DeliveryTrackerManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Delivery Tracker Manufacturing diary 1 · Lamia Akter Ivoryhouse · Ivoryhouse'],
            [
                'owner_name' => 'Delivery Tracker Manufacturing diary 1 · Lamia Akter Ivoryhouse · Ivoryhouse',
                'location_name' => 'Lamia Akter Ivoryhouse',
                'closed_flag' => true,
                'witness_name' => 'Lamia Akter Ivoryhouse',
                'diary_note' => 'Delivery Tracker Manufacturing diary 1 · Lamia Akter Ivoryhouse · Ivoryhouse is a manufacturing row for Ivoryhouse in Dhaka, Bangladesh. The amount on this row is 3610.00 BDT. It belongs on the Diary · Ivoryhouse book and is not reused by another application.',
                'happened_on' => '2026-12-24'
            ]
        );
        DeliveryTrackerManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Delivery Tracker Manufacturing diary 2 · Kabir Ali Ivoryhouse · Ivoryhouse'],
            [
                'owner_name' => 'Delivery Tracker Manufacturing diary 2 · Kabir Ali Ivoryhouse · Ivoryhouse',
                'location_name' => 'Kabir Ali Ivoryhouse',
                'closed_flag' => false,
                'witness_name' => 'Kabir Ali Ivoryhouse',
                'diary_note' => 'Delivery Tracker Manufacturing diary 2 · Kabir Ali Ivoryhouse · Ivoryhouse is a manufacturing row for Ivoryhouse in Dhaka, Bangladesh. The amount on this row is 3634.00 BDT. It belongs on the Diary · Ivoryhouse book and is not reused by another application.',
                'happened_on' => '2026-12-25'
            ]
        );
        DeliveryTrackerManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Delivery Tracker Manufacturing diary 3 · Nusrat Akter Ivoryhouse · Ivoryhouse'],
            [
                'owner_name' => 'Delivery Tracker Manufacturing diary 3 · Nusrat Akter Ivoryhouse · Ivoryhouse',
                'location_name' => 'Nusrat Akter Ivoryhouse',
                'closed_flag' => true,
                'witness_name' => 'Nusrat Akter Ivoryhouse',
                'diary_note' => 'Delivery Tracker Manufacturing diary 3 · Nusrat Akter Ivoryhouse · Ivoryhouse is a manufacturing row for Ivoryhouse in Dhaka, Bangladesh. The amount on this row is 3658.00 BDT. It belongs on the Diary · Ivoryhouse book and is not reused by another application.',
                'happened_on' => '2026-12-26'
            ]
        );
        DeliveryTrackerManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Delivery Tracker Manufacturing diary 4 · Tariq Ali Ivoryhouse · Ivoryhouse'],
            [
                'owner_name' => 'Delivery Tracker Manufacturing diary 4 · Tariq Ali Ivoryhouse · Ivoryhouse',
                'location_name' => 'Tariq Ali Ivoryhouse',
                'closed_flag' => false,
                'witness_name' => 'Tariq Ali Ivoryhouse',
                'diary_note' => 'Delivery Tracker Manufacturing diary 4 · Tariq Ali Ivoryhouse · Ivoryhouse is a manufacturing row for Ivoryhouse in Dhaka, Bangladesh. The amount on this row is 3682.00 BDT. It belongs on the Diary · Ivoryhouse book and is not reused by another application.',
                'happened_on' => '2026-12-27'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'delivery-tracker-manufacturing-open'],
            [
                'title' => 'How Ivoryhouse opens Delivery Tracker Manufacturing',
                'excerpt' => 'Delivery Tracker Manufacturing is the operating desk Ivoryhouse uses in Dhaka for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Ivoryhouse in Dhaka runs Delivery Tracker Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'delivery-tracker-manufacturing-monday'],
            [
                'title' => 'Delivery Tracker Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Delivery Tracker Manufacturing, then Money · Ivoryhouse, then Diary · Ivoryhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
