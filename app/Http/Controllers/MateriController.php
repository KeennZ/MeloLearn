<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class MateriController
{
    public function index()
    {
        return $this->allMaterials();
    }

    // LIST SEMUA MATERI
    public function allMaterials()
    {
        $materi = Material::with(['guru', 'category'])->get();
        $user = auth()->user();

        return view('user.materi.index', compact('materi', 'user'));
    }

    // MATERI PER KATEGORI
    public function showCategory($kategori)
    {
        $materi = Material::where('kategori', $kategori)->get();
        $user = auth()->user();

        return view('user.materi.index', compact('materi', 'kategori', 'user'));
    }

   public function show($id)
{
    $material = Material::with('guru')->findOrFail($id);
    $user = auth()->user();

    // --- Tambahkan notifikasi hanya jika materi punya guru ---
    if ($material->guru_id) {
        Notification::create([
            'guru_id' => $material->guru_id,
            'title'   => 'Siswa mulai materi',
            'message' => $user->name . ' mulai mempelajari materi: ' . $material->title,
        ]);
    }

    return view('user.materi.show', compact('material'));
}

    public function start($id)
{
    $material = Material::findOrFail($id);
    $user = auth()->user();

    // 1. Catat akses user
    DB::table('user_material_access')->insert([
        'user_id' => $user->id,
        'material_id' => $material->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // 2. Kirim notifikasi ke guru
    if ($material->guru_id) {
        Notification::create([
            'guru_id' => $material->guru_id,
            'title'   => 'Siswa mulai materi',
            'message' => $user->name . ' mulai mempelajari materi: ' . $material->title,
        ]);
    }

    return redirect()->route('materi.show', $material->id);
}

    // RESULT PAGE (HANYA PREVIEW)
    public function result($id)
    {
        $material = Material::findOrFail($id);
        $user = Auth::user();

        $certificatePath = public_path("asset/user/generated/certificate_{$user->id}_{$material->id}.jpg");

        // Jika file belum ada → generate dulu
        if (!file_exists($certificatePath)) {
            $this->generateCertificate($id);
        }

        $certificateUrl = asset("asset/user/generated/certificate_{$user->id}_{$material->id}.jpg");

        return view('user.materi.result', compact('material', 'user', 'certificateUrl'));
    }

    // ==========================
    // GENERATE SERTIFIKAT
    // ==========================
    public function generateCertificate($id)
    {
        $material = Material::findOrFail($id);
        $user = Auth::user();

        $templatePath = public_path('asset/user/sertifikat.jpg');

        if (!file_exists($templatePath)) {
            \Log::error("Template tidak ditemukan: " . $templatePath);
            return false;
        }

        $manager = new ImageManager(new Driver());
        $img = $manager->read($templatePath);

        $w = $img->width();   // 1600
        $h = $img->height();  // 1131

        // ==== NAMA USER ====
        $img->text($user->name, $w / 2, 560, function ($font) {
            $font->file(public_path('fonts/Poppins-Bold.ttf'));
            $font->size(90);
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        // ==== NAMA MATERI ====
$courseText = $material->title;

$img->text($courseText, ($w / 2) + 73, 680, function ($font) {
    $font->file(public_path('fonts/Poppins-Regular.ttf'));
    $font->size(38);
    $font->color('#000000');
    $font->align('center');
    $font->valign('middle');
});



        // Pastikan folder ada
        $saveDir = public_path('asset/user/generated');
        if (!file_exists($saveDir)) mkdir($saveDir, 0777, true);

        $filename = "certificate_{$user->id}_{$material->id}.jpg";
        $savePath = $saveDir . '/' . $filename;

        $img->save($savePath);

        return true; // ⬅ TIDAK DOWNLOAD, hanya generate file
    }

    

}
