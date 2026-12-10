<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $latestActivities = Activity::with('category')
            ->where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('activities')->orderBy('name')->get();

        return view('home', compact('latestActivities', 'categories'));
    }

    public function index(Request $request)
    {
        $query = Activity::with('category');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('lokasi')) {
            $query->where('location', $request->lokasi);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('start_date', '>=', $request->tanggal);
        }

        $activities = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Activity::select('location')->distinct()->orderBy('location')->pluck('location');

        return view('activities.index', compact('activities', 'categories', 'locations'));
    }

    public function show(Activity $activity)
    {
        $activity->load('category');

        return view('activities.show', compact('activity'));
    }
}