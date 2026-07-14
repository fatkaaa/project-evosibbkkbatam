<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-primary">Kategori Pemilihan</h4>
        <a href="#" class="btn btn-sm btn-success shadow-sm" data-toggle="modal" data-target="#addCategoryModal">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Kategori
        </a>
    </div>

    <!-- Alert -->
    @if ($errors->any() || session('message'))
        <div class="alert alert-{{ $errors->any() ? 'danger' : 'success' }} alert-dismissible fade show mx-auto my-4"
            role="alert">
            @foreach ($errors->all() as $error)
                <strong>{{ $error }}</strong><br>
            @endforeach
            @if (session('message'))
                {{ session('message') }}
            @endif
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Tabel Kategori -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="categoryTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Total Kandidat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr data-id="{{ $category->id }}">
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->candidates_count }}</td>
                                <td>
                                    <!-- Lihat Kandidat -->
                                    <a href="{{ route('candidate.index', ['category_id' => $category->id]) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Kandidat
                                    </a>

                                    <a href="{{ route('criteria.index', $category->id) }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-list"></i> Kelola Penilaian
                                    </a>

                                    <button class="btn btn-warning btn-sm edit-category" data-id="{{ $category->id }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ route('polling-category.destroy', $category->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>

                                    <a href="{{ route('polling-category.recap', $category->id) }}"
                                        class="btn btn-secondary btn-sm">
                                        <i class="fas fa-chart-bar"></i> Rekap Kandidat
                                    </a>

                                    <a href="{{ route('polling-category.vote-details', $category->id) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-list-alt"></i> Detail Vote
                                    </a>

                                    @if($category->status === 'active')
                                        <form action="{{ route('polling-category.close', $category->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-dark btn-sm" onclick="return confirm('Apakah Anda yakin menutup polling ini?')">
                                                <i class="fas fa-lock"></i> Tutup Polling
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('polling-category.certificate', $category->id) }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-file-pdf"></i> Cetak Sertifikat PDF
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kategori -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('polling-category.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kategori Pemilihan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Tambah Kategori</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kategori Pemilihan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" id="editCategoryName" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Perbarui Kategori</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kandidat -->
    <div class="modal fade" id="candidatesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Kandidat</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="candidatesContent">
                    <p>Memuat data kandidat...</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        $(document).ready(function() {
            $('#categoryTable').DataTable();

            // Modal Edit
            $('.edit-category').click(function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const description = $(this).data('description');

                $('#editCategoryName').val(name);
                $('#editCategoryDescription').val(description);
                $('#editCategoryForm').attr('action', `/polling-category/${id}`);
                $('#editCategoryModal').modal('show');
            });

            // Modal Kandidat
            $('.view-candidates').click(function() {
                const id = $(this).data('id');
                $('#candidatesContent').html('Memuat data kandidat...');
                $('#candidatesModal').modal('show');

                $.get(`/polling-category/${id}/candidates`, function(data) {
                    let html = `<h6>Kategori: ${data.category.name}</h6>`;
                    html += '<ul class="list-group">';
                    if (data.candidates.length > 0) {
                        data.candidates.forEach(candidate => {
                            html +=
                                `<li class="list-group-item">${candidate.name} (Nomor Urut: ${candidate.election_number})</li>`;
                        });
                    } else {
                        html +=
                            '<li class="list-group-item">Belum ada kandidat di kategori ini</li>';
                    }
                    html += '</ul>';
                    $('#candidatesContent').html(html);
                });
            });
        });
    </script>
</x-layout>
