<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            if (! Schema::hasColumn('quotations', 'order_reference')) {
                $table->string('order_reference')->nullable()->after('order_number');
            }

            if (! Schema::hasColumn('quotations', 'proof_of_payment')) {
                $table->string('proof_of_payment')->nullable()->after('payment_phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('quotations', 'order_reference')) {
                $columns[] = 'order_reference';
            }

            if (Schema::hasColumn('quotations', 'proof_of_payment')) {
                $columns[] = 'proof_of_payment';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
