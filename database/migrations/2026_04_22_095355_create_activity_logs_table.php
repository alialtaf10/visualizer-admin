<?php
// database/migrations/2024_01_01_000015_create_activity_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            
            // User who performed the action
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_name')->nullable();
            $table->string('user_email')->nullable();
            $table->string('user_role')->nullable();
            
            // Tenant context
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('tenant_name')->nullable();
            
            // Action details
            $table->string('action'); // create, update, delete, login, logout, suspend, activate, etc.
            $table->string('event_type'); // auth, tenant, user, module, product, draft, plan, etc.
            $table->string('description')->nullable();
            
            // Entity being affected
            $table->string('entity_type')->nullable(); // App\Models\User, App\Models\Tenant, etc.
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_name')->nullable();
            
            // Before and after values
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('changes')->nullable();
            
            // Request details
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('request_method')->nullable();
            $table->string('request_url')->nullable();
            
            // Additional context
            $table->json('metadata')->nullable(); // For extra data like module toggled, plan changed, etc.
            $table->boolean('is_critical')->default(false); // Flag for critical actions
            
            $table->timestamps();
            
            // Indexes for faster queries
            $table->index(['user_id', 'created_at']);
            $table->index(['tenant_id', 'created_at']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['action', 'event_type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};