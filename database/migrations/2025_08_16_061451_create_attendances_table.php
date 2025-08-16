<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');

            // Check-in
            $table->dateTime('check_in_at')->nullable();
            $table->string('check_in_photo_path')->nullable();
            $table->decimal('check_in_lat', 10, 7)->nullable();
            $table->decimal('check_in_lng', 10, 7)->nullable();

            // Check-out
            $table->dateTime('check_out_at')->nullable();
            $table->string('check_out_photo_path')->nullable();
            $table->decimal('check_out_lat', 10, 7)->nullable();
            $table->decimal('check_out_lng', 10, 7)->nullable();

            // optional flags
            $table->enum('status', ['present','absent','half','leave'])->default('present');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['employee_id','date']); // ek employee per day ek row
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
