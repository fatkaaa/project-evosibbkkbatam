<!-- Tambah Pemilih Modal -->
<div class="modal fade" id="addVotersModal" tabindex="-1" aria-labelledby="addVotersModalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="addVotersModalLabel">Tambah Pemilih</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('voters.store') }}" method="post" id="addVotersForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <input type="text" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Ubah Pemilih Modal -->
<div class="modal fade" id="editVotersModal" tabindex="-1" aria-labelledby="editVotersModalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editVotersModalLabel">Ubah Pemilih</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editVotersForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" id="editname" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" id="editNip" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kata Sandi (opsional)</label>
                        <input type="text" name="password" id="editPassword" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Pemilih Modal -->
<div class="modal fade" id="importVotersModal" tabindex="-1" aria-labelledby="importVotersModalLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="importVotersModalLabel">Impor Data Pemilih</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('voters.import.excel') }}" method="post" id="importVotersForm"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="file">Mulai dari baris ke-2 kolom A (nama, NIP, kata sandi)</label>
                        <input type="file" class="form-control" id="file" name="file"
                            accept=".xls,.xlsx,.csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Impor</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS --}}
<script>
    $(document).ready(function() {
        // Modal Ubah
        $('#editVotersModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');

            $.ajax({
                url: '/voters/' + id + '/edit',
                type: 'GET',
                success: function(data) {
                    $('#editname').val(data.name);
                    $('#editNip').val(data.nip);
                    $('#editPassword').val('');
                    $('#editVotersForm').attr('action', '/voters/' + id);
                },
                error: function() {
                    alert('Terjadi kesalahan saat mengambil data.');
                }
            });
        });

        // Auto-refresh status
        function fetchData() {
            $.ajax({
                url: '{{ route('voters.index') }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    data.forEach(function(voter) {
                        var statusElement = $('#status-' + voter.id);
                        var statusHtml = voter.status === 'Voted' ?
                            '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Sudah Memilih</span>' :
                            '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Belum Memilih</span>';
                        statusElement.html(statusHtml);
                    });
                },
                error: function() {
                    console.log('Gagal mengambil status pemilih.');
                }
            });
        }

        setInterval(fetchData, 5000);
    });
</script>
