<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
    {
        // 🔹 Step 1: Rename request → description
        if (Schema::hasColumn('client_orders', 'request')) {
            Schema::table('client_orders', function (Blueprint $table) {
                $table->renameColumn('request', 'description');
            });
        }

        // 🔹 Step 2: Change type to text + nullable
        if (Schema::hasColumn('client_orders', 'description')) {
            Schema::table('client_orders', function (Blueprint $table) {
                $table->text('description')->nullable()->change();
            });
        }

        // 🔹 Add product_name
        if (!Schema::hasColumn('client_orders', 'product_name')) {
            Schema::table('client_orders', function (Blueprint $table) {
                $table->string('product_name')->after('phone_number');
            });
        }

        // 🔹 Add volume
        if (!Schema::hasColumn('client_orders', 'volume')) {
            Schema::table('client_orders', function (Blueprint $table) {
                $table->string('volume')->nullable()->after('product_name');
            });
        }

        // 🔹 Make company_name nullable
        Schema::table('client_orders', function (Blueprint $table) {
            $table->string('company_name')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Revert description → request
        if (Schema::hasColumn('client_orders', 'description')) {
            Schema::table('client_orders', function (Blueprint $table) {
                $table->renameColumn('description', 'request');
            });
        }

        // Drop new columns
        Schema::table('client_orders', function (Blueprint $table) {
            if (Schema::hasColumn('client_orders', 'product_name')) {
                $table->dropColumn('product_name');
            }
            if (Schema::hasColumn('client_orders', 'volume')) {
                $table->dropColumn('volume');
            }
        });
    }
};
