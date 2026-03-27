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
        Schema::table('servers', function (Blueprint $table) {

            // 🔥 BUMP TIME (за cooldown система)
            if (!Schema::hasColumn('servers', 'last_bump')) {
                $table->timestamp('last_bump')->nullable()->after('bumps');
            }

            // 🌐 TYPE (discord / website)
            if (!Schema::hasColumn('servers', 'type')) {
                $table->string('type')->default('discord')->after('name');
            }

            // 🌍 WEBSITE URL
            if (!Schema::hasColumn('servers', 'website_url')) {
                $table->string('website_url')->nullable()->after('discord_link');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table) {

            if (Schema::hasColumn('servers', 'last_bump')) {
                $table->dropColumn('last_bump');
            }

            if (Schema::hasColumn('servers', 'type')) {
                $table->dropColumn('type');
            }

            if (Schema::hasColumn('servers', 'website_url')) {
                $table->dropColumn('website_url');
            }

        });
    }
};