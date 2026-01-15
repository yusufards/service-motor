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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id('service_order_id');
            $table->foreignId('customer_id')->constrained('customers', 'customer_id')->onDelete('cascade');
            $table->foreignId('motor_id')->constrained('motors', 'motor_id')->onDelete('cascade');
            $table->foreignId('service_advisor_id')->constrained('service_advisors', 'service_advisor_id')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu_order');
            $table->string('nama_perusahaan');
            $table->decimal('total_service', 10, 2)->default(0);
            $table->decimal('total_sparepart', 10, 2)->default(0);
            $table->decimal('total_bayar', 10, 2)->default(0);
            $table->timestamp('create_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
