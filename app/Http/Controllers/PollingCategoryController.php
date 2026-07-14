<?php

namespace App\Http\Controllers;

use App\Models\PollingCategory;
use App\Models\Vote;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PollingCategoryController extends Controller
{
    /**
     * Display a listing of the polling categories.
     */
    public function index()
    {
        // Ambil semua kategori beserta jumlah kandidat
        $categories = PollingCategory::withCount('candidates')->get();

        return view('polling-category.index', [
            'title' => 'Kategori Pemilihan',
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created polling category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:polling_categories,name',
        ]);

        PollingCategory::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('message', 'Kategori pemilihan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified polling category.
     */
    public function edit($id)
    {
        $category = PollingCategory::findOrFail($id);
        return response()->json($category);
    }

    /**
     * Update the specified polling category in storage.
     */
    public function update(Request $request, $id)
    {
        $category = PollingCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:polling_categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('message', 'Polling category updated successfully.');
    }

    /**
     * Remove the specified polling category from storage.
     */
    public function destroy($id)
    {
        $category = PollingCategory::findOrFail($id);

        // Opsional: hapus semua kandidat di kategori ini jika perlu
        // $category->candidates()->delete();

        $category->delete();

        return redirect()->back()->with('message', 'Polling category deleted successfully.');
    }

    /**
     * Get candidates by category for AJAX request.
     */
    public function candidates($id)
    {
        $category = PollingCategory::with('candidates')->findOrFail($id);

        return response()->json([
            'category' => $category,
            'candidates' => $category->candidates
        ]);
    }

    public function recap($id)
{
    $category = PollingCategory::with(['candidates.votes.scores'])->findOrFail($id);

    $candidates = $category->candidates->map(function ($candidate) {
        $totalVotes = $candidate->votes->count();
        $totalPoints = $candidate->votes->flatMap->scores->sum('score');

        return [
            'id' => $candidate->id,
            'name' => $candidate->name,
            'total_votes' => $totalVotes,
            'total_points' => $totalPoints,
        ];
    })
    ->sortByDesc('total_points')        // ⬅ URUTKAN TERTINGGI → RENDAH
    ->values();                         // ⬅ rapikan index array (opsional)

    return view('polling-category.recap', [
        'title' => 'Rekap Kandidat - ' . $category->name,
        'category' => $category,
        'candidates' => $candidates,
    ]);
}

    public function candidateSuggestions($categoryId, $candidateId)
    {
        $category = PollingCategory::findOrFail($categoryId);
        $candidate = \App\Models\Candidate::findOrFail($candidateId);

        $votes = Vote::with(['user'])
            ->where('polling_category_id', $categoryId)
            ->where('candidate_id', $candidateId)
            ->whereNotNull('suggestion')
            ->where('suggestion', '!=', '')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('polling-category.suggestions', [
            'title' => 'Masukan untuk ' . $candidate->name,
            'category' => $category,
            'candidate' => $candidate,
            'votes' => $votes,
        ]);
    }

    /**
     * Show vote details for a category (including general voters)
     */
    public function voteDetails($id)
    {
        $category = PollingCategory::findOrFail($id);

        // Get all votes for this category with user and candidate info
        $votes = Vote::with(['user', 'candidate', 'scores.criteria'])
            ->where('polling_category_id', $id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($vote) {
                return [
                    'id' => $vote->id,
                    'voter_name' => $vote->user_id ? ($vote->user ? $vote->user->name : 'User tidak ditemukan') : ($vote->voter_name ?? 'N/A'),
                    'voter_email' => $vote->user_id ? ($vote->user ? $vote->user->email : 'Email tidak ditemukan') : 'Voter Umum',
                    'voter_type' => $vote->user_id ? 'Terdaftar' : 'Umum',
                    'candidate_name' => $vote->candidate ? $vote->candidate->name : 'Kandidat tidak ditemukan',
                    'total_score' => $vote->scores->sum('score'),
                    'scores' => $vote->scores, // Tetap collection untuk bisa diakses dengan ->count()
                    'created_at' => $vote->created_at ? $vote->created_at->format('d/m/Y H:i') : '-',
                    'created_at_raw' => $vote->created_at, // Untuk sorting
                ];
            });

        return view('polling-category.vote-details', [
            'title' => 'Detail Vote - ' . $category->name,
            'category' => $category,
            'votes' => $votes,
        ]);
    }
    public function close($id)
    {
        $category = PollingCategory::findOrFail($id);
        $category->update(['status' => 'closed']);
        return redirect()->back()->with('message', 'Polling berhasil ditutup.');
    }

    public function certificate($id)
    {
        $category = PollingCategory::with(['candidates.votes.scores.criteria'])->findOrFail($id);

        if ($category->status !== 'closed') {
            return redirect()->back()->withErrors(['Kategori polling belum ditutup.']);
        }

        // Cari kandidat dengan poin tertinggi
        $winner = $category->candidates->map(function ($candidate) {
            $totalPoints = $candidate->votes->flatMap->scores->sum('score');
            $candidate->total_points = $totalPoints;
            return $candidate;
        })
        ->sortByDesc('total_points')
        ->first();

        if (!$winner) {
            return redirect()->back()->withErrors(['Kandidat tidak ditemukan atau belum ada suara.']);
        }

        // Hitung rata-rata nilai tiap kriteria untuk pemenang
        $criteriaScores = [];
        foreach ($winner->votes as $vote) {
            foreach ($vote->scores as $score) {
                $criteriaId = $score->criteria_id;
                if (!isset($criteriaScores[$criteriaId])) {
                    $criteriaScores[$criteriaId] = [
                        'name' => $score->criteria ? $score->criteria->name : 'Kriteria',
                        'total' => 0,
                        'count' => 0,
                    ];
                }
                $criteriaScores[$criteriaId]['total'] += $score->score;
                $criteriaScores[$criteriaId]['count']++;
            }
        }

        $tableValues = [];
        $i = 1;
        $totalRataRata = 0;
        foreach ($criteriaScores as $criteria) {
            $average = $criteria['count'] > 0 ? $criteria['total'] / $criteria['count'] : 0;
            $totalRataRata += $average;
            $tableValues[] = [
                'no' => $i++,
                'nama_kriteria' => $criteria['name'],
                'rata_rata' => number_format($average, 2, ',', '.')
            ];
        }

        // Generate Sertifikat
        $templatePath = public_path('template/img/draft sertifikat EVOSI.docx');
        
        if (!file_exists($templatePath)) {
            return redirect()->back()->withErrors(['Template sertifikat tidak ditemukan di ' . $templatePath]);
        }

        $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);
        $templateProcessor->setValue('nama_kandidat', $winner->name);
        $templateProcessor->setValue('nama_kategori', $category->name);
        $templateProcessor->setValue('total_rata_rata', number_format($totalRataRata, 2, ',', '.'));

        // Jika tabel kriteria ada, clone row untuk tabel tersebut
        if (count($tableValues) > 0) {
            try {
                // Di template word, buat tabel dengan satu baris berisikan:
                // ${no} | ${nama_kriteria} | ${rata_rata}
                $templateProcessor->cloneRowAndSetValues('no', $tableValues);
            } catch (\Exception $e) {
                // Jika tag ${no} tidak ditemukan di tabel template, abaikan agar tidak error
            }
        }

        $fileNameStr = preg_replace('/[^A-Za-z0-9]/', '_', $winner->name);
        // Path absolut Windows (ganti slash ke backslash agar PowerShell tidak bingung)
        $savePath = str_replace('/', '\\', storage_path('app\public\Sertifikat_Pemenang_' . $fileNameStr . '.docx'));
        $pdfPath  = str_replace('/', '\\', storage_path('app\public\Sertifikat_Pemenang_' . $fileNameStr . '.pdf'));
        
        $templateProcessor->saveAs($savePath);

        // Menulis script PowerShell untuk memerintah MS Word melakukan Export PDF
        $psScript = "
\$word = New-Object -ComObject Word.Application
\$word.Visible = \$false
\$doc = \$word.Documents.Open('$savePath')
\$doc.SaveAs('$pdfPath', 17)
\$doc.Close()
\$word.Quit()
";
        $psPath = storage_path('app/public/convert.ps1');
        file_put_contents($psPath, $psScript);

        // Eksekusi PowerShell
        shell_exec("powershell.exe -ExecutionPolicy Bypass -File \"$psPath\"");

        // Bersihkan file sementara
        if (file_exists($psPath)) @unlink($psPath);
        if (file_exists($savePath)) @unlink($savePath);

        // Download hasilnya jika sukses, jika gagal kembali download word saja
        if (file_exists($pdfPath)) {
            return response()->download($pdfPath)->deleteFileAfterSend(true);
        } else {
            return response()->download($savePath)->deleteFileAfterSend(true);
        }
    }

    public function exportRecapExcel($id)
    {
        $category = PollingCategory::with(['candidates.votes.scores'])->findOrFail($id);

        $candidates = $category->candidates->map(function ($candidate) {
            $totalVotes = $candidate->votes->count();
            $totalPoints = $candidate->votes->flatMap->scores->sum('score');
            $suggestions = $candidate->votes->whereNotNull('suggestion')->where('suggestion', '!=', '')->pluck('suggestion')->toArray();

            return [
                'name' => $candidate->name,
                'total_votes' => $totalVotes,
                'total_points' => $totalPoints,
                'suggestions' => $suggestions,
            ];
        })->sortByDesc('total_points')->values();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        // Judul
        $sheet->setCellValue('A1', 'REKAP KANDIDAT KATEGORI: ' . strtoupper($category->name));
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Nama Kandidat');
        $sheet->setCellValue('C3', 'Total Suara');
        $sheet->setCellValue('D3', 'Total Poin');
        $sheet->setCellValue('E3', 'Masukan / Saran');

        $sheet->getStyle('A3:E3')->getFont()->setBold(true);
        $sheet->getStyle('A3:E3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3:E3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $row = 4;
        foreach ($candidates as $index => $candidate) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $candidate['name']);
            $sheet->setCellValue('C' . $row, $candidate['total_votes']);
            $sheet->setCellValue('D' . $row, $candidate['total_points']);

            $suggestionsText = '';
            if (count($candidate['suggestions']) > 0) {
                foreach ($candidate['suggestions'] as $idx => $sug) {
                    $suggestionsText .= '- ' . $sug . "\n";
                }
            } else {
                $suggestionsText = '-';
            }

            $sheet->setCellValue('E' . $row, trim($suggestionsText));
            // Aktifkan Wrap Text untuk cell masukan agar rapi
            $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
            $sheet->getStyle('A' . $row . ':D' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
            $sheet->getStyle('E' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

            $row++;
        }

        // Auto-sizing kolom kecuali saran (kita buat lebar fixed)
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);
        $sheet->getColumnDimension('E')->setWidth(60);

        // Styling border
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('A3:E' . ($row - 1))->applyFromArray($styleArray);

        // Download
        $writer = new Xlsx($spreadsheet);
        $filename = 'Rekap_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $category->name) . '_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
}
