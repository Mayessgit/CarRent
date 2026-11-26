<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adapte le schéma au marché tunisien : devise TND, précision millimes
 * (DECIMAL 12,3), coordonnées localisées et passerelle de paiement.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->char('country_code', 2)->default('TN')->after('address');
            $table->string('governorate', 60)->nullable()->after('country_code');
            $table->string('city', 80)->nullable()->after('governorate');
            $table->string('postal_code', 10)->nullable()->after('city');
            $table->index(['city', 'governorate']);
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->char('currency', 3)->default('TND')->after('price_per_day');
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->decimal('price_per_day', 12, 3)->change();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->char('currency', 3)->default('TND')->after('total_price');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('price_per_day', 12, 3)->change();
            $table->decimal('options_price', 12, 3)->default(0)->change();
            $table->decimal('total_price', 12, 3)->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->char('currency', 3)->default('TND')->after('amount');
            $table->string('gateway', 30)->default('manual')->after('payment_method');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('amount', 12, 3)->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('amount', 10, 2)->change();
            $table->dropColumn(['currency', 'gateway']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('price_per_day', 8, 2)->change();
            $table->decimal('options_price', 8, 2)->default(0)->change();
            $table->decimal('total_price', 10, 2)->change();
            $table->dropColumn('currency');
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->decimal('price_per_day', 8, 2)->change();
            $table->dropColumn('currency');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['city', 'governorate']);
            $table->dropColumn(['country_code', 'governorate', 'city', 'postal_code']);
        });
    }
};
