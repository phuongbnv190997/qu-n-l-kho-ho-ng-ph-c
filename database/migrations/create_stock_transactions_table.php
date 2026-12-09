<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique(); // VD: PN-20261208-001, PX-...
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['import', 'export']); // import: nhập kho, export: xuất kho
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->string('partner_name')->nullable(); // Nhà cung cấp / Khách hàng
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};