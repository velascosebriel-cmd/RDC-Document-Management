<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the old direct foreign key if it exists
        Schema::table('participants', function (Blueprint $table) {
            if (Schema::hasColumn('participants', 'activity_id')) {
                $table->dropForeign(['activity_id']);
                $table->dropColumn('activity_id');
            }
        });

        // Update participants table structure
        Schema::table('participants', function (Blueprint $table) {
            // Drop old columns
            if (Schema::hasColumn('participants', 'agency_name')) {
                $table->dropColumn('agency_name');
            }
            if (Schema::hasColumn('participants', 'gender')) {
                $table->dropColumn('gender');
            }

            // Rename/modify existing columns
            if (Schema::hasColumn('participants', 'name')) {
                $table->string('name')->nullable(false)->change();
            } else {
                $table->string('name');
            }

            // Add new columns
            if (!Schema::hasColumn('participants', 'office_agency')) {
                $table->string('office_agency')->nullable();
            }
            if (!Schema::hasColumn('participants', 'sex')) {
                $table->enum('sex', ['Male', 'Female'])->nullable();
            }
            if (!Schema::hasColumn('participants', 'category')) {
                $table->string('category')->nullable()->comment('HOR, LGUs, RLAs/NGAs, PSRs, SNVMS, GUEST');
            }
            if (!Schema::hasColumn('participants', 'display_order')) {
                $table->integer('display_order')->default(0);
            }
            if (!Schema::hasColumn('participants', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        // Create pivot table
        if (!Schema::hasTable('activity_participant')) {
            Schema::create('activity_participant', function (Blueprint $table) {
                $table->id();
                $table->foreignId('activity_id')->constrained()->onDelete('cascade');
                $table->foreignId('participant_id')->constrained()->onDelete('cascade');
                $table->boolean('attended')->default(false);
                $table->timestamp('signed_at')->nullable();
                $table->timestamps();
                
                // Add unique constraint to prevent duplicate entries
                $table->unique(['activity_id', 'participant_id']);
            });
        }
    }

    public function down(): void
    {
        // Drop pivot table
        Schema::dropIfExists('activity_participant');

        // Revert participants table changes
        Schema::table('participants', function (Blueprint $table) {
            // Drop new columns
            if (Schema::hasColumn('participants', 'office_agency')) {
                $table->dropColumn('office_agency');
            }
            if (Schema::hasColumn('participants', 'sex')) {
                $table->dropColumn('sex');
            }
            if (Schema::hasColumn('participants', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('participants', 'display_order')) {
                $table->dropColumn('display_order');
            }
            if (Schema::hasColumn('participants', 'is_active')) {
                $table->dropColumn('is_active');
            }

            // Restore old columns
            if (!Schema::hasColumn('participants', 'agency_name')) {
                $table->string('agency_name')->nullable();
            }
            if (!Schema::hasColumn('participants', 'gender')) {
                $table->string('gender')->nullable();
            }
            
            // Restore activity_id foreign key
            if (!Schema::hasColumn('participants', 'activity_id')) {
                $table->foreignId('activity_id')->nullable()->constrained()->onDelete('cascade');
            }
        });
    }
};