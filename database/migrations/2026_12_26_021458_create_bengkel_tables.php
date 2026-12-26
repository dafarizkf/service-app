<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel users sudah ada bawaan Laravel, cukup ditambah kolom
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable();
            $table->string('role', 20)->default('customer')->index(); // admin, teknisi, customer
            $table->boolean('is_active')->default(true);
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 20)->index();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_code', 20)->unique(); // kode acak untuk tracking
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device_type');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->text('complaint');
            $table->text('diagnosis')->nullable();
            $table->string('status', 30)->default('diterima')->index();
            $table->decimal('service_fee', 12, 2)->default(0);
            $table->timestamp('received_at')->useCurrent()->index();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('service_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20); // hashboard, control_board, psu
            $table->string('serial_number')->index(); // tidak unik: bisa servis ulang
            $table->unsignedTinyInteger('slot')->nullable();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('complaint')->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('status', 30)->default('dicek')->index();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->decimal('default_price', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('service_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('component_id')->constrained()->restrictOnDelete();
            $table->string('action', 20); // diservis, diganti
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('price', 12, 2); // harga saat transaksi
            $table->timestamps();
        });

        Schema::create('service_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_unit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 30);
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index(); // file, barang
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('file_path')->nullable(); // hanya untuk file, storage privat
            $table->string('image_path')->nullable();
            $table->unsignedInteger('stock')->nullable(); // hanya untuk barang
            $table->boolean('is_active')->default(true);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 20)->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->decimal('total', 12, 2)->default(0);
            $table->string('status', 20)->default('pending')->index(); // pending, paid, diproses, dikirim, selesai, cancelled
            $table->string('delivery_method', 20)->nullable(); // ambil, kirim (untuk barang)
            $table->text('shipping_address')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->string('tracking_number')->nullable(); // nomor resi
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->unique(['order_id', 'product_id']);
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            // Isi salah satu saja: service_id ATAU order_id
            $table->foreignId('service_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->decimal('total', 12, 2);
            $table->string('status', 20)->default('belum_bayar')->index(); // belum_bayar, belum_lunas, lunas, batal
            $table->timestamp('issued_at')->useCurrent()->index();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('method', 30); // tunai, transfer, qris
            $table->string('proof_path')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'payments', 'invoices', 'order_items', 'orders', 'products',
            'service_status_logs', 'service_items', 'components',
            'service_units', 'services', 'customers',
        ] as $name) {
            Schema::dropIfExists($name);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn(['phone', 'role', 'is_active']);
        });
    }
};