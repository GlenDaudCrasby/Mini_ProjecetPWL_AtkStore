<?php

namespace App\Http\Controllers;
use App\DaftarAtk;
use App\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function home()
    {
        return view('home',["key" => "home"]);
    }
    public function produk()
    {
        $produk = DaftarAtk::orderBy('id', 'desc')->get();
        return view('produk', ["key" => "produk", "produk" => $produk]);
    }
    public function produkaddform()
    {
        return view('produkaddform',["key" => "produk"]    );
    }

    public function adddataproduk(Request $request){
        if($request->hasFile('Gambar')){
            $file_name = time().'.'. $request->file('Gambar')->getClientOriginalExtension();
            $path = $request->file('Gambar')->storeAs('Gambar', $file_name,'public');
        }
        else{
            $file_name = null;
            $path = null;
        }

        DaftarAtk::create([
            'kode_barang' => $request->input('kode_barang'),
            'nama_barang' => $request->input('nama_barang'),
            'merek' => $request->input('merek'),
            'harga' => $request->input('harga'),
            'stok' => $request->input('stok'),
            'warna' => $request->input('warna'),
            'deskripsi' => $request->input('deskripsi'),
            'Gambar' => $file_name
        ]);

        return redirect('/produk')->with('alert', 'Data Berhasil Ditambahkan');
        
    }

    public function produkeditform($id)
    {
        $produk = DaftarAtk::find($id);
        return view('produkeditform',["key" => "produk", "produk" => $produk]);
    }

    public function updateproduk($id, Request $request){
        $produk = DaftarAtk::find($id);
        $produk->kode_barang = $request->kode_barang;
        $produk->nama_barang = $request->nama_barang;
        $produk->merek = $request->merek;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->warna = $request->warna;
        $produk->deskripsi = $request->deskripsi;
        
        if($request->Gambar){
            if($produk->Gambar){
                Storage::disk('public')->delete('Gambar/'.$produk->Gambar);
            }
            $file_name = time().'.'. $request->file('Gambar')->getClientOriginalExtension();
            $path = $request->file('Gambar')->storeAs('Gambar', $file_name,'public');
            $produk->Gambar = $file_name;
        }

        $produk->save();
        return redirect('/produk')->with('alert', 'Data Berhasil Diubah');
    }

    public function deleteproduk($id){
        $produk = DaftarAtk::find($id);

        if($produk->Gambar){
            Storage::disk('public')->delete('Gambar/'.$produk->Gambar);
        }
        $produk->delete();
        return redirect('/produk')->with('alert', 'Data Berhasil Dihapus');
    }

    public function kategori()
    {
        return view('kategori',["key" => "kategori"]    );
    }


    public function users()
    {
        $users = user::orderBy('id', 'desc')->get();
        return view('users',["key" => "users", "usr" =>$users]);
    }

    public function usersaddform()
    {
        return view('usersaddform',["key" => "users"]);
    }

    public function userssavedata(Request $request){
        if($request->hasFile('foto')){
            $file_name = time().'.'. $request->file('foto')->getClientOriginalExtension();
            $path = $request->file('foto')->storeAs('foto', $file_name,'public');
        }
        else{
            $file_name = null;
            $path = null;
        }

        User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => bcrypt($request->password),
            'foto' => $file_name
        ]);

        return redirect('/users')->with('alert', 'Data Berhasil Ditambahkan');
    }

    public function deleteuser($id){
        $user = User::find($id);

        if($user->foto){
            Storage::disk('public')->delete($user->foto);
        }
        $user->delete();
        return redirect('/users')->with('alert', 'Data Berhasil Dihapus');
    }

    public function changePass(){
        return view('changePass',["key" => "changePass"]);
    }

    public function updatePass(Request $request){
    // Validasi input
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required',
    ]);

    $user = Auth::user();

    // Cek apakah password lama cocok
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Password lama tidak sesuai');
    }

    // Update password ke database
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password berhasil diubah');
}

}
