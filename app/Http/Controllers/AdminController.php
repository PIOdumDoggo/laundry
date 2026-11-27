<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        $transactions = Transaction::with(['user', 'service'])
            ->latest()
            ->get();

        $totalPendapatan = Transaction::sum('total_harga');

        $totalTransaksi = Transaction::count();

        return view('admin.dashboard', compact(
            'services',
            'transactions',
            'totalPendapatan',
            'totalTransaksi'
        ));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'satuan' => 'required|in:kg,pcs',
            'harga_dasar' => 'required|integer|min:1000',
            'deskripsi' => 'nullable|string',
        ]);

        Service::create([
            'nama_layanan' => $request->nama_layanan,
            'satuan' => $request->satuan,
            'harga_dasar' => $request->harga_dasar,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with(
            'success',
            'Layanan laundry berhasil ditambahkan!'
        );
    }

    public function updateService(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'satuan' => 'required|in:kg,pcs',
            'harga_dasar' => 'required|integer|min:1000',
            'deskripsi' => 'nullable|string',
        ]);

        $service = Service::findOrFail($id);

        $service->update([
            'nama_layanan' => $request->nama_layanan,
            'satuan' => $request->satuan,
            'harga_dasar' => $request->harga_dasar,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with(
            'success',
            'Data layanan berhasil diperbarui!'
        );
    }

    public function destroyService($id)
    {
        $service = Service::findOrFail($id);

        $service->delete();

        return redirect()->back()->with(
            'success',
            'Layanan laundry berhasil dihapus!'
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $transaction = Transaction::findOrFail($id);

        $transaction->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with(
            'success',
            'Status pesanan berhasil diperbarui!'
        );
    }
}
