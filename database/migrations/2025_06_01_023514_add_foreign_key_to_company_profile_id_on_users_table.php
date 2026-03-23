<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!$this->hasForeignKey('users', 'users_company_profile_id_foreign')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreign('company_profile_id', 'users_company_profile_id_foreign')
                    ->references('id')
                    ->on('company_profiles')
                    ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        if ($this->hasForeignKey('users', 'users_company_profile_id_foreign')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign('users_company_profile_id_foreign');
            });
        }
    }

    private function hasForeignKey(string $table, string $foreignKey): bool
    {
        $dbName = DB::getDatabaseName();

        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', $dbName)
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $foreignKey)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }
};
