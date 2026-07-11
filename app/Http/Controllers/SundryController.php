<?php

namespace App\Http\Controllers;

use App\Models\Sundry;
use Illuminate\Http\Request;

class SundryController extends Controller
{
    public function index()
    {
        $sundries = Sundry::latest()->paginate(15);
        return view('tenant.sundries.index', compact('sundries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'unit_type' => 'required|in:item,linear_meter,day,structural_opening',
            'unit_price' => 'required|numeric',
            'auto_trigger_rules' => 'nullable|string',
        ]);

        if ($request->filled('auto_trigger_rules')) {
            $validated['auto_trigger_rules'] = json_decode($request->auto_trigger_rules, true);
        }

        $validated['tenant_id'] = auth()->user()->tenant_id;
        Sundry::create($validated);

        return back()->with('success', 'Sundry item added.');
    }
}
