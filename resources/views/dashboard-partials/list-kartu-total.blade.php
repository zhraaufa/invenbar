<!-- Gambar 1: Struktur data array -->
<div class="row">
    <?php
    $kartus = [
        [
            'text' => 'TOTAL BARANG',
            'total' => $jumlahBarang,
            'route' => 'barang.index',
            'icon' => 'bi-inboxes',
            'color' => 'primary',
        ],
        [
            'text' => 'TOTAL KATEGORI',
            'total' => $jumlahKategori,
            'route' => 'kategori.index',
            'icon' => 'bi-list',
            'color' => 'secondary',
        ],
        [
            'text' => 'TOTAL LOKASI',
            'total' => $jumlahLokasi,
            'route' => 'lokasi.index',
            'icon' => 'bi-geo-alt',
            'color' => 'success',
        ],
                [
            'text' => 'TOTAL PEMINJAMAN',
            'total' => $jumlahPeminjaman,
            'route' => 'peminjaman.index',
            'icon' => 'bi-book',
            'color' => 'warning',
        ],
        [
            'text' => 'TOTAL USER',
            'total' => $jumlahUser,
            'route' => 'user.index',
            'icon' => 'bi-people',
            'color' => 'danger',
            'role' => 'admin',
        ],
    ];
    ?>

    <!-- Gambar 2: Loop untuk menampilkan data -->
    @foreach ($kartus as $kartu)
        @php
            extract($kartu);
        @endphp
        
        @isset($role)
            @role($role)
                <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
            @endrole
        @else
            <x-kartu-total :text="$text" :route="$route" :total="$total" :icon="$icon" :color="$color" />
        @endif
    @endforeach
</div>