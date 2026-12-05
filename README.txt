SIA ITI - Frontend PHP Demo

Folder mahasiswa dan dosen dipisahkan:
- index.php?page=mahasiswa : Jadwal Kuliah Mahasiswa (Pekan/Daftar)
- index.php?page=dosen : Jadwal Mengajar Dosen
- index.php?page=admin : Form Ubah Jadwal dan simulasi validasi benturan

Struktur:
- pages/mahasiswa/jadwal.php : halaman mahasiswa
- pages/mahasiswa/sesi_detail.php : detail sesi dan bahan pembelajaran mahasiswa
- pages/dosen/jadwal.php : daftar jadwal mengajar dosen
- pages/dashboard.php : dashboard dosen dengan jadwal hari ini
- includes/dosen_jadwal_data.php : sumber data jadwal mengajar dosen
- pages/dosen/materi.php : unggah dan daftar materi per mata kuliah
- pages/akademik_role.php : modul data master, kurikulum, kalender, KRS, presensi, dan nilai menurut role
- assets/app.js : interaksi dan penyimpanan prototipe lintas role
- pages/admin/ubah_jadwal.php : halaman demo admin ubah jadwal
- includes/ : header dan footer bersama
- assets/ : CSS dan JavaScript bersama
- storage/dosen_materi/ : penyimpanan file dan metadata materi dosen

Pada halaman Jadwal Mengajar, klik nama mata kuliah untuk membuka halaman
materinya. Dosen dapat memberi judul dan melampirkan PDF, dokumen Office,
atau gambar dengan ukuran maksimal 10 MB. Materi disimpan secara lokal;
folder penyimpanan dibatasi agar file tidak dapat diakses langsung.

Dashboard dosen menampilkan jadwal hari ini. Mode Online/Offline dan status
Mulai/Akhiri Sesi tersimpan pada browser untuk tanggal dan kelas tersebut.

Menu role akademik menyediakan:
- Admin: CRUD data pengguna/prodi/mata kuliah, prasyarat kurikulum, kalender, rekap presensi, dan monitoring nilai.
- Dosen: persetujuan KRS, pengisian presensi, input nilai per periode, dan melihat kalender.
- Mahasiswa: pengajuan KRS melalui halaman KRS, riwayat presensi, KHS per periode, transkrip keseluruhan, dan kalender.

Data lintas role untuk prototipe disimpan di localStorage browser yang sama,
bukan di MySQL. Akun mahasiswa demo untuk KRS/nilai adalah SAMSOEDIN.

Cara menjalankan:
1. Ekstrak folder sia_iti_php ke C:\xampp\htdocs\
2. Jalankan Apache melalui XAMPP.
3. Buka http://localhost/sia_iti_php/

URL halaman:
Mahasiswa: http://localhost/sia_iti_php/?page=mahasiswa
Dosen: http://localhost/sia_iti_php/?page=dosen
Admin/Ubah jadwal: http://localhost/sia_iti_php/?page=admin

Data masih dummy frontend dan belum tersambung database/backend Laravel.
