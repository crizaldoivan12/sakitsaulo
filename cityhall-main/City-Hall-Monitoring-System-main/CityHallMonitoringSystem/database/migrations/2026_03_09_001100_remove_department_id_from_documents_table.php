<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('documents', 'department_id')) {

            Schema::table('documents', function (Blueprint $table) {

                // drop indexes by name (required for SQLite)
                try {
                    $table->dropIndex('documents_department_id_index');
                } catch (\Exception $e) {}

                try {
                    $table->dropIndex('documents_department_id_status_index');
                } catch (\Exception $e) {}

                try {
                    $table->dropIndex('documents_department_perf_index');
                } catch (\Exception $e) {}

                // drop foreign key if exists
                try {
                    $table->dropForeign(['department_id']);
                } catch (\Exception $e) {}
            });

            // drop column separately for SQLite
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('department_id');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('documents', 'department_id')) {

            Schema::table('documents', function (Blueprint $table) {

                $table->foreignId('department_id')
                    ->nullable()
                    ->constrained('departments');

                $table->index('department_id');
                $table->index(['department_id', 'status']);
            });

        }
    }
};