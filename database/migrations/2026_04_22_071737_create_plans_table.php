<?php
// database/migrations/2024_01_01_000002_create_plans_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Basic, Pro, Enterprise
            $table->decimal('monthly_price', 10, 2);
            $table->json('features')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('plans'); }
};