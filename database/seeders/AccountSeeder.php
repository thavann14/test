<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default account
        DB::table('accounts')->truncate();
        DB::table('accounts')->insert([
            'name' => 'Vann',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $accountId = [
            'name' => 'Vouch',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::table('accounts')->insert($accountId);
        dd(DB::table('accounts')->get());

        // create a seeder to updata all existing records that already exist in the database
        DB::table('items')->update(['accounts_id' => 1]);
        DB::table('categories')->update(['accounts_id' => 1]);
        DB::table('storages')->update(['accounts_id' => 1]);
        DB::table('locations')->update(['accounts_id' => 1]);

    }
}
