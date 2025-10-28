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
         Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('activity');      // Activity name
            $table->string('type');          // Activity type (Internal, Workshop, etc.)
            $table->date('date');            // Date of activity
            $table->string('location');      // Location
            $table->string('status')->default('Pending'); // Status: Pending, Approved, Rejected
            $table->timestamps();            // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
