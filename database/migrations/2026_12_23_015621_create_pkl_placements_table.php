<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pkl_location_id')->constrained('pkl_locations')->cascadeOnDelete();
            $table->string('pembimbing_name', 150)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->string('check_in_time', 8)->default('08:00:00');
            $table->string('check_out_time', 8)->default('16:00:00');
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_placements');
    }
};