<x-layout>
    <x-slot:title>Kelola Penilaian - {{ $category->name }}</x-slot:title>

    <div class="d-flex justify-content-between mb-4">
        <h4 class="text-primary">Kelola Penilaian untuk {{ $category->name }}</h4>
        <a href="{{ route('polling-category.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Form Tambah Penilaian -->
    <form action="{{ route('criteria.store', $category->id) }}" method="POST" class="mb-4">
        @csrf
        <div class="input-group">
            <input type="text" name="name" class="form-control" placeholder="Nama Penilaian" required>
            <div class="input-group-append">
                <button class="btn btn-success" type="submit">Tambah</button>
            </div>
        </div>
    </form>

    <!-- Daftar Penilaian -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Penilaian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($criterias as $criteria)
                        <tr>
                            <td>{{ $criteria->name }}</td>
                            <td class="text-end">
                                <!-- Tombol Edit -->
                                <button class="btn btn-warning btn-sm edit-criteria" data-id="{{ $criteria->id }}"
                                    data-name="{{ $criteria->name }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <!-- Form Hapus -->
                                <form action="{{ route('criteria.destroy', [$category->id, $criteria->id]) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus Penilaian ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada Penilaian</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Penilaian -->
    <div class="modal fade" id="editCriteriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editCriteriaForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Penilaian</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editCriteriaId" name="id">
                        <div class="form-group">
                            <label>Nama Penilaian</label>
                            <input type="text" name="name" id="editCriteriaName" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script -->
    <script>
        $(document).ready(function() {
            // Buka modal edit
            $('.edit-criteria').click(function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const categoryId = {{ $category->id }};

                $('#editCriteriaId').val(id);
                $('#editCriteriaName').val(name);
                $('#editCriteriaForm').attr('action', `/polling-category/${categoryId}/criteria/${id}`);

                $('#editCriteriaModal').modal('show');
            });
        });
    </script>
</x-layout>
