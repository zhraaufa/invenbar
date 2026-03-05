<div class="container py-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

        {{-- Header --}}
        <div class="p-4 text-white" style="background: linear-gradient(135deg, #0061ff, #60efff);">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-box-seam me-2"></i>
                {{ isset($barang->id) ? 'Edit Data Barang' : 'Tambah Barang Baru' }}
            </h4>
            <p class="mb-0 text-light small">Lengkapi informasi barang dengan benar dan lengkap.</p>
        </div>

        {{-- Body --}}
        <div class="card-body bg-light p-5">
            <form 
                action="{{ isset($barang->id) ? route('barang.update', $barang->id) : route('barang.store') }}" 
                method="POST" 
                enctype="multipart/form-data">

                @csrf
                @if (isset($barang->id))
                    @method('PUT')
                @endif

                {{-- Kode & Nama Barang --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <x-form-input 
                            label="Kode Barang" 
                            name="kode_barang" 
                            :value="$barang->kode_barang ?? ''" />
                    </div>
                    <div class="col-md-6">
                        <x-form-input 
                            label="Nama Barang" 
                            name="nama_barang" 
                            :value="$barang->nama_barang ?? ''" />
                    </div>
                </div>

                {{-- Kategori & Lokasi --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <x-form-select
                            label="Kategori"
                            name="kategori_id"
                            :value="$barang->kategori_id ?? ''"
                            :option-data="$kategori"
                            option-label="nama_kategori"
                            option-value="id" />
                    </div>
                    <div class="col-md-6">
                        <x-form-select
                            label="Lokasi"
                            name="lokasi_id"
                            :value="$barang->lokasi_id ?? ''"
                            :option-data="$lokasi"
                            option-label="nama_lokasi"
                            option-value="id" />
                    </div>
                </div>

                {{-- Jumlah & Satuan --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <x-form-input 
                            label="Jumlah Barang" 
                            name="jumlah" 
                            type="number" 
                            :value="$barang->jumlah ?? ''" />
                    </div>
                    <div class="col-md-6">
                        <x-form-input 
                            label="Satuan" 
                            name="satuan" 
                            :value="$barang->satuan ?? ''" />
                    </div>
                </div>

                {{-- Sumber Barang --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="sumber_dana" class="form-label fw-semibold">
                            <i class="bi bi-wallet2 me-1"></i> Sumber Barang
                        </label>
                        <select name="sumber_barang" id="sumber_barang" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Sumber Barang --</option>
                            <option value="Dana Pemerintah" {{ ($barang->sumber_barang ?? '') == 'Dana Pemerintah' ? 'selected' : '' }}>
                                Dana Pemerintah
                            </option>
                            <option value="Swadaya" {{ ($barang->sumber_barang ?? '') == 'Swadaya' ? 'selected' : '' }}>
                                Swadaya
                            </option>
                            <option value="Donatur" {{ ($barang->sumber_barang ?? '') == 'Donatur' ? 'selected' : '' }}>
                                Donatur
                            </option>
                            <option value="CSR" {{ ($barang->sumber_barang ?? '') == 'CSR' ? 'selected' : '' }}>
                                CSR
                            </option>
                        </select>

                    </div>

                    {{-- Kondisi, Status Pinjam, Tanggal Pengadaan --}}
                    {{-- Kondisi --}}
                    <div class="col-md-6">
                        @php
                            $kondisi = [
                                ['kondisi' => 'Baik'],
                                ['kondisi' => 'Rusak Ringan'],
                                ['kondisi' => 'Rusak Berat'],
                            ];
                        @endphp
                        <x-form-select
                            label="Kondisi Barang"
                            name="kondisi"
                            :value="$barang->kondisi ?? ''"
                            :option-data="$kondisi"
                            option-label="kondisi"
                            option-value="kondisi" />
                    </div>

                    {{-- Status Pinjam --}}
                    <div class="col-md-6">
                        <label for="status_pinjam" class="form-label fw-semibold">
                            <i class="bi bi-hand-index-thumb me-1"></i> Status Pinjam
                        </label>
                        <select name="status_pinjam" id="status_pinjam" class="form-select shadow-sm" required>
                            <option value="bisa" {{ ($barang->status_pinjam ?? '') == 'bisa' ? 'selected' : '' }}>Bisa Dipinjam</option>
                            <option value="tidak" {{ ($barang->status_pinjam ?? '') == 'tidak' ? 'selected' : '' }}>Tidak Bisa Dipinjam</option>
                        </select>
                    </div>

                    {{-- Tanggal Pengadaan --}}
                    <div class="col-md-6">
                        @php
                            $tanggal = isset($barang->tanggal_pengadaan)
                                ? date('Y-m-d', strtotime($barang->tanggal_pengadaan))
                                : null;
                        @endphp
                        <x-form-input 
                            label="Tanggal Pengadaan" 
                            name="tanggal_pengadaan" 
                            type="date" 
                            :value="$tanggal" />
                    </div>
                </div>

                {{-- Gambar Barang --}}
                <div class="mb-5">
                    <label for="gambar" class="form-label fw-semibold">
                        <i class="bi bi-image me-1"></i> Gambar Barang
                    </label>
                    <x-form-input name="gambar" type="file" />
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm"
                        style="background: linear-gradient(135deg, #007bff, #00c6ff); border: none;">
                        <i class="bi bi-save me-2"></i>
                        {{ isset($barang->id) ? 'Update Data' : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>