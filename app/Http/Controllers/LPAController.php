<?php

namespace App\Http\Controllers;

use App\Models\LPA;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;

class LPAController extends Controller
{
    protected $baseController;

    public function __construct(BaseController $baseController)
    {
        $this->baseController = $baseController;
    }

    /**
     * Menampilkan daftar Buku Tanah
     */
    public function list(Request $request) 
{
    // Ambil parameter pencarian dari query string
    $search = $request->get('search');

    // Jika ada pencarian, cari berdasarkan beberapa kolom
    if ($search) {
        $getRecord = LPA::join('wilayah', 'buku_tanahs.wilayah_id', '=', 'wilayah.id')
            ->join('hak', 'buku_tanahs.hak_id', '=', 'hak.id') // JOIN tabel Hak
            ->select(
                'buku_tanahs.*', 
                'wilayah.nama as wilayah_nama', 
                'hak.jenis_hak as hak_nama', // Tambahkan nama hak
                \DB::raw("CASE WHEN bagian = 1 THEN 'Kiri' WHEN bagian = 2 THEN 'Kanan' ELSE 'Tidak Diketahui' END as bagian_name"),
                \DB::raw("CASE WHEN rak = 1 THEN 'Atas' WHEN rak = 2 THEN 'Tengah' WHEN rak = 3 THEN 'Bawah' ELSE 'Tidak Diketahui' END as rak_name")
            )
            ->where(function($query) use ($search) {
                $query->where('buku_tanahs.nomor_tanah', 'like', "%$search%")
                      ->orWhere('hak.jenis_hak', 'like', "%$search%")
                      ->orWhere('buku_tanahs.tahun', 'like', "%$search%")
                      ->orWhere('buku_tanahs.ruang', 'like', "%$search%")
                      ->orWhere('buku_tanahs.lemari', 'like', "%$search%")
                      ->orWhere('wilayah.nama', 'like', "%$search%")
                      ->orWhere(\DB::raw("CASE WHEN bagian = 1 THEN 'Kiri' WHEN bagian = 2 THEN 'Kanan' ELSE 'Tidak Diketahui' END"), 'like', "%$search%")
                      ->orWhere(\DB::raw("CASE WHEN rak = 1 THEN 'Atas' WHEN rak = 2 THEN 'Tengah' WHEN rak = 3 THEN 'Bawah' ELSE 'Tidak Diketahui' END"), 'like', "%$search%");
            })
            ->paginate(5);
    } else {
        $getRecord = BukuTanah::with(['wilayah', 'hak'])->paginate(5); // Tambahkan eager loading untuk Hak
    }

    $data['getRecord'] = $getRecord;
    return view('panel.bukutanah.list', $data);
}



    /**
     * Menampilkan form tambah Buku Tanah
     */
    public function add() 
    {
        // Mengambil data wilayah
        $wilayah = $this->baseController->getWilayah();

        // Mengambil data hak
        $hak = $this->baseController->getHak();
        
        // Menampilkan form tambah Buku Tanah dengan data wilayah
        return view('panel.bukutanah.add', compact('wilayah', 'hak'));
    }

    /**
     * Menyimpan data Buku Tanah
     */
    public function insert(Request $request)
    {
        // Validasi data yang di-submit
        $request->validate([
            'nomor_tanah' => 'required|unique:buku_tanahs|numeric',
            'hak_id' => 'required',
            'wilayah_id' => 'required',
            'tahun' => 'required|numeric',
            'ruang' => 'required|regex:/^[a-zA-Z\s]+$/',
            'lemari' => 'required',
            'bagian' => 'required',
            'rak' => 'required',
        ],[
            'nomor_tanah.required' => "Nomor Urut harus diisi!",
            'nomor_tanah.unique' => 'Nomor Urut sudah terdaftar!',
            'nomor_tanah.numeric' => 'Inputan harus dalam bentuk angka!',
            'hak_id.required' => 'Jenis Hak harus dipilih!',
            'wilayah_id.required' => 'Wilayah harus dipilih!',
            'tahun.required' => 'Tahun harus diisi!',
            'tahun.numeric' => 'Inputan harus dalam bentuk angka!',
            'ruang.required' => 'Ruang harus diisi!',
            'ruang.regex' => 'Inputan harus dalam bentuk huruf!',
            'lemari.required' => 'Lemari harus diisi!',
            'bagian.required' => 'Bagian harus dipilih!',
            'rak.required' => 'Rak harus dipilih!',
        ]);

        // Membuat instansi BukuTanah baru dan menyimpan data
        $bukutanah = new BukuTanah;
        $bukutanah->nomor_tanah = $request->nomor_tanah;
        $bukutanah->hak_id = $request->hak_id;
        $bukutanah->wilayah_id = $request->wilayah_id;
        $bukutanah->tahun = $request->tahun;
        $bukutanah->ruang = $request->ruang;
        $bukutanah->lemari = $request->lemari;
        $bukutanah->bagian = $request->bagian;
        $bukutanah->rak = $request->rak;
        $bukutanah->save(); // Menyimpan data Buku Tanah ke database

        // Redirect ke halaman daftar Buku Tanah dengan pesan sukses
        return redirect('panel/bukutanah')->with('success', "Data Buku Tanah berhasil dibuat!");
    }

