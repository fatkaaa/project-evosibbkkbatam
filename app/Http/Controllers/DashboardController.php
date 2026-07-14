<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Mail\VotingReportMail;
use App\Models\PollingCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = PollingCategory::with('candidates')->get();

        return view('dashboard.index', [
            'title' => 'E-VOSI BBKK | Dashboard',
            'votersAll' => User::where('role', 'voter')->count(),
            'totalCategories' => $categories->count(),
            'categories' => $categories,
        ]);
    }

    public function chartData($categoryId)
    {
        $candidates = Candidate::with(['votes.scores'])
            ->where('polling_category_id', $categoryId)
            ->get();

        $candidatesWithScores = $candidates->map(function ($candidate) {
            $scores = $candidate->votes->flatMap->scores->pluck('score');
            $totalPoints = $scores->sum();
            $totalVoter = $candidate->votes->count();

           return [
                'id' => $candidate->id,
                'name' => $candidate->name,
                'election_number' => $candidate->election_number,
                'total_voter' => $totalVoter,
                'total_points' => $totalPoints,
            ];
        });

        // kirim semua kandidat (biar chart nggak crash kalau < 3 kandidat)
        return response()->json([
            'labels' => $candidatesWithScores->pluck('name'),
            'votes'  => $candidatesWithScores->pluck('total_voter'),
            'scores' => $candidatesWithScores->pluck('total_points'),
        ]);
    }

    public function generatePdf()
    {
        $data = $this->buildReportData();

        $pdf = Pdf::loadView('dashboard.pdf', $data);
        return $pdf->stream('voting-report-' . now()->format('Y-m-d') . '.pdf');
    }


    public function sendReportEmails(Request $request)
    {
        $data = $this->buildReportData();

        $pdf = Pdf::loadView('dashboard.pdf', $data);
        $pdfContent = $pdf->output();

        $sentCount = 0;
        $failedCount = 0;

        if ($request->sendOption === 'single') {
            $email = $request->singleEmail;

            try {
                Mail::to($email)->send(new VotingReportMail($pdfContent, $data));
                $sentCount++;
            } catch (\Exception $e) {
                $failedCount++;
                Log::error("Failed to send email to {$email}: " . $e->getMessage());
            }

            $message = $sentCount > 0 ? "Email sent successfully to {$email}" : "Failed to send email to {$email}";
        } else {
            $recipients = User::whereIn('role', ['voter', 'admin'])
                ->whereNotNull('email')
                ->get();

            foreach ($recipients as $recipient) {
                try {
                    Mail::to($recipient->email)->send(new VotingReportMail($pdfContent, $data));
                    $sentCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    Log::error("Failed to send email to {$recipient->email}: " . $e->getMessage());
                }
            }

            $message = "Emails sent successfully to {$sentCount} recipients. Failed: {$failedCount}";
        }

        return response()->json([
            'success'      => $sentCount > 0,
            'message'      => $message,
            'sent_count'   => $sentCount,
            'failed_count' => $failedCount,
        ]);
    }


    protected function buildReportData(): array
    {
        // Hitung total suara dari semua votes (termasuk voters umum)
        $totalVotes = Vote::count();
        $votesTerdaftar = Vote::whereNotNull('user_id')->count();
        $votesUmum = Vote::whereNull('user_id')->count();

        $categories = PollingCategory::with('candidates.votes.scores')->get();

        $categoryData = [];
        $chartData = [];

        foreach ($categories as $category) {
            $categoryVotesTotal = 0;
            $candidatesData = [];

            foreach ($category->candidates as $candidate) {
                $voteCount = $candidate->votes->count();

                $scores = $candidate->votes->flatMap->scores->pluck('score');
                $avgScore = $scores->count() > 0 ? round($scores->avg(), 2) : 0;

                $candidatesData[$candidate->name] = [
                    'votes'     => $voteCount,
                    'avg_score' => $avgScore,
                ];

                $categoryVotesTotal += $voteCount;
                $chartData[$category->name][$candidate->name] = $voteCount;
            }

            $sortedCandidates = collect($candidatesData)
                ->sortByDesc(fn($item) => [$item['votes'], $item['avg_score']])
                ->toArray();

            // Hitung votes terdaftar dan umum per kategori
            $votesTerdaftarCategory = Vote::where('polling_category_id', $category->id)
                ->whereNotNull('user_id')
                ->count();
            $votesUmumCategory = Vote::where('polling_category_id', $category->id)
                ->whereNull('user_id')
                ->count();

            $categoryData[$category->name] = [
                'totalVotes'       => $categoryVotesTotal,
                'votesTerdaftar'   => $votesTerdaftarCategory,
                'votesUmum'        => $votesUmumCategory,
                'candidates'       => $sortedCandidates,
            ];
        }

        $candidateVoteData = Candidate::withCount('votes')
            ->get()
            ->pluck('votes_count', 'election_number')
            ->toArray();

        return [
            'global' => [
                'totalVotes'    => $totalVotes,
                'votesTerdaftar' => $votesTerdaftar,
                'votesUmum'     => $votesUmum,
            ],
            'categories'        => $categoryData,
            'chartData'         => $chartData,
            'candidateVoteData' => $candidateVoteData,
            'date'              => now()->format('F j, Y'),
        ];
    }
}
