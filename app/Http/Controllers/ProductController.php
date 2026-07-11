<?php
// app/Http/Controllers/ProductController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request) {
        $query = Product::with('category');

        // Filter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by General Products (Admin products where tenant_id is null)
        if ($request->has('show_general')) {
            if ($request->show_general == 'off') {
                $query->whereNotNull('tenant_id');
            }
        }

        // Filter by Window/Door Type
        if ($request->filled('product_type')) {
            $query->where('type', $request->product_type);
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::all();

        return view('tenant.products.index', compact('products', 'categories'));
    }

    public function create() {
        $categories = Category::all();
        return view('tenant.products.create', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'base_price' => 'required|numeric|min:0',
            'material' => 'required|in:uPVC,Aluminium,Timber',
            'config_options' => 'nullable|string',
            'images.*' => 'nullable|image', // Removed size and type restrictions
        ]);
        
        $product = new Product();
        $product->tenant_id = auth()->user()->tenant_id;
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->type = $request->type;
        $product->status = $request->status;
        $product->base_price = $request->base_price;
        $product->material = $request->material;

        // Handle JSON config
        if ($request->filled('config_options')) {
            $product->config_options = json_decode($request->config_options, true);
        }

        // Handle Images
        $imagePaths = [];
        if ($request->hasFile('images')) {
            $dir = public_path('assets/product-images');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }

            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($dir, $filename);
                $imagePaths[] = 'assets/product-images/' . $filename;
            }
        }
        $product->images = $imagePaths;
        
        $product->save();
        
        return redirect()->route('tenant.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product) {
        $categories = Category::all();
        return view('tenant.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product) {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'base_price' => 'required|numeric|min:0',
            'material' => 'required|in:uPVC,Aluminium,Timber',
            'config_options' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Increased size limit
        ]);
        
        // Manual assignment to ensure update
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->type = $request->type;
        $product->status = $request->status;
        $product->base_price = $request->base_price;
        $product->material = $request->material;

        // Handle JSON config
        if ($request->filled('config_options')) {
            $product->config_options = json_decode($request->config_options, true);
        }

        // Handle Images
        $currentImages = $product->images ?? [];
        if ($request->hasFile('images')) {
            $dir = public_path('assets/product-images');
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }

            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($dir, $filename);
                $currentImages[] = 'assets/product-images/' . $filename;
            }
        }
        $product->images = $currentImages;
        
        $product->save();
        
        return redirect()->route('tenant.products.index')->with('success', 'Product updated successfully.');
    }

    public function show(Product $product) {
        $this->authorizeTenantAccess($product);
        return view('tenant.products.show', compact('product'));
    }

    public function bulkDelete(Request $request) {
        $ids = $request->ids;
        Product::whereIn('id', $ids)->where('tenant_id', auth()->user()->tenant_id)->delete();
        return response()->json(['success' => true]);
    }

    public function import(Request $request) {
        // Placeholder for real import logic
        return back()->with('success', 'Product import successful.');
    }

    public function export() {
        // Placeholder for real export logic
        return back()->with('success', 'Product export initiated.');
    }

    private function authorizeTenantAccess($product) {
        if (!auth()->user()->isSuperAdmin() && $product->tenant_id !== null && $product->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
    }
}