<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Kolom bio, website, dan avatar dibutuhkan oleh halaman profil
     * (resources/views/profile.blade.php) yang sebelumnya hanya
     * memakai data dummy di Alpine.js.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('age');
            $table->string('website')->nullable()->after('bio');
            $table->string('avatar')->nullable()->after('website');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bio', 'website', 'avatar']);
        });
    }
};
