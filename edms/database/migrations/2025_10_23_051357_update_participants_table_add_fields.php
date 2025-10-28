<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Add only if columns don't exist yet
            if (!Schema::hasColumn('participants', 'agency_name')) {
                $table->string('agency_name')->nullable();
            }
            if (!Schema::hasColumn('participants', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('participants', 'position')) {
                $table->string('position')->nullable();
            }
            if (!Schema::hasColumn('participants', 'gender')) {
                $table->string('gender')->nullable();
            }
            if (!Schema::hasColumn('participants', 'activity_id')) {
                $table->foreignId('activity_id')->nullable()->constrained()->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['agency_name', 'name', 'position', 'gender']);
            if (Schema::hasColumn('participants', 'activity_id')) {
                $table->dropForeign(['activity_id']);
                $table->dropColumn('activity_id');
            }
        });
    }
};
