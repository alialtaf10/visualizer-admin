<?php
// app/Http/Controllers/DraftController.php
namespace App\Http\Controllers;

use App\Models\Draft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DraftController extends Controller
{
    public function index() {
        $drafts = Draft::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        return view('tenant.drafts.index', compact('drafts'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'project_ref' => 'nullable|string|max:255',
            'design_data' => 'required|json',
            'thumbnail' => 'nullable|image|max:2048',
        ]);
        
        $draft = new Draft();
        $draft->tenant_id = auth()->user()->tenant_id;
        $draft->user_id = auth()->id();
        $draft->customer_name = $validated['customer_name'];
        $draft->project_ref = $validated['project_ref'];
        $draft->design_data = json_decode($validated['design_data'], true);
        
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $draft->thumbnail_path = $path;
        }
        
        $draft->save();
        
        return response()->json(['success' => true, 'draft_id' => $draft->id], 201);
    }

    public function show(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        return view('tenant.drafts.show', compact('draft'));
    }

    public function getJson(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        return response()->json([
            'id' => $draft->id,
            'customer_name' => $draft->customer_name,
            'project_ref' => $draft->project_ref,
            'design_data' => $draft->design_data,
            'thumbnail_path' => $draft->thumbnail_path ? Storage::url($draft->thumbnail_path) : null,
            'created_at' => $draft->created_at,
        ]);
    }

    public function update(Request $request, Draft $draft) {
        $this->authorizeTenantAccess($draft);
        
        $validated = $request->validate([
            'customer_name' => 'sometimes|string|max:255',
            'project_ref' => 'nullable|string',
            'design_data' => 'sometimes|json',
            'is_ordered' => 'sometimes|boolean',
        ]);
        
        if (isset($validated['design_data'])) {
            $validated['design_data'] = json_decode($validated['design_data'], true);
        }
        
        $draft->update($validated);
        return response()->json(['success' => true]);
    }

    public function destroy(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        
        if ($draft->thumbnail_path) {
            Storage::disk('public')->delete($draft->thumbnail_path);
        }
        $draft->delete();
        
        return redirect()->route('tenant.drafts.index')->with('success', 'Draft deleted.');
    }

    public function create() {
        return view('tenant.drafts.create');
    }

    public function edit(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        return view('tenant.drafts.edit', compact('draft'));
    }

    public function duplicate(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        $newDraft = $draft->replicate();
        $newDraft->customer_name = $draft->customer_name . ' (Copy)';
        $newDraft->is_ordered = false;
        $newDraft->created_at = now();
        $newDraft->save();
        
        return redirect()->route('tenant.drafts.index')->with('success', 'Draft duplicated successfully.');
    }

    public function markAsOrdered(Draft $draft) {
        $this->authorizeTenantAccess($draft);
        $draft->update(['is_ordered' => true]);
        return back()->with('success', 'Draft marked as ordered.');
    }

    private function authorizeTenantAccess($draft) {
        if (!auth()->user()->isSuperAdmin() && $draft->tenant_id !== auth()->user()->tenant_id) {
            abort(403);
        }
    }
}