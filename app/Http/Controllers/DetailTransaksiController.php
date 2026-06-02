<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\Layanan;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_transaksis = DetailTransaksi::with(['transaksi.pelanggan', 'layanan'])->get();
        return view('detail-transaksi.index', compact('detail_transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transaksis = Transaksi::with('pelanggan')->get();
        $layanans = Layanan::all();
        return view('detail-transaksi.create', compact('transaksis', 'layanans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required',
            'layanan_id'   => 'required',
            'qty'          => 'required|integer|min:1',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $subtotal = $layanan->harga_persatuan * $request->qty;

        $data = $request->all();
        $data['subtotal'] = $subtotal;

        DetailTransaksi::create($data);

        return redirect()->route('detail-transaksi.index')->with('success', 'Detail Transaksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DetailTransaksi $detailTransaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DetailTransaksi $detailTransaksi)
    {
        $transaksis = Transaksi::with('pelanggan')->get();
        $layanans = Layanan::all();
        return view('detail-transaksi.edit', compact('detailTransaksi', 'transaksis', 'layanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailTransaksi $detailTransaksi)
    {
        $request->validate([
            'transaksi_id' => 'required',
            'layanan_id'   => 'required',
            'qty'          => 'required|integer|min:1',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $subtotal = $layanan->harga_persatuan * $request->qty;

        $data = $request->all();
        $data['subtotal'] = $subtotal;

        $detailTransaksi->update($data);

        return redirect()->route('detail-transaksi.index')->with('success', 'Detail Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailTransaksi $detailTransaksi)
    {
        $detailTransaksi->delete();

        return redirect()->route('detail-transaksi.index')->with('success', 'Detail Transaksi berhasil dihapus.');
    }
}
