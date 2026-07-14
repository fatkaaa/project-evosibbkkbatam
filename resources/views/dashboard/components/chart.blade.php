<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Top 3 Kandidat per Kategori</h6>
        <select id="categorySelect" class="form-control w-auto">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="card-body">
        <div id="tablePlaceholder" class="text-muted text-center py-5">
            <i class="fas fa-table fa-2x mb-2"></i>
            <p>Silakan pilih kategori untuk melihat hasil</p>
        </div>

        <div id="tableContainer" class="d-none" style="opacity: 0; transition: opacity 0.5s;">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Kandidat</th>
                            <th>Total Suara</th>
                            <th>Total Poin</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody"></tbody>
                </table>
            </div>
        </div>

        <div id="tableError" class="text-danger mt-2 d-none"></div>
    </div>
</div>

<style>
    .table thead th {
        background-color: #00B3A6 !important;
        color: #fff !important;
    }
    .table tbody tr:hover {
        background-color: #f8f9fc !important;
    }
</style>

<script>
    document.getElementById('categorySelect').addEventListener('change', function() {
        const categoryId = this.value;
        const placeholder = document.getElementById("tablePlaceholder");
        const tableContainer = document.getElementById("tableContainer");
        const tableBody = document.getElementById("tableBody");
        const tableError = document.getElementById("tableError");

        if (!categoryId) {
            // Kembali ke placeholder
            tableContainer.classList.add("d-none");
            placeholder.classList.remove("d-none");
            return;
        }

        fetch(`/dashboard/chart-data/${categoryId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log("Data kategori:", data);

                if (!data.labels || !data.votes || !data.scores) {
                    throw new Error("Data tabel tidak lengkap");
                }

                // Gabungkan data kandidat
                const combined = data.labels.map((name, i) => ({
                    name: name,
                    votes: data.votes[i],
                    points: data.scores[i]
                }));

                // Urutkan berdasarkan skor tertinggi (kemudian jumlah suara)
                const sorted = combined.sort((a, b) => b.points - a.points || b.votes - a.votes);

                // Ambil top 3

                // Isi tabel
                tableBody.innerHTML = sorted.map((c, i) => `
                    <tr>
                        <td><strong>#${i + 1}</strong></td>
                        <td>${c.name}</td>
                        <td>${c.votes}</td>
                        <td>${c.points}</td>
                    </tr>
                `).join('');

                // Tampilkan tabel
                placeholder.classList.add("d-none");
                tableContainer.classList.remove("d-none");
                tableContainer.style.opacity = 0;
                setTimeout(() => {
                    tableContainer.style.opacity = 1;
                }, 50);
                tableError.classList.add("d-none");
            })
            .catch(err => {
                console.error("Tabel error:", err);
                tableError.classList.remove("d-none");
                tableError.innerText = "Gagal memuat data: " + err.message;
            });
    });
</script>
