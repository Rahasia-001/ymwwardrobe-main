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
        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_visible')->default(true)->after('comment');
            $table->text('admin_reply')->nullable()->after('is_visible');
            $table->timestamp('replied_at')->nullable()->after('admin_reply');

            $table->index(['is_visible', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['is_visible', 'created_at']);
            $table->dropColumn(['is_visible', 'admin_reply', 'replied_at']);
        });
    }
};
