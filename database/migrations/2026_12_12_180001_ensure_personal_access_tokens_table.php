<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        // A previous install:api may already have created this table under another timestamp.
        if (Schema::hasTable('personal_access_tokens')) return;
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id(); $table->morphs('tokenable'); $table->text('name'); $table->string('token',64)->unique();
            $table->text('abilities')->nullable(); $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index(); $table->timestamps();
        });
    }
    public function down(): void {
        // Intentionally preserve existing tokens if this compatibility migration is rolled back.
    }
};
