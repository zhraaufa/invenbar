{{-- resources/views/peminjaman/laporan.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th {
            background-color: #f0f0f0;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 6px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-dipinjam {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-dikembalikan {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-terlambat {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Dicetak pada: {{ $date }}</p>
        @if($status)
            <p>Filter Status: <strong>{{ $status }}</strong></p>
        @endif
        @if($dari_tanggal && $sampai_tanggal)
            <p>Periode: {{ \Carbon\Carbon::parse($dari_tanggal)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai_tanggal)->format('d/m/Y') }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Peminjam</th>
                <th width="18%">Barang</th>
                <th width="8%">Jumlah</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Tgl Kembali</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamen as $item)
                <tr>
                    <td style="text-align: center">{{ $loop->iteration }}</td>
                    <td>{{ $item->peminjam }}</td>
                    <td>{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->jumlah_pinjam }} {{ $item->barang->satuan }}</td>
                    <td>{{ $item->tgl_pinjam ? $item->tgl_pinjam->format('d/m/Y') : '-' }}</td>
                    <td>{{ $item->tgl_kembali ? $item->tgl_kembali->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($item->status == 'Dipinjam')
                            @if($item->isLate())
                                <span class="status-badge status-terlambat">Terlambat</span>
                            @else
                                <span class="status-badge status-dipinjam">{{ $item->status }}</span>
                            @endif
                        @else
                            <span class="status-badge status-dikembalikan">{{ $item->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <strong>Ringkasan:</strong>
        <ul>
            <li>Total Peminjaman: {{ $peminjamen->count() }}</li>
            <li>Sedang Dipinjam: {{ $peminjamen->where('status', 'Dipinjam')->count() }}</li>
            <li>Sudah Dikembalikan: {{ $peminjamen->where('status', 'Dikembalikan')->count() }}</li>
            <li>Terlambat: {{ $peminjamen->filter(function($item) { return $item->isLate(); })->count() }}</li>
        </ul>
    </div>

    <div class="footer">
        <p>
            Petugas,<br><br><br><br>
            _____________________
        </p>
    </div>
</body>
</html>