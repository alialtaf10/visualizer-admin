<?php
// database/migrations/2024_01_01_000009_create_drafts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->string('project_ref')->nullable();
            $table->longText('design_data'); // Full React state JSON
            $table->string('thumbnail_path')->nullable();
            $table->boolean('is_ordered')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('drafts'); }
};