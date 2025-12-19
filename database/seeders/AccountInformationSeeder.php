<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\AccountInformation;
use App\Models\User;

class AccountInformationSeeder extends Seeder
{
    public function run(): void
    {
        // Example: add account info for first 5 users
        $users = User::take(5)->get();

        foreach ($users as $user) {
            $user->accountInformation()->create([
                'phone' => '123456789',
                'gender' => 'male',
                'dob' => '1995-01-01',
                'address' => '123 Main Street',
                'country' => 'USA',
                'state' => 'CA',
                'city' => 'Los Angeles',
                'postal_code' => '90001',
            ]);
        }
    }
}
