<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\PollingCategory;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index(PollingCategory $category)
    {
        $criterias = $category->criteria()->latest()->get();
        return view('polling-category.criteria', compact('category', 'criterias'));
    }

    public function store(Request $request, PollingCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->criteria()->create([
            'name' => $request->name,
        ]);

        return redirect()->route('criteria.index', $category->id)
            ->with('message', 'Kriteria berhasil ditambahkan.');
    }

    public function update(Request $request, PollingCategory $category, Criteria $criteria)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $criteria->update(['name' => $request->name]);

        return redirect()->route('criteria.index', $category->id)
            ->with('message', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(PollingCategory $category, Criteria $criteria)
    {
        $criteria->delete();

        return redirect()->route('criteria.index', $category->id)
            ->with('message', 'Kriteria berhasil dihapus.');
    }
}
