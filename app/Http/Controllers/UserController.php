<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $services = Service::all();

        $myTransactions = Transaction::with('service')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.dashboard', compact(
            'services',
            'myTransactions'
        ));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'jenis_layanan' => 'required|in:reguler,express,superkilat',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($request->service_id);

        $biayaTambahan = 0;

        if ($request->jenis_layanan === 'express') {
            $biayaTambahan = 5000;
        } elseif ($request->jenis_layanan === 'superkilat') {
            $biayaTambahan = 10000;
        }

        $hargaPerSatuanFinal = $service->harga_dasar + $biayaTambahan;

        $totalHarga = $hargaPerSatuanFinal * $request->jumlah;

        Transaction::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'jenis_layanan' => $request->jenis_layanan,
            'jumlah' => $request->jumlah,
            'biaya_tambahan_per_satuan' => $biayaTambahan,
            'total_harga' => $totalHarga,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return redirect()->back()->with(
            'success',
            'Pesanan laundry berhasil dibuat! Total biaya: Rp ' .
            number_format($totalHarga, 0, ',', '.')
        );
    }
}
