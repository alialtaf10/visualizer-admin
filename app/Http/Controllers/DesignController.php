<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\Http\Request;

class DesignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $designs = Design::with('user')->latest()->paginate(15);
        return view('tenant.designs.index', compact('designs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sampleDesign = $this->getRealisticSample();
        return view('tenant.designs.create', compact('sampleDesign'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'design_name' => 'required|string|max:255',
            'material' => 'required|string',
            'base_price' => 'required|numeric',
            'total_price' => 'required|numeric',
            'dimensions' => 'required|json',
            'design_data' => 'required|json',
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id;
        $validated['user_id'] = auth()->id();
        $validated['dimensions'] = json_decode($validated['dimensions'], true);
        $validated['design_data'] = json_decode($validated['design_data'], true);
        $validated['status'] = 'saved';

        Design::create($validated);

        return redirect()->route('tenant.designs.index')->with('success', 'Design archived successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Design $design)
    {
        return view('tenant.designs.show', compact('design'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Design $design)
    {
        return view('tenant.designs.edit', compact('design'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Design $design)
    {
        $validated = $request->validate([
            'design_name' => 'required|string|max:255',
            'status' => 'required|in:draft,saved,ordered,archived',
        ]);

        $design->update($validated);

        return redirect()->route('tenant.designs.index')->with('success', 'Design updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Design $design)
    {
        $design->delete();
        return redirect()->route('tenant.designs.index')->with('success', 'Design removed from registry.');
    }

    private function getRealisticSample()
    {
        return [
            "type" => "Vertical Slider",
            "product_code" => "SASH-PRIME-001",
            "material" => [
                "primary" => "uPVC",
                "finish" => "White Woodgrain",
                "core" => "Galvanised Steel Reinforcement"
            ],
            "dimensions" => [
                "width" => 1200,
                "height" => 2100,
                "unit" => "mm",
                "frame_depth" => 128
            ],
            "sash_details" => [
                "upper" => [
                    "type" => "Floating",
                    "glazing" => "24mm Double Glazed",
                    "horns" => "Victorian Through Horns"
                ],
                "lower" => [
                    "type" => "Fixed",
                    "glazing" => "24mm Double Glazed",
                    "ventilation" => "Trickle Vent (4000mm2)"
                ]
            ],
            "hardware" => [
                "finish" => "Polished Chrome",
                "locks" => "Travel Restrictors",
                "handles" => "Sash Lifts x2",
                "fasteners" => "Fitch Fastener x1"
            ],
            "energy_rating" => "A+",
            "u_value" => 1.4,
            "pricing" => [
                "base_unit" => 450.00,
                "material_uplift" => 0.00,
                "hardware_surcharge" => 25.00,
                "total" => 475.00
            ]
        ];
    }
}
