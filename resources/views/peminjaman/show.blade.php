<x-main-layout titlePage="Detail Peminjaman">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Peminjaman</h5>
        </div>

        <div class="card-body">
            <div class="row align-items-center">
                <!-- Kolom kiri: Detail informasi -->
                <div class="col-md-7">
                    <p><strong>Nama Barang:</strong> {{ $peminjaman->barang->nama_barang }}</p>
                    <p><strong>Nama Peminjam:</strong> {{ $peminjaman->peminjam }}</p>
                    <p><strong>Nomor Telepon:</strong> {{ $peminjaman->nomor_tlp ?? '-' }}</p>
                    <p><strong>Jumlah:</strong> {{ $peminjaman->jumlah }}</p>
                    <p><strong>Status:</strong> {{ $peminjaman->status }}</p>
                    <p><strong>Tanggal Pinjam:</strong> 
                        {{ $peminjaman->tgl_pinjam ? $peminjaman->tgl_pinjam->format('d-m-Y H:i') : '-' }}
                    </p>
                    <p><strong>Tanggal Kembali:</strong> 
                        {{ $peminjaman->tgl_kembali ? $peminjaman->tgl_kembali->format('d-m-Y H:i') : '-' }}
                    </p>
                </div>

                <!-- Kolom kanan: Gambar barang -->
                <div class="col-md-5 text-center">
                    @if($peminjaman->barang && $peminjaman->barang->gambar)
                        <img src="{{ asset('gambar-barang/' . $peminjaman->barang->gambar) }}" 
                             alt="Gambar Barang" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 300px; object-fit: contain;">
                    @else
                        <p><em>Tidak ada gambar barang.</em></p>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
``