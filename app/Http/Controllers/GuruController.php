<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Notification;

class GuruController
{
    /**
     * Dashboard Guru (revisi dengan data asli)
     */
    public function index()
   
{
    $guruId = Auth::id();

    // Hitung jumlah materi milik guru ini
    $materiCount = Material::where('guru_id', $guruId)->count();

    // Contoh hitung siswa: semua user yang role = 'user' (sesuaikan jika ada tabel relasi khusus)
    $studentCount = \App\Models\User::where('role', 'user')->count();

    // Ambil 3 materi terbaru
    $recentMaterials = Material::where('guru_id', $guruId)
        ->orderBy('updated_at', 'desc')
        ->take(3)
        ->get();

    return view('guru.dashboard', compact('materiCount', 'studentCount', 'recentMaterials'));
}


    // ===================== method-method lainnya ====================

    public function profile()
    {
        return view('guru.profile', [
            'user' => Auth::user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function materials()
    {
        $materials = Material::with('category')
            ->where('guru_id', Auth::id())
            ->latest()
            ->get();

        return view('guru.materials.index', compact('materials'));
    }

    public function createMaterial()
    {
        $category = Category::pluck('name', 'id');
        return view('guru.upload', compact('category'));
    }

    public function storeMaterial(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'category_id'  => 'required|exists:category,id',
            'status'       => 'required|string',
            'file'         => 'nullable|mimes:pdf,docx,pptx|max:10240',
            'slides'                  => 'nullable|array',
            'slides.*.title'          => 'nullable|string|max:255',
            'slides.*.content'        => 'nullable|string',
            'questions'               => 'nullable|array',
            'questions.*.question'    => 'nullable|string',
            'questions.*.answer_a'    => 'nullable|string',
            'questions.*.answer_b'    => 'nullable|string',
            'questions.*.answer_c'    => 'nullable|string',
            'questions.*.answer_d'    => 'nullable|string',
            'questions.*.correct_answer' => 'nullable|string',
        ]);

        $material        = new Material();
        $material->title = $request->title;
        $material->slug  = Str::slug($request->title) . '-' . time();
        $material->category_id = $request->category_id;
        $material->status      = $request->status;
        $material->guru_id     = Auth::id();

        $content = json_decode($request->content, true);
        $material->slides    = $content['slides'] ?? [];
        $material->questions = $content['quiz']['questions'] ?? [];

        $material->save();

        if ($request->hasFile('file')) {
            $fileName = time() . '-' . $request->file->getClientOriginalName();
            $request->file->move(public_path('materi'), $fileName);
            $material->file_path = 'materi/' . $fileName;
            $material->save();
        }

        $judul = $request->input('title'); 
return redirect()->route('guru.materials')->with('success', 'Materi ' . $judul . ' berhasil diunggah.');
    }

    public function myCourses()
    {
        $courses = Auth::user()->materials;
        return view('guru.mycourses', compact('courses'));
    }

   public function starred()
{
    $starredMaterials = Material::where('guru_id', Auth::id())
        ->where('starred', true)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('guru.starred.index', compact('starredMaterials'));
}


public function toggleStar(Material $material)
{
    if ($material->guru_id !== Auth::id()) {
        abort(403); // biar aman
    }

    $material->starred = !$material->starred;
    $material->save();

    return back();
}


    public function trash()
{
    $guruId = Auth::id();
    $trashedMaterials = Material::onlyTrashed()
                          ->where('guru_id', $guruId)
                          ->latest()
                          ->get();
    return view('guru.trash.index', compact('trashedMaterials'));
}



public function restore($id)
{
    $material = Material::onlyTrashed()
        ->where('guru_id', Auth::id())
        ->findOrFail($id);

    $material->restore();

    return redirect()->route('guru.materials.trash')->with('success', 'Materi berhasil dipulihkan.');
}

public function forceDelete($id)
{
    $material = Material::onlyTrashed()
        ->where('guru_id', Auth::id())
        ->findOrFail($id);

    $material->forceDelete();

    return redirect()->route('guru.materials.trash')->with('success', 'Materi dihapus permanen.');
}

   public function destroy($id)
{
    $guruId = Auth::id();
    $material = Material::onlyTrashed()->where('guru_id', $guruId)->findOrFail($id);
    $material->forceDelete();

    // Hapus dd() supaya redirect berjalan
    return redirect()->route('guru.trash.index')->with('success', 'Materi berhasil dihapus permanen.');
}

public function showTrash($id)
{
    $guruId = Auth::id();
    $material = Material::onlyTrashed()->where('guru_id', $guruId)->findOrFail($id);
    return view('guru.trash.show', compact('material'));
}

public function softDelete($id)
{
    $material = Material::where('guru_id', Auth::id())->findOrFail($id);
    $material->delete(); // Soft delete
    return back()->with('success', 'Materi berhasil dipindahkan ke Trash.');
}




public function notifications()
{
    $guruId = auth()->id();
    $notif = Notification::where('guru_id', $guruId)
              ->orderBy('created_at', 'desc')
              ->get();

    return view('guru.notifications.index', compact('notif'));
}






    public function showMaterial($id)
    {
        $material = Material::with('guru')->findOrFail($id);

        $slides = $material->slides ?? [];

        $normalizedSlides = array_map(function($slide) {
            return [
                'title'   => $slide['title'] ?? '',
                'content' => $slide['body'] ?? '',
            ];
        }, $slides);

        $material->slides = $normalizedSlides;

        return view('guru.materials.show', compact('material'));
    }
}