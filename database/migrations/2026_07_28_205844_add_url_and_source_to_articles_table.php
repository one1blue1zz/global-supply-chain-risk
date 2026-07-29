<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Tambahkan kolom baru
            $table->string('url')->nullable()->after('content');
            $table->string('source')->nullable()->after('url');
            $table->timestamp('published_at')->nullable()->after('source');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['url', 'source', 'published_at']);
        });
    }
};
