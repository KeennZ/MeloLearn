<h1>Halaman Certificate</h1>
<p>Selamat, Anda telah menyelesaikan kursus ini!</p>

<!-- Tampilkan gambar sertifikat -->
<img src="{{ asset('storage/certificates/sertifikat-niken.jpg') }}" alt="Sertifikat" style="max-width: 600px;">

<!-- Tombol Download -->
<a href="{{ asset('storage/certificates/sertifikat-niken.jpg') }}" download>
    <button>Download</button>
</a>

<!-- Tombol Share (contoh menggunakan share ke media sosial) -->
<a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(asset('storage/certificates/sertifikat-niken.jpg')) }}" target="_blank">
    <button>Share ke Facebook</button>
</a>