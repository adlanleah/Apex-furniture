<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('company_name');
            $t->string('contact_person');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->text('address')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->text('description')->nullable();
            $t->string('color', 9)->default('#FF9F1C');
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('sku')->unique();
            $t->decimal('base_price', 14, 2)->default(0);
            $t->unsignedInteger('production_days')->default(7);
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('materials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('unit', 20)->default('pcs');
            $t->decimal('stock_qty', 12, 2)->default(0);
            $t->decimal('reorder_level', 12, 2)->default(0);
            $t->decimal('unit_cost', 14, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('material_product', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('material_id')->constrained()->cascadeOnDelete();
            $t->decimal('qty_per_unit', 10, 2);
            $t->unique(['product_id', 'material_id']);
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->unique();
            $t->foreignId('client_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sales_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('designer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('craftsman_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('stage')->default('New')->index();
            $t->date('order_date');
            $t->date('start_date')->nullable();
            $t->date('due_date');
            $t->decimal('total_amount', 14, 2)->default(0);
            $t->text('specifications')->nullable();
            $t->boolean('materials_deducted')->default(false);
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('description')->nullable();
            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 14, 2);
            $t->timestamps();
        });

        Schema::create('design_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedInteger('version');
            $t->text('notes')->nullable();
            $t->string('file_path')->nullable();
            $t->string('original_name')->nullable();
            $t->timestamps();
        });

        Schema::create('stage_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('from_stage')->nullable();
            $t->string('to_stage');
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('invoice_number')->unique();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->date('issue_date');
            $t->date('due_date');
            $t->decimal('total', 14, 2);
            $t->decimal('amount_paid', 14, 2)->default(0);
            $t->string('status')->default('Unpaid')->index(); // Unpaid | Partial | Paid
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->string('receipt_number')->unique();
            $t->decimal('amount', 14, 2);
            $t->string('method');
            $t->string('reference')->nullable();
            $t->date('paid_at');
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->string('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'invoices', 'stage_logs', 'design_revisions', 'order_items', 'orders', 'material_product', 'materials', 'products', 'categories', 'clients'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
