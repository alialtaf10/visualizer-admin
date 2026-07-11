<?php
// app/Http/Controllers/ModuleController.php
namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::withCount('tenants')->paginate(15);
        return view('admin.modules.index', compact('modules'));
    }
    
    public function create()
    {
        return view('admin.modules.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:modules',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        Module::create($validated);
        return redirect()->route('admin.modules.index')->with('success', 'Module created successfully.');
    }
    
    public function edit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }
    
    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:modules,slug,' . $module->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        $module->update($validated);
        return redirect()->route('admin.modules.index')->with('success', 'Module updated successfully.');
    }
    
    public function destroy(Module $module)
    {
        if ($module->tenants()->count() > 0) {
            return back()->with('error', 'Cannot delete module that is assigned to tenants.');
        }
        
        $module->delete();
        return back()->with('success', 'Module deleted successfully.');
    }
    
    public function toggle(Module $module)
    {
        $module->update(['is_active' => !$module->is_active]);
        $status = $module->is_active ? 'enabled' : 'disabled';
        return back()->with('success', "Module {$status} successfully.");
    }
}