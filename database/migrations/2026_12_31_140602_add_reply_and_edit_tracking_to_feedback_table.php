<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->text('reply')->nullable();
            $table->foreignId('replied_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('replied_at')->nullable();
            $table->timestamp('edited_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropConstrainedForeignId('replied_by');
            $table->dropColumn([
                'reply',
                'replied_at',
                'edited_at',
            ]);
        });
    }
};