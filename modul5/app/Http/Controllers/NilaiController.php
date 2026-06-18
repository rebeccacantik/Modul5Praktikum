<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Mahasiswa;

class NilaiController extends Controller
{
    public function index()
    {
        $dataNilai = Nilai::with(['mahasiswa', 'matakuliah'])->get();
        return view('datanilai', compact('dataNilai'));
    }

    public function showNilaiMahasiswa($mahasiswaId)
{
    $mahasiswa = Mahasiswa::find($mahasiswaId);

    if (!$mahasiswa) {
        return "Data mahasiswa tidak ditemukan";
    }

    return view('nilai_mahasiswa', compact('mahasiswa'));
}
}