    /**
     * Menampilkan form untuk mengedit data Buku Tanah
     */
    public function edit($id)
    {
        // Mengambil data Buku Tanah berdasarkan ID
        $data['getRecord'] = BukuTanah::findOrFail($id);
        // Mengambil data wilayah untuk dropdown
        $data['wilayah'] = $this->baseController->getWilayah();
        // Mengambil data hak untuk dropdown
        $data['hak'] = $this->baseController->getHak();
        
        // Menampilkan form edit Buku Tanah dengan data yang sudah ada
        return view('panel.bukutanah.edit', $data);
    }

    /**
     * Mengupdate data Buku Tanah
     */
    public function update($id, Request $request)
    {
        $request->validate([
            'nomor_tanah' => 'required|numeric|unique:buku_tanahs,nomor_tanah,' . $id, // Tambahkan pengecualian untuk ID yang sedang diedit
            'hak_id' => 'required',
            'wilayah_id' => 'required',
            'tahun' => 'required|numeric',
            'ruang' => 'required|regex:/^[a-zA-Z\s]+$/',
            'lemari' => 'required',
            'bagian' => 'required',
            'rak' => 'required',
        ],[
            'nomor_tanah.required' => "Nomor Urut harus diisi!",
            'nomor_tanah.unique' => 'Nomor Urut sudah terdaftar!',
            'nomor_tanah.numeric' => 'Inputan harus dalam bentuk angka!',
            'hak_id.required' => 'Jenis Hak harus dipilih!',
            'wilayah_id.required' => 'Wilayah harus dipilih!',
            'tahun.required' => 'Tahun harus diisi!',
            'tahun.numeric' => 'Inputan harus dalam bentuk angka!',
            'ruang.required' => 'Ruang harus diisi!',
            'ruang.regex' => 'Inputan harus dalam bentuk huruf!',
            'lemari.required' => 'Lemari harus diisi!',
            'bagian.required' => 'Bagian harus dipilih!',
            'rak.required' => 'Rak harus dipilih!',
        ]);

        // Mengambil data Buku Tanah berdasarkan ID
        $bukutanah = BukuTanah::findOrFail($id);
        
        // Mengupdate data Buku Tanah dengan input dari form
        $bukutanah->nomor_tanah = $request->nomor_tanah;
        $bukutanah->hak_id = $request->hak_id;
        $bukutanah->wilayah_id = $request->wilayah_id;
        $bukutanah->tahun = $request->tahun;
        $bukutanah->ruang = $request->ruang;
        $bukutanah->lemari = $request->lemari;
        $bukutanah->bagian = $request->bagian;
        $bukutanah->rak = $request->rak;
        $bukutanah->save(); // Menyimpan perubahan ke database

        // Redirect ke halaman daftar Buku Tanah dengan pesan sukses
        return redirect('panel/bukutanah')->with('success', "Data Buku Tanah berhasil diupdate!");
    }


    /**
     * Menghapus data Buku Tanah
     */
    public function delete($id)
    {
        $bukutanah = BukuTanah::findOrFail($id); // Temukan Buku Tanah berdasarkan ID
        $bukutanah->delete(); // Hapus Buku Tanah
    }

}
