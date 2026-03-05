<x-table-list>
    <x-slot name="header">
        <tr class="text-center align-middle">
            <th style="width: 50px;">No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Status Pinjam</th>
            <th>Sumber Barang</th>
            <th style="width: 130px;">Aksi</th>
        </tr>
    </x-slot>

    @forelse ($barangs as $index => $barang)
        <tr class="align-middle">
            <td class="text-center fw-semibold">{{ $barangs->firstItem() + $index }}</td>
            <td class="text-center">{{ $barang->kode_barang }}</td>
            <td>{{ $barang->nama_barang }}</td>
            <td>{{ $barang->kategori->nama_kategori }}</td>
            <td>{{ $barang->lokasi->nama_lokasi }}</td>
            <td class="text-center">
                <span class="fw-semibold">{{ $barang->jumlah }}</span>
                <small class="text-muted">{{ $barang->satuan }}</small>
            </td>

            {{-- Kondisi barang --}}
            <td class="text-center">
                @if ($barang->kondisi === 'Baik')
                    <span class="badge bg-success px-3 py-2">Baik</span>
                @elseif ($barang->kondisi === 'Rusak Ringan')
                    <span class="badge bg-warning text-dark px-3 py-2">Rusak Ringan</span>
                @else
                    <span class="badge bg-danger px-3 py-2">Rusak Berat</span>
                @endif
            </td>

            {{-- Status Pinjam --}}
            <td class="text-center">
                @if ($barang->status_pinjam === 'bisa')
                    <span class="badge bg-primary px-3 py-2">Bisa Dipinjam</span>
                @else 
                    <span class="badge bg-secondary px-3 py-2">Tidak Bisa</span>
                @endif
            </td>


            {{-- Sumber Barang --}}
            <td>{{ $barang->sumber_barang }}</td>

            {{-- Tombol Aksi --}}
            <td class="text-center">
                @can('manage barang')
                    <x-tombol-aksi href="{{ route('barang.show', $barang->id) }}" type="show" />
                    <x-tombol-aksi href="{{ route('barang.edit', $barang->id) }}" type="edit" />
                @endcan

                @can('delete barang')
                    <x-tombol-aksi href="{{ route('barang.destroy', $barang->id) }}" type="delete" />
                @endcan
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center py-4">
                <div class="alert alert-danger mb-0">
                    <i class="fas fa-info-circle me-1"></i> Data barang belum tersedia.
                </div>
            </td>
        </tr>
    @endforelse
</x-table-list>