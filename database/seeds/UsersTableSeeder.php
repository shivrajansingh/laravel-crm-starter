<?php

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use jeremykenedy\LaravelRoles\Models\Role;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Demo accounts are skipped in production unless SEED_DEMO_USERS=true.
     * Passwords come from DEMO_*_PASSWORD env values or are generated and
     * printed once to the console. No password is ever hard coded here.
     *
     * @return void
     */
    public function run()
    {
        if (app()->environment('production') && !env('SEED_DEMO_USERS', false)) {
            $this->command->warn('Demo users skipped in production (set SEED_DEMO_USERS=true to force).');

            return;
        }

        $accounts = [
            [
                'role'      => 'admin',
                'env'       => 'DEMO_ADMIN_PASSWORD',
                'name'      => 'alex',
                'first_name'=> 'Alex',
                'last_name' => 'Morgan',
                'email'     => 'alex@example.com',
                'phone'     => '+1 555 0100',
                'address'   => '123 Example Street, Sample City',
            ],
            [
                'role'      => 'staff',
                'env'       => 'DEMO_STAFF_PASSWORD',
                'name'      => 'jordan',
                'first_name'=> 'Jordan',
                'last_name' => 'Lee',
                'email'     => 'jordan@example.com',
                'phone'     => '+1 555 0101',
                'address'   => '123 Example Street, Sample City',
            ],
            [
                'role'      => 'carer',
                'env'       => 'DEMO_CARER_PASSWORD',
                'name'      => 'sam',
                'first_name'=> 'Sam',
                'last_name' => 'Taylor',
                'email'     => 'sam@example.com',
                'phone'     => '+1 555 0102',
                'address'   => '123 Example Street, Sample City',
            ],
        ];

        $created = [];

        foreach ($accounts as $account) {
            if (User::withTrashed()->where('email', '=', $account['email'])->first() !== null) {
                continue;
            }

            $role = Role::where('slug', '=', $account['role'])->first();

            if ($role === null) {
                continue;
            }

            $password = env($account['env']);
            $generated = false;

            if (empty($password)) {
                $password = Str::random(16);
                $generated = true;
            }

            $user = User::create([
                'name'       => $account['name'],
                'first_name' => $account['first_name'],
                'last_name'  => $account['last_name'],
                'email'      => $account['email'],
                'password'   => Hash::make($password),
                'token'      => Str::random(64),
                'activated'  => true,
                'status'     => 'ACTIVE',
                'phone'      => $account['phone'],
                'home_address' => $account['address'],
            ]);

            $user->profile()->save(new Profile());
            $user->attachRole($role);
            $user->save();

            $created[] = [
                'role'     => $account['role'],
                'email'    => $account['email'],
                'password' => $password,
                'generated'=> $generated,
            ];
        }

        if (empty($created)) {
            return;
        }

        $this->command->info('Demo accounts:');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Password source'],
            array_map(function ($account) {
                return [
                    $account['role'],
                    $account['email'],
                    $account['password'],
                    $account['generated'] ? 'generated (shown once)' : 'from env',
                ];
            }, $created)
        );
    }
}
