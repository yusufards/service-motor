<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_lists', function (Blueprint $table) {
            $table->id('order_item_id');
            $table->foreignId('service_order_id')->constrained('service_orders', 'service_order_id')->onDelete('cascade');
            $table->foreignId('package_id')->nullable()->constrained('packages', 'package_id');
            $table->foreignId('sparepart_id')->nullable()->constrained('spareparts', 'sparepart_id');
            $table->string('no_unit')->nullable();
            $table->string('tipe_item');
            $table->string('order_no');
            $table->string('nama_item');
            $table->decimal('discount', 10, 2)->default(0);
            $table->integer('qty');
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_lists');
    }
};
