<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Get all
    public function index()
    {
        return response()->json([
            'status' => 1,
            'data' => Barang::all()
        ]);
    }

    // Create
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|integer'
        ]);

        $barang = Barang::create($request->all());

        return response()->json([
            'status' => 1,
            'message' => 'Barang berhasil ditambahkan',
            'data' => $barang
        ]);
    }

    // Show 1 barang
    public function show($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 0,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'data' => $barang
        ]);
    }

    // Update
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 0,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $barang->update($request->all());

        return response()->json([
            'status' => 1,
            'message' => 'Barang berhasil diupdate',
            'data' => $barang
        ]);
    }

    // Delete
    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status' => 0,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Barang berhasil dihapus'
        ]);
    }
}
