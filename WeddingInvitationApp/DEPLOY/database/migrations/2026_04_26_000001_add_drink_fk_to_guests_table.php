<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->foreignId('drink_id')->nullable()->after('people_count')->constrained('drinks')->nullOnDelete();
            $table->string('drink_custom', 160)->nullable()->after('drink_id');
        });

        if (Schema::hasColumn('guests', 'drink_preference')) {
            try {
                DB::update('UPDATE guests SET drink_custom = drink_preference WHERE drink_preference IS NOT NULL');
            } catch (\Throwable) {
                $rows = DB::table('guests')->select('id', 'drink_preference')->whereNotNull('drink_preference')->get();
                foreach ($rows as $row) {
                    DB::table('guests')->where('id', $row->id)->update(['drink_custom' => $row->drink_preference]);
                }
            }
            Schema::table('guests', function (Blueprint $table) {
                $table->dropColumn('drink_preference');
            });
        }
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('drink_preference')->nullable();
        });
        if (Schema::hasColumn('guests', 'drink_custom') && Schema::hasColumn('guests', 'drink_preference')) {
            try {
                DB::update('UPDATE guests SET drink_preference = drink_custom WHERE drink_custom IS NOT NULL');
            } catch (\Throwable) {
            }
        }
        Schema::table('guests', function (Blueprint $table) {
            if (Schema::hasColumn('guests', 'drink_id')) {
                $table->dropConstrainedForeignId('drink_id');
            }
            if (Schema::hasColumn('guests', 'drink_custom')) {
                $table->dropColumn('drink_custom');
            }
        });
    }
};
