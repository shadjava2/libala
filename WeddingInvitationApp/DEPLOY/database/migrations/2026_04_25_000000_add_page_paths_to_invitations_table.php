<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->string('page_1_path')->nullable()->after('main_image_path');
            $table->string('page_2_path')->nullable()->after('page_1_path');
            $table->string('page_3_path')->nullable()->after('page_2_path');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['page_1_path', 'page_2_path', 'page_3_path']);
        });
    }
};
