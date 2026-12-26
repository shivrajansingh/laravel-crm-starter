<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CrmDataSeeder extends Seeder
{
    /**
     * Seed neutral example data for the CRM modules.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Identification', 'slug' => 'identification', 'reminder' => 0, 'frequency' => 'monthly'],
            ['name' => 'Service Agreement', 'slug' => 'service-agreement', 'reminder' => 0, 'frequency' => 'monthly'],
            ['name' => 'Certification', 'slug' => 'certification', 'reminder' => 0, 'frequency' => 'monthly'],
            ['name' => 'Training Record', 'slug' => 'training-record', 'reminder' => 0, 'frequency' => 'monthly'],
            ['name' => 'Other', 'slug' => 'other', 'reminder' => 0, 'frequency' => 'oneoff'],
        ];

        foreach (['client_category', 'category'] as $table) {
            if (DB::table($table)->count() > 0) {
                continue;
            }

            foreach ($categories as $category) {
                DB::table($table)->insert($category);
            }
        }

        if (DB::table('form_data')->count() === 0) {
            $userId = DB::table('users')->where('email', 'jordan@example.com')->value('id');

            DB::table('form_data')->insert([
                'user_id'                     => $userId,
                'Salutation'                  => 'Ms',
                'FirstName'                   => 'Jamie',
                'LastName'                    => 'Rivera',
                'Phone'                       => '+1 555 0100',
                'Mobile'                      => '+1 555 0100',
                'Email'                       => 'jamie.rivera@example.com',
                'DOB'                         => '1990-01-01',
                'ServiceRegion'               => 'Sample Region',
                'PlanStartDate'               => '2026-01-01',
                'PlanEndDate'                 => '2026-12-31',
                'NDISNumber'                  => 'REF-000001',
                'ServiceType'                 => 'Example Service',
                'Address1'                    => '123 Example Street',
                'Suburb'                      => 'Sample City',
                'State'                       => 'Sample State',
                'Postcode'                    => '00000',
                'Status'                      => 'Active',
                'reminder_status'             => 'off',
                'AllInvoicesAutoApproved'     => 'No',
                'PlanManagementCurrentRate'   => '0.00',
                'created_at'                  => now(),
                'updated_at'                  => now(),
            ]);
        }
    }
}
