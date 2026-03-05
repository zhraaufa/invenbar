<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('barang')->latest()->get();
        return view('peminjaman.index', [
            'peminjaman' => $peminjaman,
            'titlePage' => 'Data Peminjaman'
        ]);
    }

    public function create()
    {
        $barangs = Barang::where('status_pinjam', 'bisa')->get();
        return view('peminjaman.create', [
            'barangs' => $barangs,
            'titlePage' => 'Tambah Peminjaman'
        ]);
    }

    public function store(Request $request)
{
    $request->validate([
        'barang_id'   => 'required|exists:barangs,id',
        'peminjam'    => 'required|string|max:255',
        'nomor_tlp'   => 'required|string|max:20',
        'jumlah'      => 'required|integer|min:1',
        'status'      => 'required|string',
        'tgl_pinjam'  => 'required|date_format:Y-m-d\TH:i',
        'tgl_kembali' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:tgl_pinjam',
    ]);

    // Ambil barang (HANYA SATU KALI)
    $barang = Barang::findOrFail($request->barang_id);

    // Cek stok cukup
    if ($barang->jumlah < $request->jumlah) {
        return back()
            ->withInput()
            ->with('error', 'Stok barang tidak mencukupi! Stok tersedia: ' . $barang->jumlah);
    }

    // Buat peminjaman
    Peminjaman::create([
        'barang_id'   => $request->barang_id,
        'peminjam'    => $request->peminjam,
        'nomor_tlp'   => $request->nomor_tlp,
        'jumlah'      => $request->jumlah,
        'status'      => $request->status,
        'tgl_pinjam'  => $request->tgl_pinjam,
        'tgl_kembali' => $request->tgl_kembali,
    ]);

    // Kurangi stok barang
    $barang->jumlah -= $request->jumlah;
    $barang->save();

    return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan!');
}

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barangs = Barang::all();

        return view('peminjaman.edit', [
            'peminjaman' => $peminjaman,
            'barangs' => $barangs,
            'titlePage' => 'Edit Peminjaman'
        ]);
    }

    public function update(Request $request, $id)
    {
       $request->validate([
    'barang_id'   => 'required|exists:barangs,id',
    'peminjam'    => 'required|string|max:255',
    'nomor_tlp'   => 'required|string|max:20',
    'jumlah'      => 'required|integer|min:1',
    'status'      => 'required|string',
    'tgl_pinjam'  => 'required|date_format:Y-m-d\TH:i',
    'tgl_kembali' => 'nullable|date_format:Y-m-d\TH:i|after_or_equal:tgl_pinjam',

]);

        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update($request->only([
    'barang_id', 'peminjam', 'nomor_tlp', 'email', 'tgl_pinjam', 'tgl_kembali', 'jumlah', 'status'
]));

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    public function show($id)
{
    $titlePage = 'Detail Peminjaman';
    $peminjaman = Peminjaman::with('barang')->findOrFail($id);
    return view('peminjaman.show', compact('peminjaman', 'titlePage'));
}


    public function cetak()
    {
        $peminjaman = Peminjaman::with('barang')->get();
        return view('peminjaman.laporan', [
            'peminjaman' => $peminjaman,
            'titlePage' => 'Laporan Peminjaman'
        ]);
    }

    // Fungsi export ke PDF
    public function cetakLaporan(Request $request)
    {
        $status = $request->status;
        $dari_tanggal = $request->dari_tanggal;
        $sampai_tanggal = $request->sampai_tanggal;

        $peminjamen = Peminjaman::with(['barang.kategori', 'petugas'])
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($dari_tanggal && $sampai_tanggal, function ($query) use ($dari_tanggal, $sampai_tanggal) {
                $query->whereBetween('tgl_pinjam', [$dari_tanggal, $sampai_tanggal]);
            })
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $data = [
            'title' => 'Laporan Data Peminjaman Barang',
            'date' => date('d F Y'),
            'peminjamen' => $peminjamen,
            'status' => $status,
            'dari_tanggal' => $dari_tanggal,
            'sampai_tanggal' => $sampai_tanggal,
        ];  

        $pdf = Pdf::loadView('peminjaman.laporan', $data);

        return $pdf->stream('laporan-peminjaman-barang.pdf');
    }

    public function kembali($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // Update status dan tanggal kembali
    $peminjaman->update([
        'status' => 'Dikembalikan',
        'tgl_kembali' => now(), // otomatis isi dengan tanggal hari ini
    ]);

    // Tambahkan kembali stok barang
    $barang = Barang::findOrFail($peminjaman->barang_id);
    $barang->jumlah += $peminjaman->jumlah;
    $barang->save();


    return redirect()->route('peminjaman.index')
                     ->with('success', 'Barang berhasil dikembalikan.');
}

}