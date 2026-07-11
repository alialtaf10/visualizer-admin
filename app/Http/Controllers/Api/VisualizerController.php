<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\VisualizerSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisualizerController extends Controller
{
    /**
     * Get active products for the tenant.
     */
    public function getProducts(Request $request)
    {
        // TenantScopeTrait ensures we only get this tenant's products.
        // We further filter by active status.
        $products = Product::where('status', 'active')->get();
        return response()->json(['data' => $products]);
    }

    /**
     * Get product detail (full config).
     */
    public function getProduct(Product $product)
    {
        if ($product->status !== 'active') {
            return response()->json(['error' => 'Product is inactive.'], 403);
        }
        return response()->json(['data' => $product]);
    }

    /**
     * Get available attachments for the tenant.
     */
    public function getAttachments(Request $request)
    {
        $attachments = \App\Models\Attachment::all();
        return response()->json(['data' => $attachments]);
    }

    /**
     * Create short-lived visualizer session.
     */
    public function createSession(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->status !== 'active') {
            return response()->json(['error' => 'Product is inactive.'], 403);
        }

        // Generate token
        $token = Str::random(60);
        $expiresAt = now()->addHours(2);

        $session = VisualizerSession::create([
            'token' => $token,
            'tenant_id' => auth()->user()->tenant_id,
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'token' => $session->token,
            'expires_at' => $session->expires_at,
            'product' => $product,
        ]);
    }
}
