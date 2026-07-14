<!-- Modal Tambah Kandidat -->
<div class="modal fade" id="addCandidateModal" tabindex="-1" aria-labelledby="addCandidateModalLabel" aria-hidden="true"
    data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="addCandidateModalLabel">Tambah Kandidat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('candidate.store') }}" method="post" id="addCandidateForm"
                enctype="multipart/form-data">
                <input type="hidden" name="polling_category_id" id="candidateCategoryId"
                    value="{{ $selectedCategory->id ?? '' }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="picture">Foto</label>
                        <input type="file" class="form-control" id="picture" name="picture" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="createBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kandidat -->
<div class="modal fade" id="editCandidateModal" tabindex="-1" aria-labelledby="editCandidateModalLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editCandidateModalLabel">Edit Kandidat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editCandidateForm" method="post" action="{{ route('candidate.update', ['candidate' => 0]) }}">
                @csrf
                @method('PUT')
                <input type="hidden" id="editId" name="id">
                <input type="hidden" id="editCategoryId" name="polling_category_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editName">Nama</label>
                        <input type="text" class="form-control" id="editName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="editPicture">Foto</label>
                        <input type="file" class="form-control" id="editPicture" name="picture" accept="image/*">
                        <img id="editPicturePreview" class="img-thumbnail mt-2" style="display:none; max-width:150px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // ================= Edit Kandidat =================
        $('#editCandidateModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var name = button.data('name');
            var electionNumber = button.data('election_number');
            var picture = button.data('picture');
            var categoryId = button.data('category_id');
            const baseStorageUrl = "{{ asset('storage/candidate-pictures/') }}/";
            const baseTemplateUrl = "{{ asset('template/img/') }}/";

            // Set form values
            $('#editName').val(name);
            $('#editElectionNumber').val(electionNumber);
            $('#editId').val(id);
            $('#editCategoryId').val(categoryId);

            // Foto preview (edit candidate)
            if (picture && picture.includes('template/img')) {
                // Jika path sudah menunjuk ke folder template
                $('#editPicturePreview')
                    .attr('src', '/' + picture) // langsung gunakan path-nya
                    .show();
            } else if (picture && picture !== 'User-Pict-Profil.svg.png') {
                // Jika gambar hasil upload di storage
                $('#editPicturePreview')
                    .attr('src', '/storage/candidate-pictures/' + picture)
                    .show();
            } else {
                // Jika tidak ada foto, tampilkan default
                $('#editPicturePreview')
                    .attr('src', '/template/img/User-Pict-Profil.svg.png')
                    .show();
            }


            // Set action & enctype
            $('#editCandidateForm')
                .attr('action', '/candidate/' + id)
                .attr('enctype', 'multipart/form-data');

            $('#editCategoryId').val(categoryId);
        });

        // ================= Hapus Kandidat =================
        $('.deleteCandidateBtn').click(function(e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin ingin menghapus kandidat ini?')) {
                $(this).closest('form').submit();
            }
        });
    });
</script>
