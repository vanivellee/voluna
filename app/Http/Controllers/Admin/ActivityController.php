<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('category')->latest()->paginate(10);

        $totalCount = Activity::count();
        $activeCount = Activity::where('status', 'aktif')->count();
        $finishedCount = Activity::where('status', 'selesai')->count();

        return view('admin.activities.index', compact(
            'activities', 'totalCount', 'activeCount', 'finishedCount'
        ));
    }

    public function create()
    {
        $activity = new Activity();
        $categories = Category::orderBy('name')->get();

        return view('admin.activities.create', compact('activity', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Activity::create($validated);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.activities.edit', compact('activity', 'categories'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('poster')) {
            if ($activity->poster) {
                Storage::disk('public')->delete($activity->poster);
            }
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $activity->update($validated);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->poster) {
            Storage::disk('public')->delete($activity->poster);
        }

        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'organizer' => 'required|string|max:150',
            'location' => 'required|string|max:100',
            'registration_deadline' => 'required|date',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'registration_url' => 'required|url|max:255',
            'status' => 'required|in:aktif,selesai',
            'poster' => 'nullable|image|max:2048',
        ];
    }
}