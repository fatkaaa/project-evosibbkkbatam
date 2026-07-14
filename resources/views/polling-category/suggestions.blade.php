<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-primary">Saran dan Masukan - {{ $candidate->name }}</h4>
        <a href="{{ route('polling-category.recap', $category->id) }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Rekap
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Kategori: {{ $category->name }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="suggestionsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Nama Voter</th>
                            <th width="20%">Tipe Voter</th>
                            <th width="55%">Saran & Masukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($votes as $index => $vote)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $vote->user_id ? ($vote->user->name ?? 'User Tidak Ditemukan') : ($vote->voter_name ?? 'N/A') }}</td>
                                <td>
                                    @if($vote->user_id)
                                        <span class="badge bg-primary text-white">Terdaftar</span>
                                    @else
                                        <span class="badge bg-success text-white">Umum</span>
                                    @endif
                                </td>
                                <td>{{ $vote->suggestion }}</td>
                            </tr>
                        @endforeach
                        
                        @if($votes->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center">Belum ada saran dan masukan untuk kandidat ini.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            if ($('#suggestionsTable tbody tr:not(.text-center)').length > 0) {
                $('#suggestionsTable').DataTable();
            }
        });
    </script>
</x-layout>
