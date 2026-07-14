<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-primary">Detail Vote - {{ $category->name }}</h4>
        <div>
            <a href="{{ route('polling-category.recap', $category->id) }}" class="btn btn-sm btn-info">
                <i class="fas fa-chart-bar"></i> Rekap
            </a>
            <a href="{{ route('polling-category.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @include('components.alerts')

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Vote
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $votes->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Voters Terdaftar
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $votes->where('voter_type', 'Terdaftar')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Voters Umum
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $votes->where('voter_type', 'Umum')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-friends fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Semua Vote</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="voteDetailsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Voter</th>
                            <th>Email / Tipe</th>
                            <th>Jenis Voter</th>
                            <th>Kandidat Dipilih</th>
                            <th>Total Poin</th>
                            <th>Detail Poin</th>
                            <th>Waktu Vote</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($votes as $index => $vote)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $vote['voter_name'] ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    @if ($vote['voter_type'] === 'Terdaftar')
                                        <span class="text-primary">{{ $vote['voter_email'] ?? '-' }}</span>
                                    @else
                                        <span class="text-warning">Voter Umum</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($vote['voter_type'] === 'Terdaftar')
                                        <span class="badge badge-success">Terdaftar</span>
                                    @else
                                        <span class="badge badge-warning">Umum</span>
                                    @endif
                                </td>
                                <td>{{ $vote['candidate_name'] ?? 'N/A' }}</td>
                                <td>
                                    <strong>{{ $vote['total_score'] ?? 0 }}</strong>
                                </td>
                                <td>
                                    @if (isset($vote['scores']) && $vote['scores']->count() > 0)
                                        <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                                            data-target="#scoreModal{{ $vote['id'] }}">
                                            <i class="fas fa-eye"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $vote['created_at'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modals untuk detail poin (di luar table) --}}
    @foreach ($votes as $vote)
        @if (isset($vote['scores']) && $vote['scores']->count() > 0)
            <div class="modal fade" id="scoreModal{{ $vote['id'] }}" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Poin - {{ $vote['voter_name'] ?? 'N/A' }}</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Kriteria</th>
                                        <th>Poin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vote['scores'] as $score)
                                        <tr>
                                            <td>{{ optional($score->criteria)->name ?? 'Kriteria tidak ditemukan' }}
                                            </td>
                                            <td><strong>{{ $score->score ?? '-' }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Total</th>
                                        <th>{{ $vote['total_score'] ?? 0 }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @if ($votes->count() > 0)
        <script>
            $(document).ready(function() {
                $('#voteDetailsTable').DataTable({
                    "order": [
                        [7, "desc"]
                    ], // Sort by waktu vote descending
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                    },
                    "pageLength": 25,
                    "lengthMenu": [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "Semua"]
                    ]
                });
            });
        </script>
    @endif
</x-layout>
