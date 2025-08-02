<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request) {
    // $produks = Produk::all();
    $query = Produk::query();
        if($request->has("search") && $request->search){
            $query = $query->where("nama","like","%".$request->search."%")
                        ->orWhere('deskripsi','like',"%".$request->search."%");
        }
        $produks = $query->with('kategoris')->latest()->paginate(8);
        // dd($produks);
        return view("produk.produk-list",compact("produks"));
    }

    public function create(){
        $kategoris = Kategori::all();
        return view("produk.buat",compact("kategoris"));
    }

    public function store(Request $request){
        $validated = $request->validate([
            "nama"=> "required|string",
            "deskripsi"=> "nullable|string|max:5000",
            "harga"=> "required|numeric",
            "Jumlah"=> "required|numeric",
            "status"=> "required",
            "kategori_id"=> "required",
            "gambar"=> "nullable|image|mimes:jpg,png",

            ]);
            if ($request->hasFile("gambar")) {
                $validated["gambar"] = $request->file("gambar")->store("produks","public");
            }
            Produk::create($validated);

            return redirect()->route("produk.index")->with("sukses","produk berhasil ditambahkan");
        }

        public function show($id){
            $produks = Produk::with('kategori')->findOrFail($id);
            return view("produk.show",compact("produks"));
        }

        public function edit($id){
            $kategoris = Kategori::all();
            $produk = Produk::find($id);
            return view("produk.ubah",compact("produk","kategoris","id"));
        }

        public function update(Request $request, $id){
                $validated = $request->validate([
                    "nama"=> "required|string",
                    "deskripsi"=> "nullable|string",
                    "harga"=> "required|numeric",
                    "Jumlah"=> "required|numeric",
                    "status"=> "required",
                    "kategori_id"=> "required",
                    "gambar"=> "nullable|image|mimes:jpg,png",
                ]);

                $produk = Produk::findOrFail($id);
                if ($request->hasFile("gambar")) {
                    if($produk->gambar && Storage::disk("public")->exists($produk->gambar)){
                        Storage::disk("public")->delete($produk->gambar);
                    }
                    $validated["gambar"] = $request->file("gambar")->store("produks","public");
                }

                $produk->update($validated);

                return redirect()->route("produk.index")->with("sukses","produk berhasil diubah!");
}

    public function destroy($id){
        Produk::find($id)->delete();
        return redirect()->route("produk.index")->with("sukses","produk berhasil dihapus!");
    }

    public function trashedProducts(Request $request){
        $query = Produk::query()->onlyTrashed();
        if(request()->has("search") && $request->search){
            $query = $query->where("nama","like","%".$request->search."%")
                        ->orWhere('deskripsi','like',"%".$request->search."%");
        }
        $produks = $query->paginate(5);
        return view("produk.produk-terhapus",compact("produks"));
    }

    public function showTrashed($id){
        $produks = Produk::onlyTrashed()->findOrFail($id);
        return view("produk.show",compact("produks"));
    }

    public function restoreProduct($id){
        $produks = Produk::onlyTrashed()->findOrFail($id);
        $produks->restore();
        return redirect()->route("produk.index")->with("sukses","produk berhasil dikembalikan");
    }

    public function destroyProduct($id){
        $produks = Produk::onlyTrashed()->findOrFail($id);
        if ($produks->gambar && Storage::exists($produks->gambar)) {
            Storage::delete($produks->gambar);
        }
        $produks->forceDelete();

        return redirect()->route("produk.index")->with("sukses","produk berhasil dihapus paksa!");
    }

}
