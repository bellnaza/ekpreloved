<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Accounts removed before this fix still hold their email address; free it so it can sign up again.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereNotNull('deleted_at')->where('email', 'not like', 'removed-%')
            ->orderBy('id')->each(function ($user): void {
                DB::table('users')->where('id', $user->id)->update(['email' => 'removed-'.$user->id.'-'.$user->email]);
            });
    }
};
