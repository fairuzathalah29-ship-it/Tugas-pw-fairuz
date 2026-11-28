PROYEK BUKU TAMU PHP
===================

Struktur:
- index.html              Form input buku tamu
- bukutamu.php            Memproses dan menyimpan data
- daftartamu.php          Membaca dan menampilkan daftar tamu
- style.css               Tampilan
- data/bukutamu.txt       Penyimpanan data (awalnya kosong)
- data/.htaccess          Melindungi folder data pada Apache

Cara menjalankan dengan XAMPP:
1. Ekstrak folder bukutamu_php.
2. Salin folder tersebut ke C:\xampp\htdocs\
3. Jalankan Apache dari XAMPP Control Panel.
4. Buka http://localhost/bukutamu_php/index.html
5. Isi form dan tekan Simpan.
6. Buka http://localhost/bukutamu_php/daftartamu.php

Catatan:
- Proyek memakai PHP dan Apache. Jangan membuka file PHP langsung dari file manager.
- Pastikan folder data dapat ditulisi oleh server.
- File data/bukutamu.txt sengaja dikosongkan sebagai awal penyimpanan.
