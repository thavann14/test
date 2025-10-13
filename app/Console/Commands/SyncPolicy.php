<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncPolicy extends Command
{
    // Command signature: optional account ID argument
    protected $signature = 'policy:sync {accountId? : The account ID for current_setting}';

    // Description
    protected $description = 'Sync database policies and enable RLS';

    // The handle method is executed when the command runs
    public function handle()
    {
        $accountId = $this->argument('accountId');

        if ($accountId) {
            // Set the current account for this DB session (like middleware does)
            DB::statement('SET app.current_account_id = ?', [$accountId]);
        }

        // Enable Row-Level Security on the items table
        DB::statement('ALTER TABLE items ENABLE ROW LEVEL SECURITY');

        // Drop the policy if it exists
        DB::statement('DROP POLICY IF EXISTS user_can_read_items ON items');

        // Create the policy
        DB::statement("
        CREATE POLICY user_can_read_items
        ON items
        FOR SELECT
        USING (accounts_id = current_setting('app.current_account_id')::int)
        WITH CHECK (TRUE);
        ");

        $this->info('RLS enabled and policy synced successfully.');
    }
}
