<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StoreRatingManagerRecord;
use App\Models\StoreRatingManagerParty;
use App\Models\StoreRatingManagerCash;
use App\Models\StoreRatingManagerCrew;
use App\Models\StoreRatingManagerSupply;
use App\Models\StoreRatingManagerDiary;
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
                'name' => 'Silverworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000072',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@store-rating-manager.test'],
            [
                'name' => 'Omar Farouk Silverworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000000721',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@store-rating-manager.test'],
            [
                'name' => 'Layla Rahal Silverworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000000722',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverworks',
            'legal_name' => 'Silverworks Store Rating Manager',
            'tagline' => 'Store Rating Manager in Riyadh',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '172 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000072',
            'company_email' => 'hello@store-rating-manager.test',
            'whatsapp' => '96600000072',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'SILV-0072',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StoreRatingManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Rating Manager record 1 · Omar Farouk · Silverworks'],
            [
                'counter_name' => 'Store Rating Manager record 1 · Omar Farouk · Silverworks',
                'sku_code' => 'Riyadh SKU 1',
                'aisle_code' => 'Riyadh Aisle 1',
                'reference_code' => 'Riyadh Reference 1',
                'due_on' => '2026-12-19',
                'condition_note' => 'Store Rating Manager record 1 · Omar Farouk · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1408.00 SAR. It belongs on the Store Rating Manager book and is not reused by another application.'
            ]
        );
        StoreRatingManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Rating Manager record 2 · Layla Rahal · Silverworks'],
            [
                'counter_name' => 'Store Rating Manager record 2 · Layla Rahal · Silverworks',
                'sku_code' => 'Riyadh SKU 2',
                'aisle_code' => 'Riyadh Aisle 2',
                'reference_code' => 'Riyadh Reference 2',
                'due_on' => '2026-12-20',
                'condition_note' => 'Store Rating Manager record 2 · Layla Rahal · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1432.00 SAR. It belongs on the Store Rating Manager book and is not reused by another application.'
            ]
        );
        StoreRatingManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Rating Manager record 3 · Hassan Farouk · Silverworks'],
            [
                'counter_name' => 'Store Rating Manager record 3 · Hassan Farouk · Silverworks',
                'sku_code' => 'Riyadh SKU 3',
                'aisle_code' => 'Riyadh Aisle 3',
                'reference_code' => 'Riyadh Reference 3',
                'due_on' => '2026-12-21',
                'condition_note' => 'Store Rating Manager record 3 · Hassan Farouk · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1456.00 SAR. It belongs on the Store Rating Manager book and is not reused by another application.'
            ]
        );
        StoreRatingManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Store Rating Manager record 4 · Yara Rahal · Silverworks'],
            [
                'counter_name' => 'Store Rating Manager record 4 · Yara Rahal · Silverworks',
                'sku_code' => 'Riyadh SKU 4',
                'aisle_code' => 'Riyadh Aisle 4',
                'reference_code' => 'Riyadh Reference 4',
                'due_on' => '2026-12-22',
                'condition_note' => 'Store Rating Manager record 4 · Yara Rahal · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1480.00 SAR. It belongs on the Store Rating Manager book and is not reused by another application.'
            ]
        );
        StoreRatingManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Rating Manager party 1 · Karim Farouk · Silverworks'],
            [
                'shopper_name' => 'Store Rating Manager party 1 · Karim Farouk · Silverworks',
                'loyalty_code' => 'Riyadh Loyalty code 1',
                'visit_count' => 74,
                'last_visit_on' => '2026-12-19',
                'money_amount' => 1419.00,
                'renewal_on' => '2026-12-19'
            ]
        );
        StoreRatingManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Rating Manager party 2 · Hiba Rahal · Silverworks'],
            [
                'shopper_name' => 'Store Rating Manager party 2 · Hiba Rahal · Silverworks',
                'loyalty_code' => 'Riyadh Loyalty code 2',
                'visit_count' => 79,
                'last_visit_on' => '2026-12-20',
                'money_amount' => 1443.00,
                'renewal_on' => '2026-12-20'
            ]
        );
        StoreRatingManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Rating Manager party 3 · Samir Farouk · Silverworks'],
            [
                'shopper_name' => 'Store Rating Manager party 3 · Samir Farouk · Silverworks',
                'loyalty_code' => 'Riyadh Loyalty code 3',
                'visit_count' => 84,
                'last_visit_on' => '2026-12-21',
                'money_amount' => 1467.00,
                'renewal_on' => '2026-12-21'
            ]
        );
        StoreRatingManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Store Rating Manager party 4 · Dina Rahal · Silverworks'],
            [
                'shopper_name' => 'Store Rating Manager party 4 · Dina Rahal · Silverworks',
                'loyalty_code' => 'Riyadh Loyalty code 4',
                'visit_count' => 89,
                'last_visit_on' => '2026-12-22',
                'money_amount' => 1491.00,
                'renewal_on' => '2026-12-22'
            ]
        );
        StoreRatingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Store Rating Manager cash 1 · Rashid Farouk · Silverworks'],
            [
                'money_title' => 'Store Rating Manager cash 1 · Rashid Farouk · Silverworks',
                'issued_on' => '2026-12-19',
                'tax_amount' => 1430.00,
                'money_state' => 'draft',
                'late_fee' => 1430.00,
                'money_note' => 'Store Rating Manager cash 1 · Rashid Farouk · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1430.00 SAR. It belongs on the Money · Silverworks book and is not reused by another application.'
            ]
        );
        StoreRatingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Store Rating Manager cash 2 · Salma Rahal · Silverworks'],
            [
                'money_title' => 'Store Rating Manager cash 2 · Salma Rahal · Silverworks',
                'issued_on' => '2026-12-20',
                'tax_amount' => 1454.00,
                'money_state' => 'sent',
                'late_fee' => 1454.00,
                'money_note' => 'Store Rating Manager cash 2 · Salma Rahal · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1454.00 SAR. It belongs on the Money · Silverworks book and is not reused by another application.'
            ]
        );
        StoreRatingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Store Rating Manager cash 3 · Farid Farouk · Silverworks'],
            [
                'money_title' => 'Store Rating Manager cash 3 · Farid Farouk · Silverworks',
                'issued_on' => '2026-12-21',
                'tax_amount' => 1478.00,
                'money_state' => 'partial',
                'late_fee' => 1478.00,
                'money_note' => 'Store Rating Manager cash 3 · Farid Farouk · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1478.00 SAR. It belongs on the Money · Silverworks book and is not reused by another application.'
            ]
        );
        StoreRatingManagerCash::query()->updateOrCreate(
            ['money_title' => 'Store Rating Manager cash 4 · Amira Rahal · Silverworks'],
            [
                'money_title' => 'Store Rating Manager cash 4 · Amira Rahal · Silverworks',
                'issued_on' => '2026-12-22',
                'tax_amount' => 1502.00,
                'money_state' => 'paid',
                'late_fee' => 1502.00,
                'money_note' => 'Store Rating Manager cash 4 · Amira Rahal · Silverworks is a retail row for Silverworks in Riyadh, Saudi Arabia. The amount on this row is 1502.00 SAR. It belongs on the Money · Silverworks book and is not reused by another application.'
            ]
        );
        StoreRatingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Rating Manager crew 1 · Omar Farouk Silverworks · Silverworks'],
            [
                'crew_name' => 'Store Rating Manager crew 1 · Omar Farouk Silverworks · Silverworks',
                'shift_name' => 'open',
                'active_crew' => true,
                'station_name' => 'Omar Farouk Silverworks',
                'review_on' => '2026-12-19',
                'language_name' => 'Omar Farouk Silverworks'
            ]
        );
        StoreRatingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Rating Manager crew 2 · Layla Rahal Silverworks · Silverworks'],
            [
                'crew_name' => 'Store Rating Manager crew 2 · Layla Rahal Silverworks · Silverworks',
                'shift_name' => 'mid',
                'active_crew' => false,
                'station_name' => 'Layla Rahal Silverworks',
                'review_on' => '2026-12-20',
                'language_name' => 'Layla Rahal Silverworks'
            ]
        );
        StoreRatingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Rating Manager crew 3 · Hassan Farouk Silverworks · Silverworks'],
            [
                'crew_name' => 'Store Rating Manager crew 3 · Hassan Farouk Silverworks · Silverworks',
                'shift_name' => 'close',
                'active_crew' => true,
                'station_name' => 'Hassan Farouk Silverworks',
                'review_on' => '2026-12-21',
                'language_name' => 'Hassan Farouk Silverworks'
            ]
        );
        StoreRatingManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Store Rating Manager crew 4 · Yara Rahal Silverworks · Silverworks'],
            [
                'crew_name' => 'Store Rating Manager crew 4 · Yara Rahal Silverworks · Silverworks',
                'shift_name' => 'night',
                'active_crew' => false,
                'station_name' => 'Yara Rahal Silverworks',
                'review_on' => '2026-12-22',
                'language_name' => 'Yara Rahal Silverworks'
            ]
        );
        StoreRatingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Rating Manager supply 1 · Karim Farouk Silverworks · Silverworks'],
            [
                'supplier_name' => 'Store Rating Manager supply 1 · Karim Farouk Silverworks · Silverworks',
                'pack_qty' => 74,
                'last_cost' => 1452.00,
                'lead_days' => 74,
                'preferred' => true,
                'tax_number' => 'Riyadh Tax number 1'
            ]
        );
        StoreRatingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Rating Manager supply 2 · Hiba Rahal Silverworks · Silverworks'],
            [
                'supplier_name' => 'Store Rating Manager supply 2 · Hiba Rahal Silverworks · Silverworks',
                'pack_qty' => 79,
                'last_cost' => 1476.00,
                'lead_days' => 79,
                'preferred' => false,
                'tax_number' => 'Riyadh Tax number 2'
            ]
        );
        StoreRatingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Rating Manager supply 3 · Samir Farouk Silverworks · Silverworks'],
            [
                'supplier_name' => 'Store Rating Manager supply 3 · Samir Farouk Silverworks · Silverworks',
                'pack_qty' => 84,
                'last_cost' => 1500.00,
                'lead_days' => 84,
                'preferred' => true,
                'tax_number' => 'Riyadh Tax number 3'
            ]
        );
        StoreRatingManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Store Rating Manager supply 4 · Dina Rahal Silverworks · Silverworks'],
            [
                'supplier_name' => 'Store Rating Manager supply 4 · Dina Rahal Silverworks · Silverworks',
                'pack_qty' => 89,
                'last_cost' => 1524.00,
                'lead_days' => 89,
                'preferred' => false,
                'tax_number' => 'Riyadh Tax number 4'
            ]
        );
        StoreRatingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Rating Manager diary 1 · Rashid Farouk Silverworks · Silverworks'],
            [
                'entry_title' => 'Store Rating Manager diary 1 · Rashid Farouk Silverworks · Silverworks',
                'owner_name' => 'Rashid Farouk Silverworks',
                'location_name' => 'Rashid Farouk Silverworks',
                'attachment_ref' => 'Riyadh File reference 1',
                'minutes_spent' => 74,
                'public_flag' => true
            ]
        );
        StoreRatingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Rating Manager diary 2 · Salma Rahal Silverworks · Silverworks'],
            [
                'entry_title' => 'Store Rating Manager diary 2 · Salma Rahal Silverworks · Silverworks',
                'owner_name' => 'Salma Rahal Silverworks',
                'location_name' => 'Salma Rahal Silverworks',
                'attachment_ref' => 'Riyadh File reference 2',
                'minutes_spent' => 79,
                'public_flag' => false
            ]
        );
        StoreRatingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Rating Manager diary 3 · Farid Farouk Silverworks · Silverworks'],
            [
                'entry_title' => 'Store Rating Manager diary 3 · Farid Farouk Silverworks · Silverworks',
                'owner_name' => 'Farid Farouk Silverworks',
                'location_name' => 'Farid Farouk Silverworks',
                'attachment_ref' => 'Riyadh File reference 3',
                'minutes_spent' => 84,
                'public_flag' => true
            ]
        );
        StoreRatingManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Store Rating Manager diary 4 · Amira Rahal Silverworks · Silverworks'],
            [
                'entry_title' => 'Store Rating Manager diary 4 · Amira Rahal Silverworks · Silverworks',
                'owner_name' => 'Amira Rahal Silverworks',
                'location_name' => 'Amira Rahal Silverworks',
                'attachment_ref' => 'Riyadh File reference 4',
                'minutes_spent' => 89,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'store-rating-manager-open'],
            [
                'title' => 'How Silverworks opens Store Rating Manager',
                'excerpt' => 'Silverworks in Riyadh: For retail in Riyadh, Silverworks uses Store Rating Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Silverworks in Riyadh runs Store Rating Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'store-rating-manager-monday'],
            [
                'title' => 'Store Rating Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Store Rating Manager, then Money · Silverworks, then Diary · Silverworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
