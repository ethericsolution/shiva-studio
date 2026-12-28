<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_code', 6)->nullable();
        });

        DB::table('users')->whereNull('user_code')->orderBy('id')->get(['id'])->each(
            function (object $user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['user_code' => (string) random_int(100000, 999999)]);
            },
        );
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('user_code');
        });
    }
};
