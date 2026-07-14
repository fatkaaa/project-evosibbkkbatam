<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Candidate;
use App\Models\VoteScore;
use Illuminate\Http\Request;
use App\Models\PollingCategory;

class PublicVoterController extends Controller
{
    // Halaman input nama untuk voters umum
    public function enterName()
    {
        return view('public-voter.enter-name', [
            'title' => 'E-VOSI BBKK BATAM | Masukkan Nama',
        ]);
    }

    // Store nama ke session
    public function storeName(Request $request)
    {
        $request->validate([
            'voter_name' => 'required|string|min:3|max:255',
            'voter_email' => 'required|email|max:255',
        ], [
            'voter_name.required' => 'Nama harus diisi.',
            'voter_name.min' => 'Nama minimal 3 karakter.',
            'voter_name.max' => 'Nama maksimal 255 karakter.',
            'voter_email.required' => 'Email harus diisi.',
            'voter_email.email' => 'Format email tidak valid.',
        ]);

        $otp = sprintf("%06d", mt_rand(1, 999999));
        
        session([
            'unverified_name' => $request->voter_name,
            'unverified_email' => $request->voter_email,
            'otp_code' => $otp,
        ]);

        \Illuminate\Support\Facades\Mail::to($request->voter_email)
            ->send(new \App\Mail\VoterOtpMail($otp, $request->voter_name));

        return redirect()->route('public-voter.enterOtp')
            ->with('success', 'Kode OTP telah dikirim ke email Anda.');
    }

    public function enterOtp()
    {
        if (!session('unverified_email')) {
            return redirect()->route('public-voter.enterName');
        }

        return view('public-voter.enter-otp', [
            'title' => 'E-VOSI BBKK BATAM | Verifikasi OTP',
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp_code' => 'required|string|size:6']);

        if ($request->otp_code === session('otp_code')) {
            session([
                'public_voter_name' => session('unverified_name'),
                'public_voter_email' => session('unverified_email'),
            ]);
            
            session()->forget(['unverified_name', 'unverified_email', 'otp_code']);
            return redirect()->route('public-voter.selectCategory');
        }

        return redirect()->back()->with('error', 'Kode OTP tidak valid atau salah.');
    }

    // Halaman pilih category
    public function selectCategory()
    {
        if (!session('public_voter_email')) {
            return redirect()->route('public-voter.enterName')
                ->with('error', 'Silakan masukkan nama dan verifikasi email terlebih dahulu.');
        }

        $categories = PollingCategory::all();

        return view('public-voter.select-category', [
            'title' => 'E-VOSI BBKK BATAM | Pilih Kategori',
            'categories' => $categories,
            'voterName' => session('public_voter_name'),
        ]);
    }

    // Halaman kandidat berdasarkan category
    public function showCategory($categoryId)
    {
        if (!session('public_voter_email')) {
            return redirect()->route('public-voter.enterName')
                ->with('error', 'Silakan masukkan nama dan verifikasi email terlebih dahulu.');
        }

        $voterName = session('public_voter_name');
        $voterEmail = session('public_voter_email');
        $category = PollingCategory::findOrFail($categoryId);
        $candidates = $category->candidates()->orderBy('name', 'asc')->get();

        $alreadyVoted = Vote::where('voter_email', $voterEmail)
            ->where('polling_category_id', $category->id)
            ->exists();

        return view('public-voter.index', [
            'title' => 'E-VOSI BBKK BATAM | Kandidat untuk ' . $category->name,
            'candidates' => $candidates,
            'category' => $category,
            'userVote' => null,
            'voterName' => $voterName,
            'alreadyVoted' => $alreadyVoted,
        ]);
    }

    // Halaman vote untuk kandidat
    public function votePage(PollingCategory $category, Candidate $candidate)
    {
        if ($category->status === 'closed') {
            return redirect()->route('public-voter.selectCategory')
                ->with('error', 'Voting untuk kategori ini telah ditutup.');
        }

        if (!session('public_voter_email')) {
            return redirect()->route('public-voter.enterName')
                ->with('error', 'Silakan masukkan nama dan verifikasi email terlebih dahulu.');
        }

        $voterName = session('public_voter_name');

        // Load criteria
        $category->load('criteria');

        return view('public-voter.vote-page', [
            'title' => 'Vote ' . $candidate->name,
            'category' => $category,
            'candidate' => $candidate,
            'voterName' => $voterName,
        ]);
    }

    // Store vote
    public function storeVote(Request $request, PollingCategory $category, Candidate $candidate)
    {
        if ($category->status === 'closed') {
            return redirect()->route('public-voter.selectCategory')
                ->with('error', 'Voting untuk kategori ini telah ditutup.');
        }

        if (!session('public_voter_email')) {
            return redirect()->route('public-voter.enterName')
                ->with('error', 'Silakan masukkan nama dan verifikasi email terlebih dahulu.');
        }

        $voterName = session('public_voter_name');
        $voterEmail = session('public_voter_email');

        $alreadyVoted = Vote::where('voter_email', $voterEmail)
            ->where('polling_category_id', $category->id)
            ->exists();
            
        if ($alreadyVoted) {
            return redirect()->route('public-voter.index', $category->id)
                ->with('error', 'Anda sudah memberikan suara untuk kategori ini dengan email tersebut.');
        }

        $request->validate([
            'criteria' => 'required|array',
            'criteria.*' => 'required|integer|min:1|max:5',
            'suggestion' => 'required|string',
        ]);

        $vote = Vote::create([
            'user_id' => null,
            'voter_name' => $voterName,
            'voter_email' => $voterEmail,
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

        return redirect()->route('public-voter.result', ['category_id' => $category->id])
            ->with('success', 'Terima kasih, suara Anda sudah tercatat!');
    }

    // Hasil voting — versi yang benar
    public function result(Request $request)
    {
        if (!session('public_voter_email')) {
            return redirect()->route('public-voter.enterName')
                ->with('error', 'Silakan masukkan nama dan verifikasi email terlebih dahulu.');
        }

        $voterName = session('public_voter_name');
        $voterEmail = session('public_voter_email');

        // Ambil category
        $category = PollingCategory::findOrFail($request->category_id);

        // Ambil vote terbaru dari voter ini untuk kategori tersebut
        $vote = Vote::where('voter_email', $voterEmail)
            ->where('polling_category_id', $category->id)
            ->latest()
            ->first();

        // Jika ada vote, ambil kandidatnya
        $candidate = $vote ? Candidate::find($vote->candidate_id) : null;

        return view('public-voter.result', [
            'title' => 'E-VOSI BBKK BATAM | Terima Kasih',
            'candidate' => $candidate,
            'category' => $category,
            'voterName' => $voterName,
        ]);
    }
}
