<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalContractManagerRecord;
use App\Models\ProfessionalContractManagerParty;
use App\Models\ProfessionalContractManagerCash;
use App\Models\ProfessionalContractManagerCrew;
use App\Models\ProfessionalContractManagerSupply;
use App\Models\ProfessionalContractManagerDiary;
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
                'name' => 'Clearfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000674',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-contract-manager.test'],
            [
                'name' => 'Amara Abebe Clearfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000006741',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-contract-manager.test'],
            [
                'name' => 'Chika Adebayo Clearfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000006742',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearfield',
            'legal_name' => 'Clearfield Professional Contract Manager',
            'tagline' => 'Professional Contract Manager in Nairobi',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '774 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000674',
            'company_email' => 'hello@professional-contract-manager.test',
            'whatsapp' => '25400000674',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'CLEA-0674',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalContractManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Contract Manager record 1 · Amara Abebe Clearfield · Clearfield'],
            [
                'matter_code' => 'Professional Contract Manager record 1 · Amara Abebe Clearfield · Clearfield',
                'opened_on' => '2026-12-27',
                'hours_logged' => 3246.00,
                'reference_code' => 'Nairobi Reference 1',
                'window_start' => '2026-12-27 08:15:00',
                'window_end' => '2026-12-27 08:15:00'
            ]
        );
        ProfessionalContractManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Contract Manager record 2 · Chika Adebayo Clearfield · Clearfield'],
            [
                'matter_code' => 'Professional Contract Manager record 2 · Chika Adebayo Clearfield · Clearfield',
                'opened_on' => '2026-12-01',
                'hours_logged' => 3270.00,
                'reference_code' => 'Nairobi Reference 2',
                'window_start' => '2026-12-01 09:15:00',
                'window_end' => '2026-12-01 09:15:00'
            ]
        );
        ProfessionalContractManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Contract Manager record 3 · Kwame Abebe Clearfield · Clearfield'],
            [
                'matter_code' => 'Professional Contract Manager record 3 · Kwame Abebe Clearfield · Clearfield',
                'opened_on' => '2026-12-02',
                'hours_logged' => 3294.00,
                'reference_code' => 'Nairobi Reference 3',
                'window_start' => '2026-12-02 10:15:00',
                'window_end' => '2026-12-02 10:15:00'
            ]
        );
        ProfessionalContractManagerRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Contract Manager record 4 · Amina Adebayo Clearfield · Clearfield'],
            [
                'matter_code' => 'Professional Contract Manager record 4 · Amina Adebayo Clearfield · Clearfield',
                'opened_on' => '2026-12-03',
                'hours_logged' => 3318.00,
                'reference_code' => 'Nairobi Reference 4',
                'window_start' => '2026-12-03 11:15:00',
                'window_end' => '2026-12-03 11:15:00'
            ]
        );
        ProfessionalContractManagerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Contract Manager party 1 · Jelani Abebe Clearfield · Clearfield'],
            [
                'account_name' => 'Professional Contract Manager party 1 · Jelani Abebe Clearfield · Clearfield',
                'contact_name' => 'Jelani Abebe Clearfield',
                'owner_name' => 'Jelani Abebe Clearfield',
                'location_name' => 'Jelani Abebe Clearfield',
                'window_end' => '2026-12-27 08:15:00',
                'condition_note' => 'Professional Contract Manager party 1 · Jelani Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3257.00 KES. It belongs on the Accounts · Professional Contract Manager book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Contract Manager party 2 · Zuri Adebayo Clearfield · Clearfield'],
            [
                'account_name' => 'Professional Contract Manager party 2 · Zuri Adebayo Clearfield · Clearfield',
                'contact_name' => 'Zuri Adebayo Clearfield',
                'owner_name' => 'Zuri Adebayo Clearfield',
                'location_name' => 'Zuri Adebayo Clearfield',
                'window_end' => '2026-12-01 09:15:00',
                'condition_note' => 'Professional Contract Manager party 2 · Zuri Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3281.00 KES. It belongs on the Accounts · Professional Contract Manager book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Contract Manager party 3 · Kofi Abebe Clearfield · Clearfield'],
            [
                'account_name' => 'Professional Contract Manager party 3 · Kofi Abebe Clearfield · Clearfield',
                'contact_name' => 'Kofi Abebe Clearfield',
                'owner_name' => 'Kofi Abebe Clearfield',
                'location_name' => 'Kofi Abebe Clearfield',
                'window_end' => '2026-12-02 10:15:00',
                'condition_note' => 'Professional Contract Manager party 3 · Kofi Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3305.00 KES. It belongs on the Accounts · Professional Contract Manager book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerParty::query()->updateOrCreate(
            ['account_name' => 'Professional Contract Manager party 4 · Ayo Adebayo Clearfield · Clearfield'],
            [
                'account_name' => 'Professional Contract Manager party 4 · Ayo Adebayo Clearfield · Clearfield',
                'contact_name' => 'Ayo Adebayo Clearfield',
                'owner_name' => 'Ayo Adebayo Clearfield',
                'location_name' => 'Ayo Adebayo Clearfield',
                'window_end' => '2026-12-03 11:15:00',
                'condition_note' => 'Professional Contract Manager party 4 · Ayo Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3329.00 KES. It belongs on the Accounts · Professional Contract Manager book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Contract Manager cash 1 · Imani Abebe Clearfield · Clearfield'],
            [
                'payer_name' => 'Professional Contract Manager cash 1 · Imani Abebe Clearfield · Clearfield',
                'issued_on' => '2026-12-27',
                'reference_code' => 'Nairobi Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'Nairobi Currency 1',
                'money_note' => 'Professional Contract Manager cash 1 · Imani Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3268.00 KES. It belongs on the Money · Clearfield book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Contract Manager cash 2 · Thabo Adebayo Clearfield · Clearfield'],
            [
                'payer_name' => 'Professional Contract Manager cash 2 · Thabo Adebayo Clearfield · Clearfield',
                'issued_on' => '2026-12-01',
                'reference_code' => 'Nairobi Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'Nairobi Currency 2',
                'money_note' => 'Professional Contract Manager cash 2 · Thabo Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3292.00 KES. It belongs on the Money · Clearfield book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Contract Manager cash 3 · Nia Abebe Clearfield · Clearfield'],
            [
                'payer_name' => 'Professional Contract Manager cash 3 · Nia Abebe Clearfield · Clearfield',
                'issued_on' => '2026-12-02',
                'reference_code' => 'Nairobi Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'Nairobi Currency 3',
                'money_note' => 'Professional Contract Manager cash 3 · Nia Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3316.00 KES. It belongs on the Money · Clearfield book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Contract Manager cash 4 · Sefu Adebayo Clearfield · Clearfield'],
            [
                'payer_name' => 'Professional Contract Manager cash 4 · Sefu Adebayo Clearfield · Clearfield',
                'issued_on' => '2026-12-03',
                'reference_code' => 'Nairobi Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'Nairobi Currency 4',
                'money_note' => 'Professional Contract Manager cash 4 · Sefu Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3340.00 KES. It belongs on the Money · Clearfield book and is not reused by another application.'
            ]
        );
        ProfessionalContractManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Contract Manager crew 1 · Amara Abebe Clearfield · Clearfield'],
            [
                'role_title' => 'Professional Contract Manager crew 1 · Amara Abebe Clearfield · Clearfield',
                'hourly_rate' => 3279.00,
                'phone_no' => 'Nairobi Phone 1',
                'active_crew' => true,
                'emergency_name' => 'Amara Abebe Clearfield',
                'language_name' => 'Amara Abebe Clearfield'
            ]
        );
        ProfessionalContractManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Contract Manager crew 2 · Chika Adebayo Clearfield · Clearfield'],
            [
                'role_title' => 'Professional Contract Manager crew 2 · Chika Adebayo Clearfield · Clearfield',
                'hourly_rate' => 3303.00,
                'phone_no' => 'Nairobi Phone 2',
                'active_crew' => false,
                'emergency_name' => 'Chika Adebayo Clearfield',
                'language_name' => 'Chika Adebayo Clearfield'
            ]
        );
        ProfessionalContractManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Contract Manager crew 3 · Kwame Abebe Clearfield · Clearfield'],
            [
                'role_title' => 'Professional Contract Manager crew 3 · Kwame Abebe Clearfield · Clearfield',
                'hourly_rate' => 3327.00,
                'phone_no' => 'Nairobi Phone 3',
                'active_crew' => true,
                'emergency_name' => 'Kwame Abebe Clearfield',
                'language_name' => 'Kwame Abebe Clearfield'
            ]
        );
        ProfessionalContractManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Contract Manager crew 4 · Amina Adebayo Clearfield · Clearfield'],
            [
                'role_title' => 'Professional Contract Manager crew 4 · Amina Adebayo Clearfield · Clearfield',
                'hourly_rate' => 3351.00,
                'phone_no' => 'Nairobi Phone 4',
                'active_crew' => false,
                'emergency_name' => 'Amina Adebayo Clearfield',
                'language_name' => 'Amina Adebayo Clearfield'
            ]
        );
        ProfessionalContractManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Contract Manager supply 1 · Jelani Abebe Clearfield · Clearfield'],
            [
                'item_name' => 'Professional Contract Manager supply 1 · Jelani Abebe Clearfield · Clearfield',
                'pack_qty' => 46,
                'lead_days' => 46,
                'contact_name' => 'Jelani Abebe Clearfield',
                'contract_until' => '2026-12-27',
                'currency_code' => 'Nairobi Currency 1'
            ]
        );
        ProfessionalContractManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Contract Manager supply 2 · Zuri Adebayo Clearfield · Clearfield'],
            [
                'item_name' => 'Professional Contract Manager supply 2 · Zuri Adebayo Clearfield · Clearfield',
                'pack_qty' => 51,
                'lead_days' => 51,
                'contact_name' => 'Zuri Adebayo Clearfield',
                'contract_until' => '2026-12-01',
                'currency_code' => 'Nairobi Currency 2'
            ]
        );
        ProfessionalContractManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Contract Manager supply 3 · Kofi Abebe Clearfield · Clearfield'],
            [
                'item_name' => 'Professional Contract Manager supply 3 · Kofi Abebe Clearfield · Clearfield',
                'pack_qty' => 56,
                'lead_days' => 56,
                'contact_name' => 'Kofi Abebe Clearfield',
                'contract_until' => '2026-12-02',
                'currency_code' => 'Nairobi Currency 3'
            ]
        );
        ProfessionalContractManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Contract Manager supply 4 · Ayo Adebayo Clearfield · Clearfield'],
            [
                'item_name' => 'Professional Contract Manager supply 4 · Ayo Adebayo Clearfield · Clearfield',
                'pack_qty' => 61,
                'lead_days' => 61,
                'contact_name' => 'Ayo Adebayo Clearfield',
                'contract_until' => '2026-12-03',
                'currency_code' => 'Nairobi Currency 4'
            ]
        );
        ProfessionalContractManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Contract Manager diary 1 · Imani Abebe Clearfield · Clearfield'],
            [
                'owner_name' => 'Professional Contract Manager diary 1 · Imani Abebe Clearfield · Clearfield',
                'entry_body' => 'Professional Contract Manager diary 1 · Imani Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3301.00 KES. It belongs on the Diary · Clearfield book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Imani Abebe Clearfield',
                'minutes_spent' => 46,
                'happened_on' => '2026-12-27'
            ]
        );
        ProfessionalContractManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Contract Manager diary 2 · Thabo Adebayo Clearfield · Clearfield'],
            [
                'owner_name' => 'Professional Contract Manager diary 2 · Thabo Adebayo Clearfield · Clearfield',
                'entry_body' => 'Professional Contract Manager diary 2 · Thabo Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3325.00 KES. It belongs on the Diary · Clearfield book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Thabo Adebayo Clearfield',
                'minutes_spent' => 51,
                'happened_on' => '2026-12-01'
            ]
        );
        ProfessionalContractManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Contract Manager diary 3 · Nia Abebe Clearfield · Clearfield'],
            [
                'owner_name' => 'Professional Contract Manager diary 3 · Nia Abebe Clearfield · Clearfield',
                'entry_body' => 'Professional Contract Manager diary 3 · Nia Abebe Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3349.00 KES. It belongs on the Diary · Clearfield book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Nia Abebe Clearfield',
                'minutes_spent' => 56,
                'happened_on' => '2026-12-02'
            ]
        );
        ProfessionalContractManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Contract Manager diary 4 · Sefu Adebayo Clearfield · Clearfield'],
            [
                'owner_name' => 'Professional Contract Manager diary 4 · Sefu Adebayo Clearfield · Clearfield',
                'entry_body' => 'Professional Contract Manager diary 4 · Sefu Adebayo Clearfield · Clearfield is a professional services row for Clearfield in Nairobi, Kenya. The amount on this row is 3373.00 KES. It belongs on the Diary · Clearfield book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Sefu Adebayo Clearfield',
                'minutes_spent' => 61,
                'happened_on' => '2026-12-03'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-contract-manager-open'],
            [
                'title' => 'How Clearfield opens Professional Contract Manager',
                'excerpt' => 'In Nairobi, Clearfield runs Professional Contract Manager as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Clearfield in Nairobi runs Professional Contract Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-contract-manager-monday'],
            [
                'title' => 'Professional Contract Manager Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Contract Manager, then Money · Clearfield, then Diary · Clearfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
