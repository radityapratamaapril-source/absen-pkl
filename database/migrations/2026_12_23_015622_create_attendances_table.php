<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pkl_placement_id')->nullable()->constrained('pkl_placements')->nullOnDelete();
            $table->date('date');
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->double('check_in_lat')->nullable();
            $table->double('check_in_lng')->nullable();
            $table->double('check_out_lat')->nullable();
            $table->double('check_out_lng')->nullable();
            $table->integer('check_in_distance_meters')->nullable();
            $table->integer('check_out_distance_meters')->nullable();
            $table->string('status', 20)->default('hadir');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};