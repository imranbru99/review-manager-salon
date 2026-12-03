<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReviewManagerSalonRecord;
use App\Models\ReviewManagerSalonParty;
use App\Models\ReviewManagerSalonCash;
use App\Models\ReviewManagerSalonCrew;
use App\Models\ReviewManagerSalonSupply;
use App\Models\ReviewManagerSalonDiary;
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
                'name' => 'Goldenloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000723',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@review-manager-salon.test'],
            [
                'name' => 'Amara Diallo Goldenloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000007231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@review-manager-salon.test'],
            [
                'name' => 'Chika Bello Goldenloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000007232',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenloft',
            'legal_name' => 'Goldenloft Review Manager Salon',
            'tagline' => 'Review Manager Salon in Johannesburg',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '823 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000723',
            'company_email' => 'hello@review-manager-salon.test',
            'whatsapp' => '2700000723',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'GOLD-0723',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReviewManagerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Review Manager Salon record 1 · Amara Diallo Goldenloft · Goldenloft'],
            [
                'service_name' => 'Review Manager Salon record 1 · Amara Diallo Goldenloft · Goldenloft',
                'stylist_name' => 'Amara Diallo Goldenloft',
                'retail_added' => true,
                'channel_name' => 'Amara Diallo Goldenloft',
                'quantity_count' => 5,
                'sequence_no' => 5
            ]
        );
        ReviewManagerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Review Manager Salon record 2 · Chika Bello Goldenloft · Goldenloft'],
            [
                'service_name' => 'Review Manager Salon record 2 · Chika Bello Goldenloft · Goldenloft',
                'stylist_name' => 'Chika Bello Goldenloft',
                'retail_added' => false,
                'channel_name' => 'Chika Bello Goldenloft',
                'quantity_count' => 10,
                'sequence_no' => 10
            ]
        );
        ReviewManagerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Review Manager Salon record 3 · Kwame Diallo Goldenloft · Goldenloft'],
            [
                'service_name' => 'Review Manager Salon record 3 · Kwame Diallo Goldenloft · Goldenloft',
                'stylist_name' => 'Kwame Diallo Goldenloft',
                'retail_added' => true,
                'channel_name' => 'Kwame Diallo Goldenloft',
                'quantity_count' => 15,
                'sequence_no' => 15
            ]
        );
        ReviewManagerSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Review Manager Salon record 4 · Amina Bello Goldenloft · Goldenloft'],
            [
                'service_name' => 'Review Manager Salon record 4 · Amina Bello Goldenloft · Goldenloft',
                'stylist_name' => 'Amina Bello Goldenloft',
                'retail_added' => false,
                'channel_name' => 'Amina Bello Goldenloft',
                'quantity_count' => 20,
                'sequence_no' => 20
            ]
        );
        ReviewManagerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Salon party 1 · Jelani Diallo Goldenloft · Goldenloft'],
            [
                'account_name' => 'Review Manager Salon party 1 · Jelani Diallo Goldenloft · Goldenloft',
                'contact_name' => 'Jelani Diallo Goldenloft',
                'opened_on' => '2026-12-22',
                'handler_name' => 'Jelani Diallo Goldenloft',
                'window_start' => '2026-12-22 08:15:00',
                'window_end' => '2026-12-22 08:15:00'
            ]
        );
        ReviewManagerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Salon party 2 · Zuri Bello Goldenloft · Goldenloft'],
            [
                'account_name' => 'Review Manager Salon party 2 · Zuri Bello Goldenloft · Goldenloft',
                'contact_name' => 'Zuri Bello Goldenloft',
                'opened_on' => '2026-12-23',
                'handler_name' => 'Zuri Bello Goldenloft',
                'window_start' => '2026-12-23 09:15:00',
                'window_end' => '2026-12-23 09:15:00'
            ]
        );
        ReviewManagerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Salon party 3 · Kofi Diallo Goldenloft · Goldenloft'],
            [
                'account_name' => 'Review Manager Salon party 3 · Kofi Diallo Goldenloft · Goldenloft',
                'contact_name' => 'Kofi Diallo Goldenloft',
                'opened_on' => '2026-12-24',
                'handler_name' => 'Kofi Diallo Goldenloft',
                'window_start' => '2026-12-24 10:15:00',
                'window_end' => '2026-12-24 10:15:00'
            ]
        );
        ReviewManagerSalonParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Salon party 4 · Ayo Bello Goldenloft · Goldenloft'],
            [
                'account_name' => 'Review Manager Salon party 4 · Ayo Bello Goldenloft · Goldenloft',
                'contact_name' => 'Ayo Bello Goldenloft',
                'opened_on' => '2026-12-25',
                'handler_name' => 'Ayo Bello Goldenloft',
                'window_start' => '2026-12-25 11:15:00',
                'window_end' => '2026-12-25 11:15:00'
            ]
        );
        ReviewManagerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Review Manager Salon cash 1 · Imani Diallo Goldenloft · Goldenloft'],
            [
                'payer_name' => 'Review Manager Salon cash 1 · Imani Diallo Goldenloft · Goldenloft',
                'net_amount' => 4199.00,
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 1',
                'late_fee' => 4199.00
            ]
        );
        ReviewManagerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Review Manager Salon cash 2 · Thabo Bello Goldenloft · Goldenloft'],
            [
                'payer_name' => 'Review Manager Salon cash 2 · Thabo Bello Goldenloft · Goldenloft',
                'net_amount' => 4223.00,
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 2',
                'late_fee' => 4223.00
            ]
        );
        ReviewManagerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Review Manager Salon cash 3 · Nia Diallo Goldenloft · Goldenloft'],
            [
                'payer_name' => 'Review Manager Salon cash 3 · Nia Diallo Goldenloft · Goldenloft',
                'net_amount' => 4247.00,
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'currency_code' => 'Johannesburg Currency 3',
                'late_fee' => 4247.00
            ]
        );
        ReviewManagerSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Review Manager Salon cash 4 · Sefu Bello Goldenloft · Goldenloft'],
            [
                'payer_name' => 'Review Manager Salon cash 4 · Sefu Bello Goldenloft · Goldenloft',
                'net_amount' => 4271.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'currency_code' => 'Johannesburg Currency 4',
                'late_fee' => 4271.00
            ]
        );
        ReviewManagerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Review Manager Salon crew 1 · Amara Diallo Goldenloft · Goldenloft'],
            [
                'role_title' => 'Review Manager Salon crew 1 · Amara Diallo Goldenloft · Goldenloft',
                'hired_on' => '2026-12-22',
                'active_crew' => true,
                'skill_name' => 'Amara Diallo Goldenloft',
                'badge_code' => 'Johannesburg Badge 1',
                'language_name' => 'Amara Diallo Goldenloft'
            ]
        );
        ReviewManagerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Review Manager Salon crew 2 · Chika Bello Goldenloft · Goldenloft'],
            [
                'role_title' => 'Review Manager Salon crew 2 · Chika Bello Goldenloft · Goldenloft',
                'hired_on' => '2026-12-23',
                'active_crew' => false,
                'skill_name' => 'Chika Bello Goldenloft',
                'badge_code' => 'Johannesburg Badge 2',
                'language_name' => 'Chika Bello Goldenloft'
            ]
        );
        ReviewManagerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Review Manager Salon crew 3 · Kwame Diallo Goldenloft · Goldenloft'],
            [
                'role_title' => 'Review Manager Salon crew 3 · Kwame Diallo Goldenloft · Goldenloft',
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'skill_name' => 'Kwame Diallo Goldenloft',
                'badge_code' => 'Johannesburg Badge 3',
                'language_name' => 'Kwame Diallo Goldenloft'
            ]
        );
        ReviewManagerSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Review Manager Salon crew 4 · Amina Bello Goldenloft · Goldenloft'],
            [
                'role_title' => 'Review Manager Salon crew 4 · Amina Bello Goldenloft · Goldenloft',
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'skill_name' => 'Amina Bello Goldenloft',
                'badge_code' => 'Johannesburg Badge 4',
                'language_name' => 'Amina Bello Goldenloft'
            ]
        );
        ReviewManagerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Review Manager Salon supply 1 · Jelani Diallo Goldenloft · Goldenloft'],
            [
                'item_name' => 'Review Manager Salon supply 1 · Jelani Diallo Goldenloft · Goldenloft',
                'next_delivery' => '2026-12-22',
                'preferred' => true,
                'contract_until' => '2026-12-22',
                'quality_ok' => true,
                'supply_note' => 'Review Manager Salon supply 1 · Jelani Diallo Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4221.00 ZAR. It belongs on the Suppliers · Review Manager Salon book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Review Manager Salon supply 2 · Zuri Bello Goldenloft · Goldenloft'],
            [
                'item_name' => 'Review Manager Salon supply 2 · Zuri Bello Goldenloft · Goldenloft',
                'next_delivery' => '2026-12-23',
                'preferred' => false,
                'contract_until' => '2026-12-23',
                'quality_ok' => false,
                'supply_note' => 'Review Manager Salon supply 2 · Zuri Bello Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4245.00 ZAR. It belongs on the Suppliers · Review Manager Salon book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Review Manager Salon supply 3 · Kofi Diallo Goldenloft · Goldenloft'],
            [
                'item_name' => 'Review Manager Salon supply 3 · Kofi Diallo Goldenloft · Goldenloft',
                'next_delivery' => '2026-12-24',
                'preferred' => true,
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'supply_note' => 'Review Manager Salon supply 3 · Kofi Diallo Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4269.00 ZAR. It belongs on the Suppliers · Review Manager Salon book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Review Manager Salon supply 4 · Ayo Bello Goldenloft · Goldenloft'],
            [
                'item_name' => 'Review Manager Salon supply 4 · Ayo Bello Goldenloft · Goldenloft',
                'next_delivery' => '2026-12-25',
                'preferred' => false,
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'supply_note' => 'Review Manager Salon supply 4 · Ayo Bello Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4293.00 ZAR. It belongs on the Suppliers · Review Manager Salon book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Review Manager Salon diary 1 · Imani Diallo Goldenloft · Goldenloft'],
            [
                'witness_name' => 'Review Manager Salon diary 1 · Imani Diallo Goldenloft · Goldenloft',
                'attachment_ref' => 'Johannesburg File reference 1',
                'public_flag' => true,
                'next_step' => 'Johannesburg Next step 1',
                'happened_on' => '2026-12-22',
                'entry_body' => 'Review Manager Salon diary 1 · Imani Diallo Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4232.00 ZAR. It belongs on the Diary · Goldenloft book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Review Manager Salon diary 2 · Thabo Bello Goldenloft · Goldenloft'],
            [
                'witness_name' => 'Review Manager Salon diary 2 · Thabo Bello Goldenloft · Goldenloft',
                'attachment_ref' => 'Johannesburg File reference 2',
                'public_flag' => false,
                'next_step' => 'Johannesburg Next step 2',
                'happened_on' => '2026-12-23',
                'entry_body' => 'Review Manager Salon diary 2 · Thabo Bello Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4256.00 ZAR. It belongs on the Diary · Goldenloft book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Review Manager Salon diary 3 · Nia Diallo Goldenloft · Goldenloft'],
            [
                'witness_name' => 'Review Manager Salon diary 3 · Nia Diallo Goldenloft · Goldenloft',
                'attachment_ref' => 'Johannesburg File reference 3',
                'public_flag' => true,
                'next_step' => 'Johannesburg Next step 3',
                'happened_on' => '2026-12-24',
                'entry_body' => 'Review Manager Salon diary 3 · Nia Diallo Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4280.00 ZAR. It belongs on the Diary · Goldenloft book and is not reused by another application.'
            ]
        );
        ReviewManagerSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Review Manager Salon diary 4 · Sefu Bello Goldenloft · Goldenloft'],
            [
                'witness_name' => 'Review Manager Salon diary 4 · Sefu Bello Goldenloft · Goldenloft',
                'attachment_ref' => 'Johannesburg File reference 4',
                'public_flag' => false,
                'next_step' => 'Johannesburg Next step 4',
                'happened_on' => '2026-12-25',
                'entry_body' => 'Review Manager Salon diary 4 · Sefu Bello Goldenloft · Goldenloft is a salon and wellness row for Goldenloft in Johannesburg, South Africa. The amount on this row is 4304.00 ZAR. It belongs on the Diary · Goldenloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'review-manager-salon-open'],
            [
                'title' => 'How Goldenloft opens Review Manager Salon',
                'excerpt' => 'Goldenloft keeps Review Manager Salon on one screen so a salon and wellness team in Johannesburg can see jobs, stock, and cash together.',
                'body' => 'Goldenloft in Johannesburg runs Review Manager Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'review-manager-salon-monday'],
            [
                'title' => 'Review Manager Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Review Manager Salon, then Money · Goldenloft, then Diary · Goldenloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
