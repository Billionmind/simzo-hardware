<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (! Schema::hasColumn('quotations', 'order_number')) {
                $table->string('order_number')->nullable()->after('id');
            }
            if (! Schema::hasColumn('quotations', 'fulfillment_method')) {
                $table->string('fulfillment_method')->default('pickup')->after('message');
            }
            if (! Schema::hasColumn('quotations', 'delivery_address')) {
                $table->text('delivery_address')->nullable()->after('fulfillment_method');
            }
            if (! Schema::hasColumn('quotations', 'payment_method')) {
                $table->string('payment_method')->default('ecocash')->after('delivery_address');
            }
            if (! Schema::hasColumn('quotations', 'payment_status')) {
                $table->string('payment_status')->default('unpaid')->after('payment_method');
            }
            if (! Schema::hasColumn('quotations', 'payment_provider')) {
                $table->string('payment_provider')->nullable()->after('payment_status');
            }
            if (! Schema::hasColumn('quotations', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->after('payment_provider');
            }
            if (! Schema::hasColumn('quotations', 'payment_phone')) {
                $table->string('payment_phone')->nullable()->after('payment_reference');
            }
            if (! Schema::hasColumn('quotations', 'payment_payload')) {
                $table->json('payment_payload')->nullable()->after('payment_phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $columns = [
                'order_number',
                'fulfillment_method',
                'delivery_address',
                'payment_method',
                'payment_status',
                'payment_provider',
                'payment_reference',
                'payment_phone',
                'payment_payload',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('quotations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
