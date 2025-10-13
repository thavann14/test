<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidateAccount
{
    public function handle(Request $request, Closure $next)
    {
        $accountId = $request->header('X-Account-ID');

        if (! $accountId) {
            return response()->json(['error' => 'X-Account-ID header is required'], 400);
        }

        $accountExists = DB::table('accounts')->where('id', $accountId)->exists();
        if (! $accountExists) {
            return response()->json(['error' => 'Invalid Account ID'], 403);
        }

        // Store account ID for later use
        $request->attributes->set('account_id', $accountId);

        // Set PostgreSQL session variable for RLS
        // DB::statement('SET app.current_account_id = ?', [$accountId]);

        return $next($request);
    }
}
