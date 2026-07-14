<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-primary">Daftar Kandidat</h4>
        <div class="d-flex">
            <button class="btn btn-sm btn-success shadow-sm" data-toggle="modal" data-target="#addCandidateModal">
                <i class="fas fa-plus fa-sm mr-1"></i> Tambah Kandidat
            </button>
        </div>
    </div>

    @include('components.alerts')

    @include('candidate.components.table')

</x-layout>
