<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-primary">Rekap Kandidat - {{ $category->name }}</h4>
        <div>
            <a href="{{ route('polling-category.recap.export-excel', $category->id) }}" class="btn btn-sm btn-success shadow-sm mr-2">
                <i class="fas fa-file-excel"></i> Ekspor Excel
            </a>
            <a href="{{ route('polling-category.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Rekap Kandidat</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="recapTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Kandidat</th>
                            <th>Total Suara</th>
                            <th>Total Poin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($candidates as $c)
                            <tr>
                                <td>{{ $c['name'] }}</td>
                                <td>{{ $c['total_votes'] }}</td>
                                <td>{{ $c['total_points'] }}</td>
                                <td>
                                    <a href="{{ route('polling-category.suggestions', ['category' => $category->id, 'candidate' => $c['id']]) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-comments"></i> Lihat Masukan
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#recapTable').DataTable();
        });
    </script>
</x-layout>
