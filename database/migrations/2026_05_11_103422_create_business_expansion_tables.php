<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pricing Matrices (Grid/Matrix Pricing)
        Schema::create('pricing_matrices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->decimal('width', 10, 2);
            $table->decimal('height', 10, 2);
            $table->decimal('cost', 12, 2);
            $table->timestamps();
        });

        // 2. Product Finishes (Foils, Paints, Stains)
        Schema::create('product_finishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // paint, stain, foil, anodized
            $table->decimal('markup_flat', 12, 2)->default(0);
            $table->decimal('markup_percentage', 5, 2)->default(0);
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // 3. Sundries (Extras & Add-ons)
        Schema::create('sundries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('unit_type'); // item, linear_meter, day, structural_opening
            $table->decimal('unit_price', 12, 2);
            $table->json('auto_trigger_rules')->nullable(); // rules for auto-adding
            $table->timestamps();
        });

        // 4. Quote Documents (PDF Generation Management)
        Schema::create('quote_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('draft_id')->constrained()->onDelete('cascade');
            $table->string('type'); // quote, survey, manufacturer_order
            $table->string('file_path');
            $table->string('status')->default('generated'); // generated, sent, signed
            $table->timestamps();
        });

        // 5. Integrations & CRM Webhooks
        Schema::create('integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('service_name'); // Business Pilot, Adminbase, etc.
            $table->string('api_key')->nullable();
            $table->string('webhook_url')->nullable();
            $table->json('field_mapping')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // 6. Photo Overlays (The "Makeover" Engine)
        Schema::create('photo_overlays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('draft_id')->constrained()->onDelete('cascade');
            $table->string('original_photo');
            $table->json('perspective_data'); // coordinates, skew, anchors
            $table->string('rendered_output')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_overlays');
        Schema::dropIfExists('integrations');
        Schema::dropIfExists('quote_documents');
        Schema::dropIfExists('sundries');
        Schema::dropIfExists('product_finishes');
        Schema::dropIfExists('pricing_matrices');
    }
};
