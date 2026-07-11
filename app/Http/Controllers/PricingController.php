<?php

namespace App\Http\Controllers;

use App\Models\PricingMatrix;
use App\Models\Product;
use App\Models\ProductFinish;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $matrices = PricingMatrix::with('product')->latest()->paginate(15);
        $finishes = ProductFinish::latest()->get();
        return view('tenant.pricing.index', compact('matrices', 'finishes'));
    }

    public function create()
    {
        $products = Product::all();
        return view('tenant.pricing.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'width' => 'required|numeric',
            'height' => 'required|numeric',
            'cost' => 'required|numeric',
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id;
        PricingMatrix::create($validated);

        return redirect()->route('tenant.pricing.index')->with('success', 'Pricing entry added.');
    }

    public function storeFinish(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:paint,stain,foil,anodized',
            'markup_flat' => 'required|numeric',
            'markup_percentage' => 'required|numeric',
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id;
        ProductFinish::create($validated);

        return back()->with('success', 'Finish/Color markup added.');
    }
}
