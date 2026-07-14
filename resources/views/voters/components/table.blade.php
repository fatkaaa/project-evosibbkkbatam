<!-- Contoh DataTables -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Tabel Pemilih</h6>
        <button id="deleteSelectedBtn" class="btn btn-danger btn-sm" disabled>
            <i class="fas fa-trash"></i> Hapus Terpilih
        </button>
    </div>
    <div class="card-body">
        <!-- form mass delete HANYA untuk hapus -->
        <form id="massDeleteForm" action="{{ route('voters.massDelete') }}" method="post">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($voters as $voter)
                            <tr>
                                <td>
                                    <input type="checkbox" name="selected_ids[]" value="{{ $voter->id }}"
                                        class="voter-checkbox">
                                </td>
                                <td>{{ $voter->name }}</td>
                                <td>{{ $voter->nip }}</td>
                                <td>
                                    <!-- ini TIDAK lagi bagian dari form mass delete -->
                                    <button type="button" class="btn btn-warning btn-sm btn-block mb-2"
                                        data-toggle="modal" data-target="#editVotersModal"
                                        data-id="{{ $voter->id }}">
                                        <i class="fas fa-edit" style="font-size: 0.875rem;"></i>
                                        <span>Edit</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

@include('voters.components.modal')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const voterCheckboxes = document.querySelectorAll('.voter-checkbox');
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        const massDeleteForm = document.getElementById('massDeleteForm');

        // Toggle semua checkbox
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;

            voterCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });

            updateDeleteButtonState();
        });

        // Handler checkbox individu
        voterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateDeleteButtonState();

                // Update state "pilih semua"
                const allChecked = Array.from(voterCheckboxes).every(cb => cb.checked);
                const someChecked = Array.from(voterCheckboxes).some(cb => cb.checked);

                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            });
        });

        // Update tombol hapus berdasarkan pilihan
        function updateDeleteButtonState() {
            const hasSelection = Array.from(voterCheckboxes).some(cb => cb.checked);
            deleteSelectedBtn.disabled = !hasSelection;
        }

        // Handle klik tombol hapus terpilih
        deleteSelectedBtn.addEventListener('click', function(e) {
            e.preventDefault();

            const selectedCount = Array.from(voterCheckboxes).filter(cb => cb.checked).length;

            if (selectedCount > 0) {
                if (confirm(`Apakah Anda yakin ingin menghapus ${selectedCount} pemilih terpilih?`)) {
                    massDeleteForm.submit();
                }
            }
        });
    });
</script>
