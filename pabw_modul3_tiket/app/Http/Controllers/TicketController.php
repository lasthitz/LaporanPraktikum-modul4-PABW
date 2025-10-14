<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Form pemesanan
    public function form()
    {
        $tujuan = [
            'Tanjung Lesung',
            'Pantai Carita',
            'Ujung Kulon National Park',
            'Curug Putri',
            'Gunung Pulosari'
        ];
        $kelas  = ['Economy', 'Business', 'VIP'];

        return view('tiket.tiket_form', compact('tujuan', 'kelas'));
    }

    // Proses submit
    public function proses(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email',
            'tujuan'  => 'required|string',
            'tanggal' => 'required|date',
            'jumlah'  => 'required|integer|min:1',
            'kelas'   => 'required|string',
        ]);

        $hargaKelas = [
            'Economy'  => 100000,
            'Business' => 180000,
            'VIP'      => 250000,
        ];
        $biayaTujuan = [
            'Tanjung Lesung'            => 0,
            'Pantai Carita'             => 15000,
            'Ujung Kulon National Park' => 25000,
            'Curug Putri'               => 10000,
            'Gunung Pulosari'           => 20000,
        ];

        $hargaDasar = $hargaKelas[$validated['kelas']] ?? 0;
        $biaya      = $biayaTujuan[$validated['tujuan']] ?? 0;
        $subtotal   = ($hargaDasar + $biaya) * (int) $validated['jumlah'];
        $diskon     = (int)$validated['jumlah'] >= 5 ? 0.1 * $subtotal : 0;
        $total      = $subtotal - $diskon;

        // PILIH SALAH SATU:
        // A) Tampilkan halaman hasil:
        // return view('tiket.tiket_hasil', compact('validated','hargaDasar','biaya','subtotal','diskon','total'))
        //       ->with('data', $validated);

        // B) Redirect balik ke form + alert sukses (ini yang kamu mau):
        return redirect()->route('tiket.form')
            ->with('success', 'Pemesanan tiket berhasil!');
    }
}
