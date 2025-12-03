<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Material;  // Impor model Material
use App\Models\Category;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;   //  UNTUK FIX ERROR
use App\Notifications\MaterialDeletedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class AdminController 
{
    


    public function dashboard()
{
    $materialCount = Material::count();
    $teacherCount  = User::where('role', 'guru')->count();
    $userCount     = User::where('role', 'user')->count();

    $chartLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $chartData   = [1000,1500,2000,1200,1800,2200,2500,1900,2100,2400,2300,2500];

    return view('admin.dashboard', compact(
        'userCount','teacherCount','materialCount','chartLabels','chartData'
    ));
}


    /* ================== MATERIALS ================== */
public function materials()
{
    // Ambil semua materi beserta guru dan kategori
    $materials = Material::with(['guru', 'category'])->latest()->get();

    return view('admin.materials.index', compact('materials'));
}




   public function materiShow($id)
{
    $materi = Material::with(['guru', 'category'])->findOrFail($id);

    // Slides
    if (is_string($materi->slides)) {
        $materi->slides = json_decode($materi->slides, true) ?: [];
    } elseif (is_array($materi->slides)) {
        // sudah array, biarkan saja
    } else {
        $materi->slides = [];
    }

    // Questions
    if (is_string($materi->questions)) {
        $materi->questions = json_decode($materi->questions, true) ?: [];
    } elseif (is_array($materi->questions)) {
        // sudah array, biarkan
    } else {
        $materi->questions = [];
    }

    return view('admin.materials.show', compact('materi'));
}



public function materiDestroy($id)
{
    $materi = Material::with('guru')->findOrFail($id);
    $guru = $materi->guru;

    // Hapus file slide
    if (!empty($materi->slides)) {
        foreach ($materi->slides as $slide) {
            // Jika slide adalah file path
            if (is_string($slide) && Storage::disk('public')->exists($slide)) {
                Storage::disk('public')->delete($slide);
            }
        }
    }

    // Hapus materi
    $materi->delete();

    // === BUAT NOTIFIKASI MENGGUNAKAN MODEL KAMU SENDIRI ===
    \App\Models\Notification::create([
        'type'        => 'material_deleted',
        'guru_id'     => $guru->id,
        'user_id'     => null, // admin
        'material_id' => $materi->id,
        'message'     => "Materi '{$materi->title}' telah dihapus oleh Admin.",
        'read_at'     => null,
    ]);

    return redirect()->back()->with('success', 'Materi berhasil dihapus!');
}



    /* ================== GURU ================== */
    public function teachers()
    {
        $teachers = User::where('role', 'guru')->latest()->paginate(10);
        return view('admin.dataguru.index', compact('teachers'));
    }

    public function createTeacher()
    {
        $categories = Category::all();
        return view('admin.dataguru.create', compact('categories'));
    }

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'username' => 'nullable|string|max:255|unique:users,username',
            'phone'    => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed',
            'categories'   => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:category,id'],
            'bio'          => ['nullable', 'string', 'max:2000'],
            'avatar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $teacher = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'username' => $validated['username'] ?? null,
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role'     => 'guru',
        ]);

        if ($request->has('categories')) {
            $teacher->categories()->sync($request->input('categories'));
        }

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $teacher->avatar = $avatarPath;
            $teacher->save();
        }

        return redirect()
            ->route('admin.dataguru.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function destroyTeacher($id)
    {
        $teacher = User::where('role', 'guru')->findOrFail($id);

        if ($teacher->courses()->exists()) {
            return back()->with('error', 'Guru ini masih memiliki materi. Hapus materi terlebih dahulu.');
        }

        $teacher->delete();
        return back()->with('success', 'Guru berhasil dihapus.');
    }

    public function editTeacher($id)
    {
        $teacher    = User::where('role', 'guru')->findOrFail($id);
        $categories = Category::orderBy('name')->pluck('name','id');

        return view('admin.dataguru.edit', compact('teacher','categories'));
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = User::where('role', 'guru')->findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $teacher->id,
            'username' => 'nullable|string|max:255|unique:users,username,' . $teacher->id,
            'phone'    => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6|confirmed',
            'avatar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $teacher->name     = $validated['name'];
        $teacher->email    = $validated['email'];
        $teacher->username = $validated['username'] ?? null;
        $teacher->phone    = $validated['phone'] ?? null;

        if (!empty($validated['password'])) {
            $teacher->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($teacher->avatar && Storage::disk('public')->exists($teacher->avatar)) {
                Storage::disk('public')->delete($teacher->avatar);
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $teacher->avatar = $avatarPath;
        }

        $teacher->save();

        return redirect()
            ->route('admin.dataguru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /* ================== USER ================== */
    public function students()
{
    $students = User::where('role', 'user')
        ->withCount([
            'accessedMaterials as accessed_courses_count' => function ($q) {
                $q->select(DB::raw("COUNT(*)"));
            }
        ])
        ->paginate(10);

    // Riwayat akses untuk tabel kedua
    $access = DB::table('user_material_access')
    ->join('users', 'users.id', '=', 'user_material_access.user_id')
    ->join('materials', 'materials.id', '=', 'user_material_access.material_id')
    ->select(
        'users.id as user_id', // ← TAMBAHAN WAJIB
        'users.name as user_name',
        'materials.title as material_title',
        'user_material_access.created_at'
    )
    ->orderBy('user_material_access.created_at', 'desc')
    ->get();


    return view('admin.datauser.index', compact('students', 'access'));
}


    public function destroyStudent($id)
    {
        $student = User::where('role', 'user')->findOrFail($id);
        $student->delete();
        return back()->with('success', 'Murid berhasil dihapus.');
    }

    /* ================== SUBSCRIBERS ================== */
    public function subscribers()
    {
        $subscribers = User::where('role', 'user')
            ->whereHas('subscriptions', function ($q) {
                $q->where('active', 1);
            })
            ->with(['subscriptions' => function ($q) {
                $q->where('active', 1);
            }])
            ->paginate(10);

        return view('admin.ekslusif.index', compact('subscribers'));
    }

    // Menampilkan halaman edit profil
    public function editProfile()
    {
        return view('admin.profile.edit'); // Pastikan view ini ada di resources/views/admin/profile/edit.blade.php
    }

    // Proses update profil admin
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $user = Auth::user(); // Mendapatkan data user yang sedang login
        $user->name = $request->name;

        if ($request->hasFile('profile_picture')) {
            // Jika ada file foto profil baru, simpan ke direktori
            $path = $request->file('profile_picture')->store('public/profile_pictures');
            $user->profile_picture = $path;
        }

        $user->save(); // Simpan perubahan ke database

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully!');
    }

    public function dataUser()
{
    $access = DB::table('user_material_access')
        ->join('users', 'users.id', '=', 'user_material_access.user_id')
        ->join('materials', 'materials.id', '=', 'user_material_access.material_id')
        ->select(
            'users.name as user_name',
            'materials.title as material_title',
            'user_material_access.created_at'
        )
        ->orderBy('user_material_access.created_at', 'desc')
        ->get();

    return view('admin.datauser.index', compact('access'));
}

}
