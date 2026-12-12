<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajouts non destructifs : aucune table existante n'est vidée.
 * stock reste NULL sur les produits déjà en base (pas de faux stock).
 * payment_method vaut "livraison" : seul mode de démonstration du projet.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'stock')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('stock')->nullable();
            });
        }
        if (!Schema::hasColumn('orders', 'payment_method')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('payment_method')->default('livraison');
            });
        }
        if (!Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }
        if (!Schema::hasTable('promotions')) {
            Schema::create('promotions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('percent');
                $table->timestamps();
                $table->unique('product_id');
            });
        }
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('rating');
                $table->text('comment');
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }
        if (!Schema::hasTable('contact_messages')) {
            Schema::create('contact_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name');
                $table->string('email');
                $table->text('message');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('favorites');
        if (Schema::hasColumn('orders', 'payment_method')) {
            Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('payment_method'));
        }
        if (Schema::hasColumn('products', 'stock')) {
            Schema::table('products', fn (Blueprint $table) => $table->dropColumn('stock'));
        }
    }
};
