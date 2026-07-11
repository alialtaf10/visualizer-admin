<?php
// database/migrations/2024_01_01_000008_create_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->decimal('base_price', 12, 2);
            $table->enum('material', ['uPVC', 'Aluminium', 'Timber']);
            $table->json('config_options')->nullable(); // sizes, colors, glass types
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};