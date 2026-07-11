<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use Illuminate\Http\Request;

class IntegrationController extends Controller
{
    public function index()
    {
        $integrations = Integration::latest()->get();
        return view('tenant.integrations.index', compact('integrations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string',
            'api_key' => 'nullable|string',
            'webhook_url' => 'nullable|url',
            'field_mapping' => 'nullable|string',
        ]);

        if ($request->filled('field_mapping')) {
            $validated['field_mapping'] = json_decode($request->field_mapping, true);
        }

        $validated['tenant_id'] = auth()->user()->tenant_id;
        Integration::create($validated);

        return back()->with('success', 'Integration configured.');
    }
}
