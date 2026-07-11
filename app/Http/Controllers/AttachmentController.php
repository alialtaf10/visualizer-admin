<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function index()
    {
        $attachments = Attachment::latest()->paginate(15);
        return view('tenant.attachments.index', compact('attachments'));
    }

    public function create()
    {
        return view('tenant.attachments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'config' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('assets/attachments'), $filename);
            $validated['image'] = 'assets/attachments/' . $filename;
        }

        if ($request->filled('config')) {
            $validated['config'] = json_decode($request->config, true);
        }

        $validated['tenant_id'] = auth()->user()->tenant_id;

        Attachment::create($validated);

        return redirect()->route('tenant.attachments.index')->with('success', 'Attachment created successfully.');
    }

    public function edit(Attachment $attachment)
    {
        return view('tenant.attachments.edit', compact('attachment'));
    }

    public function update(Request $request, Attachment $attachment)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'config' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('assets/attachments'), $filename);
            $validated['image'] = 'assets/attachments/' . $filename;
        }

        if ($request->filled('config')) {
            $validated['config'] = json_decode($request->config, true);
        }

        $attachment->update($validated);

        return redirect()->route('tenant.attachments.index')->with('success', 'Attachment updated successfully.');
    }

    public function destroy(Attachment $attachment)
    {
        $attachment->delete();
        return redirect()->route('tenant.attachments.index')->with('success', 'Attachment deleted successfully.');
    }
}
