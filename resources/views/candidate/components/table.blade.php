<!-- Tabel Kandidat -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            {{ isset($selectedCategory) ? "Kandidat dalam {$selectedCategory->name}" : 'Semua Kandidat' }}
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="candidateTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        use Illuminate\Support\Str;
                    @endphp
                    @foreach ($candidates as $candidate)
                        <tr>
                            <td>{{ $candidate->name }}</td>
                            <td>
                                @php
                                    // Cek apakah path-nya berasal dari upload (storage) atau file default (template/img)
                                    $imagePath = Str::startsWith($candidate->picture, 'template/img/')
                                        ? asset($candidate->picture)
                                        : asset('storage/candidate-pictures/' . $candidate->picture);
                                @endphp

                                <img src="{{ $imagePath }}" width="100" alt="Candidate Picture">
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm editCandidateBtn" data-id="{{ $candidate->id }}"
                                    data-name="{{ $candidate->name }}"
                                    data-election_number="{{ $candidate->election_number }}"
                                    data-picture="{{ $candidate->picture }}" data-resume="{{ $candidate->resume }}"
                                    data-category_id="{{ $candidate->polling_category_id }}" data-toggle="modal"
                                    data-target="#editCandidateModal">
                                    Edit
                                </button>

                                <form action="{{ route('candidate.destroy', $candidate->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm deleteCandidateBtn">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('candidate.components.modal')
