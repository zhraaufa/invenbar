<section id="fitur" class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Fitur Unggulan</h2>
        <div class="row g-4">
            @php
                $fiturs = [
                    [
                        'judul' => 'Manajemen Barang',
                        'deskripsi' => 'Tambah, edit, dan hapus barang dengan mudah sesuai kebutuhan instansi Anda.',
                    ],
                    [
                        'judul' => 'Laporan Cepat',
                        'deskripsi' => 'Dapatkan laporan stok barang secara real-time untuk pengambilan keputusan yang lebih baik.',
                    ],
                    [
                        'judul' => 'Akses Multi-User',
                        'deskripsi' => 'Bekerja sama dengan tim Anda, dengan kontrol hak akses yang terjaga.',
                    ],
                ];
            @endphp

            @foreach ($fiturs as $fitur)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">{{ $fitur['judul'] }}</h5>
                            <p class="card-text">{{ $fitur['deskripsi'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
