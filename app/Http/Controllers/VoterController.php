<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use App\Models\Candidate;
use App\Models\VoteScore;
use Illuminate\Http\Request;
use App\Models\PollingCategory;
use Illuminate\Support\Facades\Auth;

class VoterController extends Controller
{
    // 1️⃣ Halaman pilih category
    public function selectCategory()
    {
        $categories = PollingCategory::all();

        return view('voter.select-category', [
            'title' => 'E-VOSI BBKK BATAM | Pilih Kategori',
            'categories' => $categories
        ]);
    }

    public function showCategory($categoryId)
{
    $user = Auth::user();

    $category = PollingCategory::findOrFail($categoryId);

    // 🔽 Tambahkan ORDER BY disini
    $candidates = $category->candidates()
        ->orderBy('name', 'asc')   // ⬅ TAMBAHAN
        ->get();

    // Cek apakah user sudah vote di category ini
    $userVote = Vote::where('user_id', $user->id)
        ->where('polling_category_id', $categoryId)
        ->first();

    if ($userVote) {
        return redirect()->route('voter.result', ['category_id' => $categoryId]);
    }

    return view('voter.index', [
        'title' => 'E-VOSI BBKK BATAM | Kandidat untuk ' . $category->name,
        'candidates' => $candidates,
        'category' => $category,
        'userVote' => $userVote,
    ]);
}

    public function votePage(PollingCategory $category, Candidate $candidate)
    {
        if ($category->status === 'closed') {
            return redirect()->route('voter.selectCategory')
                ->with('error', 'Voting untuk kategori ini telah ditutup.');
        }

        $userVote = Vote::where('user_id', Auth::id())
            ->where('polling_category_id', $category->id)
            ->first();

        if ($userVote) {
            return redirect()->route('voter.selectCategory')
                ->with('error', 'Anda sudah memilih di kategori ini.');
        }

        return view('voter.vote-page', [
            'title' => 'Vote ' . $candidate->name,
            'category' => $category,
            'candidate' => $candidate,
        ]);
    }

    public function storeVote(Request $request, PollingCategory $category, Candidate $candidate)
    {
        if ($category->status === 'closed') {
            return redirect()->route('voter.selectCategory')
                ->with('error', 'Voting untuk kategori ini telah ditutup.');
        }

        $request->validate([
            'criteria' => 'required|array',
            'criteria.*' => 'required|integer|min:1|max:5',
            'suggestion' => 'required|string',
        ]);

        $vote = Vote::create([
            'user_id' => Auth::id(),
            'candidate_id' => $candidate->id,
            'polling_category_id' => $category->id,
            'suggestion' => $request->suggestion,
        ]);

        foreach ($request->criteria as $criterionId => $score) {
            VoteScore::create([
                'vote_id' => $vote->id,
                'criteria_id' => $criterionId,
                'score' => $score,
            ]);
        }

        return redirect()->route('voter.result', ['category_id' => $category->id])
            ->with('success', 'Terima kasih, suara Anda sudah tercatat!');
    }

    // 5️⃣ Hasil voting
    public function result(Request $request)
    {
        $user = Auth::user();
        $categoryId = $request->category_id;

        // Ambil kategori
        $category = PollingCategory::findOrFail($categoryId);

        // Ambil vote user untuk kategori ini
        $vote = Vote::where('user_id', $user->id)
        ->where('polling_category_id', $categoryId)
        ->first();

        // Ambil kandidat yang dipilih user
        $candidate = Candidate::find($vote->candidate_id);

        return view('voter.result', [
            'title' => 'E-VOSI BBKK BATAM | Terima Kasih',
            'candidate' => $candidate, // ⬅ ditambahkan
            'category' => $category, // ⬅ ditambahkan
        ]);
    }
}