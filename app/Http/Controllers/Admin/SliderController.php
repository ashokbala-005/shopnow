<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'image_url'   => 'nullable|string',
        ]);

        $imagePath = $this->resolveImage($request);

        Slider::create([
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image'       => $imagePath,
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.sliders.index')
                         ->with('success', 'Slider created successfully!');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.form', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'image_url'   => 'nullable|string',
        ]);

        $imagePath = $this->resolveImage($request, $slider->image);

        $slider->update([
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image'       => $imagePath,
            'sort_order'  => $request->sort_order ?? $slider->sort_order,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.sliders.index')
                         ->with('success', 'Slider updated successfully!');
    }

    public function destroy(Slider $slider)
    {
        // Delete uploaded file if stored locally
        if ($slider->image && !str_starts_with($slider->image, 'http')) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')
                         ->with('success', 'Slider deleted.');
    }

    // ─── Helper: resolve image from upload or URL ──────────────────
    private function resolveImage(Request $request, ?string $existing = null): ?string
    {
        if ($request->hasFile('image')) {
            // Delete old local file
            if ($existing && !str_starts_with($existing, 'http')) {
                Storage::disk('public')->delete($existing);
            }
            return $request->file('image')->store('sliders', 'public');
        }

        if ($request->filled('image_url')) {
            return $request->image_url;
        }

        return $existing;
    }
}
