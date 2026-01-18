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
        Schema::create('shared_passwords', function (Blueprint $table) {
            $table->id();

            $table->string('password', 255);

            $table->string('link_key');
            // Implement a tracker for the amount of calls and a threshold to delete the row after the amount of calls equals the threshold
            $table->integer('call');
            $table->integer('threshold');
            
            // Save the value of hours the link will be valid for. Implement automated task scheduler to delete after time expires.
            $table->string('time_valid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sharedpasswords');
    }
};
