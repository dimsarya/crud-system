<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Daftar Produk</h1>

    {{-- Tampilkan Pesan SUCCESS/ERROR --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    {{-- Tampilkan Error Validasi dari Request Terbaru --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Gagal menyimpan data!</strong> Harap periksa input Anda.
            {{-- Loop untuk menampilkan semua error --}}
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tombol Tambah Produk (Membuka Modal Tambah) --}}
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
            <i class="bi bi-plus-circle"></i> Tambah Produk Baru
        </button>
    </div>

    {{-- Tabel Daftar Produk --}}
    @if ($products->isEmpty())
        <div class="alert alert-info">Belum ada produk yang tersedia.</div>
    @else
        <form action="{{ route('products.bulk-delete') }}" method="POST">
    @csrf

            
            <div class="d-flex justify-content-start mb-3">
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin menghapus produk yang dipilih?')">
                    Hapus yang Dipilih
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col"><input type="checkbox" id="selectAll"></th>
                            <th scope="col">Nama Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="text-end">Jumlah</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <th scope="row"><input type="checkbox" name="check[]" value="{{ $product->id }}" class="productCheckbox"></th>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category }}</td>
                                <td class="text-end">{{ number_format($product->amount, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    {{-- Tombol Edit (Membuka Modal Edit untuk produk ini) --}}
                                    <button type="button" class="btn btn-sm btn-warning me-2" 
                                            data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                                        Edit
                                    </button>
                                    
                                    {{-- Form Delete --}}
                                    <form action="/products/{{ $product->id }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    @endif
</div>

{{-- ================================================================= --}}
{{-- 2. MODAL TAMBAH PRODUK (CREATE/STORE) --}}
{{-- ================================================================= --}}
<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createProductModalLabel">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Form akan POST ke /products untuk method store() --}}
            <form action="/products" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="category" name="category" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah (Amount)</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================================================================= --}}
{{-- 3. MODAL UPDATE PRODUK (EDIT/UPDATE) --}}
{{--    Modal ini di-loop untuk setiap produk agar datanya selalu benar --}}
{{-- ================================================================= --}}
@foreach ($products as $product)
<div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="editProductModalLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel{{ $product->id }}">Edit Produk: {{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Form akan POST (Method Spoofing PATCH) ke /products/{id} untuk method update() --}}
            <form action="/products/{{ $product->id }}" method="POST">
                @csrf
                @method('PATCH') {{-- Menggunakan PATCH untuk operasi update --}}
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name{{ $product->id }}" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name{{ $product->id }}" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="category{{ $product->id }}" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="category{{ $product->id }}" name="category" value="{{ old('category', $product->category) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount{{ $product->id }}" class="form-label">Jumlah (Amount)</label>
                        <input type="number" class="form-control" id="amount{{ $product->id }}" name="amount" value="{{ old('amount', $product->amount) }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-warning">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('selectAll').onclick = function(){
        var checkboxes = document.querySelectorAll('.productCheckbox');
        for (var checkbox of checkboxes){
            checkbox.checked = this.checked;
        }
    }
</script>
</body>
</html>