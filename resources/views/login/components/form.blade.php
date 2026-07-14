<h4 class="text-center mb-4">Masuk</h4>

<form method="POST" action="{{ route('authenticate') }}">
    @csrf
    <div class="mb-4">
        <label for="login" class="form-label">Alamat Email atau NIP</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-user text-secondary"></i>
            </span>
            <input type="text" name="login" class="form-control" id="login" placeholder="Masukkan Email atau NIP Anda"
                value="{{ old('login') }}" required>
        </div>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Kata Sandi</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-lock text-secondary"></i>
            </span>
            <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan kata sandi"
                required>
        </div>
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-sign-in-alt me-2"></i> Masuk
        </button>
    </div>

    <hr class="my-4">

    <div class="text-center">
        <p class="mb-2">Butuh akun untuk memilih? Hubungi administrator Anda.</p>
        <a href="{{ route('public-voter.enterName') }}" class="btn btn-primary btn-sm mt-2">
            <i class="fas fa-users me-1"></i> Pengguna Layanan
        </a>
    </div>
</form>
