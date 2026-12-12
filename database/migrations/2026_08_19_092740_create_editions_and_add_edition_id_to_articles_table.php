<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('theme_tag')->nullable(); // e.g., 'Independence Day', 'Science Week'
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('month_year')->nullable(); // e.g., 'August 2026'
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->foreignId('edition_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['edition_id']);
            $table->dropColumn('edition_id');
        });
        Schema::dropIfExists('editions');
    }
};