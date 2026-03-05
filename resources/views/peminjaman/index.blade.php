<x-main-layout titlePage="Peminjaman">
    <div class="container mt-4">

        {{-- Tombol Aksi --}}
        <div class="mb-3">
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                 <i class="bi bi-plus-square"></i> Tambah Peminjaman
            </a>
            <a href="{{ route('peminjaman.laporan') }}" target="_blank" class="btn btn-success">
                <i class="bi bi-printer me-1"></i>Cetak Laporan Peminjaman
             </a>
        </div>

        {{-- Tabel Peminjaman --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Barang</th>
                            <th>Peminjam</th>
                            <th>Nomor Tlp</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $item->peminjam }}</td>
                            <td>{{ $item->nomor_tlp }}</td>
                            <td>{{ $item->tgl_pinjam ? \Carbon\Carbon::parse($item->tgl_pinjam)->format('d-m-Y H:i') : '-' }}</td>
                            <td>{{ $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('d-m-Y H:i') : '-' }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>
                                @if ($item->status == 'Dipinjam')
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-center">
                                {{-- Tombol Info --}}
                                <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-info btn-sm mb-1">
                                    <i class="bi bi-card-text"></i>
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('peminjaman.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                {{-- Tombol Kembali (jika masih dipinjam) --}}
                                @if ($item->status == 'Dipinjam')
                                    <form action="{{ route('peminjaman.kembali', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm px-4 fw-bold mb-1">Kembali</button>
                                    </form>
                                @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-main-layout>