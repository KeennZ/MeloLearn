<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\IOFactory;
use App\Models\Category;
use App\Models\Material;

class UserController
{
    public function index()
    {
        // Ambil data pengguna yang sedang login
        $user = Auth::user();

        // Pass data ke view
        return view('user.dashboard', compact('user'));
    }

    public function materi()
    {
        $materi = Material::with('guru', 'category')->get();
        $user = Auth::user();
        return view('user.materi.index', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();  // Atau gunakan User::find($id) jika ingin mencari berdasarkan ID

        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'bio' => 'nullable|string',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        // Perbarui data pengguna
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->bio = $validated['bio'];
        
        if ($request->filled('password')) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();  // Simpan perubahan ke database

        return redirect()->route('user.profile');  // Ganti 'user.profile' dengan nama route profil Anda
    }

    public function kategori()
{
    $kategori = Category::all();
    return view('user.kategori.index', compact('kategori'));
}
 
    public function kategoriDetail($id)
{
    $user = Auth::user();
    $kategori = Category::findOrFail($id);

    $materi = Material::where('category_id', $id)->get();

    return view('user.kategori.detail', compact('kategori', 'materi', 'user'));
}


}
