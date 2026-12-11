<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('service_requests', function (Blueprint $table) {
        $table->id();
        $table->string('tracking_code', 20)->unique();

      
        $table->string('requester_name', 120);
        $table->string('requester_email', 150);
        $table->string('requester_phone', 30)->nullable();
        $table->string('identification', 30)->index();

     
        $table->foreignId('category_id')->constrained()->restrictOnDelete();
        $table->foreignId('product_type_id')->constrained()->restrictOnDelete();


        $table->string('product_brand_model', 120);
        $table->string('serial_number', 60)->nullable();
        $table->string('invoice_number', 50);
        $table->date('purchase_date');
        $table->text('description');

        $table->string('status', 20)->default('received')->index();

        $table->timestamps();
        $table->index('created_at');
    });
    
}

public function down(): void
{
    Schema::dropIfExists('service_requests');
}
};
