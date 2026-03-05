<x-main-layout titlePage="Tambah Peminjaman">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Peminjaman</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="barang_id" class="form-label">Barang</label>
                    <select name="barang_id" id="barang_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="peminjam" class="form-label">Nama Peminjam</label>
                    <input type="text" name="peminjam" id="peminjam"
                           class="form-control" value="{{ old('peminjam') }}" required>
                </div>

                <div class="mb-3">
                    <label for="nomor_tlp" class="form-label">Nomor Telepon</label>
                    <input type="text" name="nomor_tlp" id="nomor_tlp" class="form-control" value="{{ old('nomor_tlp') }}" required>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah"
                           class="form-control" value="{{ old('jumlah') }}" required>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="Dipinjam">Dipinjam</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tgl_pinjam" class="form-label">Tanggal Pinjam</label>
                    <input type="datetime-local" name="tgl_pinjam" id="tgl_pinjam"
                           class="form-control"
                           value="{{ old('tgl_pinjam') ? \Carbon\Carbon::parse(old('tgl_pinjam'))->format('Y-m-d\TH:i') : '' }}"
                           required>
                </div>
                
                <div class="mb-3">
                    <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                    <input type="datetime-local" name="tgl_kembali" id="tgl_kembali"
                           class="form-control"
                           value="{{ old('tgl_kembali') ? \Carbon\Carbon::parse(old('tgl_kembali'))->format('Y-m-d\TH:i') : '' }}">
                </div>
                


                <div class="d-flex justify-content-between">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
        @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    </div>
</x-main-layout>