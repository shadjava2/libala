<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->enum('attendance', ['yes', 'no', 'maybe']);
            $table->unsignedTinyInteger('people_count')->default(1);
            $table->string('drink_preference')->nullable();
            $table->enum('gift_type', ['money', 'physical', 'none'])->default('none');
            $table->text('gift_description')->nullable();
            $table->string('gift_song')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
