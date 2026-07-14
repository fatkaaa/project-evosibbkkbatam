<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Models\PollingCategory;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    /**
     * Display all candidates or candidates by selected category.
     */
    public function index(Request $request)
    {
        $categories = PollingCategory::withCount('candidates')->get();
        // Jika ada category_id dari query parameter, filter kandidat
        if ($request->has('category_id') && $request->category_id) {
            $candidates = Candidate::where('polling_category_id', $request->category_id)->get();
            $selectedCategory = PollingCategory::find($request->category_id);
            $title = "Kandidat untuk kategori: " . ($selectedCategory->name ?? 'Unknown');
        } else {
            $candidates = Candidate::get();
            $selectedCategory = null;
            $title = 'E-VOSI BBKK | Daftar Kandidat';
        }

        return view('candidate.index', [
            'title' => $title,
            'candidates' => $candidates,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Store a newly created candidate in storage.
     */
    public function store(Request $request)
    {
       $validatedData = $request->validate([
    'name' => [
        'required',
        Rule::unique('candidates')->where(function ($query) use ($request) {
            return $query->where('polling_category_id', $request->polling_category_id);
        }),
    ],
    'polling_category_id' => 'required|exists:polling_categories,id',
    'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
]);

        // Handle picture upload
        if ($request->hasFile('picture')) {
            $pictureFile = $request->file('picture');
            $pictureName = uniqid('picture_') . '.' . $pictureFile->getClientOriginalExtension();
            $pictureFile->storeAs('candidate-pictures', $pictureName);
            $validatedData['picture'] = $pictureName;
        } else {
            $validatedData['picture'] = 'template/img/User-Pict-Profil.svg.png';
        }

        Candidate::create($validatedData);

        return redirect()->back()->with('success', 'Candidate added successfully!');
    }

    /**
     * Show the form for editing the specified candidate.
     */
    public function edit($id)
    {
        $candidate = Candidate::findOrFail($id);
        return response()->json($candidate);
    }

    /**
     * Update the specified candidate in storage.
     */
    public function update(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);

        $validatedData = $request->validate([
            'name' => [
                'required',
                Rule::unique('candidates')->ignore($candidate->id)->where(function ($query) use ($request) {
                    return $query->where('polling_category_id', $request->polling_category_id);
                }),
            ],
            'polling_category_id' => 'required|exists:polling_categories,id',
            'picture' => $request->hasFile('picture') ? 'nullable|image|mimes:jpeg,png,jpg|max:2048' : 'nullable',
        ]);


        // Handle picture
        if ($request->hasFile('picture')) {
            if ($candidate->picture && Storage::exists($candidate->picture)) {
                Storage::delete($candidate->picture);
            }
            $pictureFile = $request->file('picture');
            $pictureName = uniqid('picture_') . '.' . $pictureFile->getClientOriginalExtension();
            $pictureFile->storeAs('candidate-pictures', $pictureName);
            $validatedData['picture'] = $pictureName;
        } else {
            $validatedData['picture'] = 'template/img/User-Pict-Profil.svg.png';
        }

        $candidate->update($validatedData);

        return redirect()->back()->with('message', 'Candidate updated successfully!');
    }

    /**
     * Remove the specified candidate from storage.
     */
    public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);

        if ($candidate->picture && Storage::exists($candidate->picture)) {
            Storage::delete($candidate->picture);
        }

        if ($candidate->resume && Storage::exists($candidate->resume)) {
            Storage::delete($candidate->resume);
        }

        $candidate->delete();

        return redirect()->back()->with('message', 'Candidate deleted successfully!');
    }

    /**
     * Get candidates by category via AJAX (optional)
     */
    public function byCategory($categoryId)
    {
        $category = PollingCategory::with('candidates')->findOrFail($categoryId);

        return response()->json([
            'category' => $category,
            'candidates' => $category->candidates,
        ]);
    }
}
