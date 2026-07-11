<?php
// app/Http/Controllers/PlanController.php
namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Module;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('tenants')->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $modules = Module::where('is_active', true)->get();
        return view('admin.plans.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'annual_price' => 'nullable|numeric|min:0',
            'max_users' => 'required|integer|min:1',
            'max_locations' => 'integer|min:0',
            'monthly_quotes_limit' => 'integer|min:-1',
            'features' => 'array',
            'modules' => 'array',
            'modules.*' => 'exists:modules,id',
            'is_active' => 'boolean',
        ]);
        
        $plan = Plan::create([
            'name' => $validated['name'],
            'monthly_price' => $validated['monthly_price'],
            'annual_price' => $validated['annual_price'] ?? $validated['monthly_price'] * 10,
            'features' => [
                'max_users' => $validated['max_users'],
                'max_locations' => $validated['max_locations'] ?? 1,
                'monthly_quotes_limit' => $validated['monthly_quotes_limit'] ?? -1,
                'custom_features' => $validated['features'] ?? [],
            ]
        ]);
        
        if (!empty($validated['modules'])) {
            $plan->modules()->attach($validated['modules']);
        }
        
        return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit(Plan $plan)
    {
        $modules = Module::where('is_active', true)->get();
        return view('admin.plans.edit', compact('plan', 'modules'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'annual_price' => 'nullable|numeric|min:0',
            'max_users' => 'required|integer|min:1',
            'max_locations' => 'integer|min:0',
            'monthly_quotes_limit' => 'integer|min:-1',
            'features' => 'array',
            'modules' => 'array',
            'modules.*' => 'exists:modules,id',
            'is_active' => 'boolean',
        ]);
        
        $plan->update([
            'name' => $validated['name'],
            'monthly_price' => $validated['monthly_price'],
            'annual_price' => $validated['annual_price'] ?? $validated['monthly_price'] * 10,
            'features' => [
                'max_users' => $validated['max_users'],
                'max_locations' => $validated['max_locations'] ?? 1,
                'monthly_quotes_limit' => $validated['monthly_quotes_limit'] ?? -1,
                'custom_features' => $validated['features'] ?? [],
            ]
        ]);
        
        if (isset($validated['modules'])) {
            $plan->modules()->sync($validated['modules']);
        }
        
        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->tenants()->count() > 0) {
            return back()->with('error', 'Cannot delete plan with active subscribers.');
        }
        
        $plan->delete();
        return back()->with('success', 'Plan deleted successfully.');
    }
}