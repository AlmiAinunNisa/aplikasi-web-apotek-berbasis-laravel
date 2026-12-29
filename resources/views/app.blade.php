<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar sm:navbar-expand bg-1 fg-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">APOTEK</a>
            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>
            <dialog class="drawer drawer-end" id="navbarNavAltMarkup" aria-labelledby="navbarNavAltMarkupLabel">
                <div class="drawer-body">
                    <div class="nav nav-pills navbar-nav">
                        <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
                        <a class="nav-link" href="{{ route('obat.index') }}">Obat</a>
                    </div>
                </div>
            </dialog>
        </div>
    </nav>
    <div class="container">
        @if (session('success'))
            <div class="alert theme-success" role="alert">
                <div class="me-auto">
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error') || session('failed'))
            <div class="alert theme-danger" role="alert">
                <div class="me-auto">
                    <strong>Gagal!</strong> {{ session('error') ?? session('failed') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert theme-danger" role="alert">
                <strong>Gagal!</strong> Periksa kembali input berikut:
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @yield('content')
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
```[cite: 7, 8]

---

### Catatan konsep singkat
* **`@yield('content')`**: slot utama tempat konten halaman anak (`@section('content') ... @endsection`) akan disisipkan.
* **Flash message & validasi**: otomatis menampilkan notifikasi `success`, `error`/`failed`, serta daftar `$errors->all()` di atas halaman[cite: 8].
* **Perhatian soal CDN Bootstrap**: di slide tertulis `bootstrap@6.0.0-alpha.2`—kalau nanti di browser styling/alert-nya terlihat kurang rapi atau gagal dimuat, itu biasanya karena versi alfa di CDN, tapi untuk tahap awal ikuti dulu sesuai modul dosen[cite: 7, 8].

Silakan kirim slide berikutnya (biasanya view `kategori` dan `obat`) jika ingin dilanjutkan.