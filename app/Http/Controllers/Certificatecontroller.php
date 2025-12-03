<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use App\Models\Material;

class CertificateController 
{
    public function generateCertificate($id)
{
    $user = Auth::user();
    $material = Material::findOrFail($id);
    $templatePath = public_path('asset/user/sertifikat.jpg');

    if (!file_exists($templatePath)) {
        abort(404, 'Template sertifikat tidak ditemukan.');
    }

    $img = Image::make($templatePath);
    $img->resize(1600, 1131);
    $img->text($user->name, 800, 520, function($font) {
        $font->size(80);
        $font->color('#000000');
        $font->align('center');
        $font->valign('middle');
    });
    $img->text($material->title, 800, 660, function($font) {
        $font->size(60);
        $font->color('#000000');
        $font->align('center');
        $font->valign('middle');
    });
    $dateNow = date('d F Y');
    $img->text($dateNow, 800, 760, function($font) {
        $font->size(40);
        $font->color('#000000');
        $font->align('center');
        $font->valign('middle');
    });

    $saveDir = public_path('asset/user/generated');
    if (!file_exists($saveDir)) {
        mkdir($saveDir, 0755, true);
    }
    $filename = "certificate_{$user->id}_{$material->id}.jpg";
    $savePath = $saveDir . '/' . $filename;
    $img->save($savePath);

    return response()->download($savePath);
}

}
