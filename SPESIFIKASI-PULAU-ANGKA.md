# Pulau Angka: Spesifikasi Aplikasi Belajar Anak

Aplikasi web belajar interaktif untuk anak kelas 2 SD. Anak belajar lewat permainan dan latihan soal, orang tua membuat soal dan memantau hasilnya.

**Fokus versi 1:** Matematika, Sempoa, Bahasa Inggris.

## 1. Inti aplikasi

1. **Interaktif:** anak menyeret, menggeser, mengetuk, dan mendengar, bukan hanya memilih jawaban.
2. **Mobile responsive:** nyaman di HP, tablet, dan laptop.
3. **Ada penilaian:** nilai, bintang, dan laporan per topik.
4. **Soal dari tiga jalur:** dibuat manual, dibuat otomatis oleh aplikasi, atau diambil dari API gratis.

## 2. Pengguna

| Peran | Bisa apa |
|---|---|
| Anak | Belajar, latihan, main, melihat bintang dan lencana. Masuk dengan memilih avatar dan PIN 4 angka |
| Orang tua | Mengelola profil anak, membuat dan menyetujui soal, mengatur target, melihat laporan. Masuk dengan email dan kata sandi |

Satu akun orang tua bisa punya beberapa profil anak.

## 3. Materi dan bentuk interaksi

### 3.1 Matematika

| Topik | Batas kelas 2 | Interaksi |
|---|---|---|
| Penjumlahan dan pengurangan | Hasil 0 sampai 100 | Susun balok puluhan dan satuan |
| Perkalian | 1 sampai 5 kali 1 sampai 10 | Isi mangkuk dengan jumlah yang sama |
| Pembagian | Habis dibagi, pembagi 2 sampai 5 | Seret kue ke piring sampai rata |
| Pecahan | 1/2, 1/3, 1/4 | Potong dan warnai kue |
| Jam | Jam tepat dan setengah | Putar jarum jam |
| Uang | Rupiah pecahan sederhana | Bayar belanjaan di warung |

Batas ini nilai awal. Sesuaikan dengan buku sekolah anak lewat pengaturan.

### 3.2 Sempoa

Memakai sempoa 1 manik atas (bernilai 5) dan 4 manik bawah (masing-masing bernilai 1) per tiang.

| Level | Isi | Contoh |
|---|---|---|
| 1 | Membaca dan membentuk angka 0 sampai 9 | 7 = 1 manik atas + 2 manik bawah |
| 2 | Membaca dan membentuk angka 10 sampai 99 | 24 = 2 di tiang puluhan, 4 di tiang satuan |
| 3 | Tambah dan kurang langsung | 2 + 1, 8 - 2 |
| 4 | Teman kecil (pasangan 5) | 3 + 4: tambah 5, kurang 1 |
| 5 | Teman besar (pasangan 10) | 8 + 7: kurang 3, tambah 10 |
| 6 | Beberapa angka berurutan | 5 + 3 - 2 + 1 |
| 7 | Sempoa bayangan | Angka muncul sebentar, anak menghitung di kepala |

Jenis soal:
- **Baca:** sempoa ditampilkan, anak menulis angkanya.
- **Bentuk:** angka ditampilkan, anak menggeser manik.
- **Hitung:** anak menyelesaikan operasi dengan sempoa.

Aturan komponen sempoa:
- Manik bisa diketuk atau digeser, dengan area sentuh minimal 44 px.
- Mengetuk manik bawah ikut menggerakkan manik di antaranya, seperti sempoa asli.
- Nilai sempoa dihitung dari posisi manik. Tampilan nilainya bisa disembunyikan.
- Ada tombol kosongkan dan putar ulang langkah.

### 3.3 Bahasa Inggris

Tema awal: angka, warna, hewan, buah, anggota tubuh, keluarga, benda di kelas, hari, dan sapaan.

| Jenis soal | Interaksi |
|---|---|
| Kenal kata | Lihat gambar, pilih kata |
| Dengar | Dengar suara, pilih gambar |
| Pasangkan | Tarik kata ke gambar |
| Eja | Susun huruf menjadi kata |
| Susun kalimat | Urutkan kata: *This is a cat* |
| Ucapkan | Anak bicara, aplikasi mencocokkan. Opsional, tidak memengaruhi nilai |

## 4. Sumber soal

### 4.1 Manual oleh orang tua

- Formulir: pelajaran, topik, tingkat, jenis soal, pertanyaan, gambar atau suara, jawaban, pembahasan.
- Jenis: pilihan ganda, isian angka, isian kata, pasangkan, urutkan, sempoa.
- Pratinjau seperti yang dilihat anak sebelum disimpan.
- Duplikat, ubah, arsipkan, cari, dan saring.
- Impor banyak soal dari CSV atau Excel, dengan pemeriksaan per baris sebelum masuk.

### 4.2 Otomatis oleh aplikasi (jalur utama)

Matematika dan sempoa dibuat dengan rumus di aplikasi. Hasilnya tidak terbatas, jawabannya dihitung langsung, dan tetap jalan tanpa internet.

- Orang tua memilih topik, tingkat, rentang angka, dan jumlah soal.
- Pilihan salah dibuat dari kesalahan yang wajar, misalnya selisih 1 atau 10.
- Satu sesi tidak boleh berisi soal kembar.
- Soal Bahasa Inggris dibuat dari daftar kata per tema.

### 4.3 API gratis

| Sumber | Dipakai untuk | Kunci API | Catatan |
|---|---|---|---|
| [mathgen](https://github.com/ledongthuc/mathgen) | Soal hitung dasar | Cek di repo | Bisa dijalankan sendiri. Contoh: `POST /api/subtraction/generate` |
| [Free Dictionary API](https://dictionaryapi.dev) | Suara, fonetik, arti kata Inggris | Tidak perlu | Bukan bank soal. Tidak semua kata punya audio |
| [Datamuse](https://www.datamuse.com/api/) | Mencari kata terkait untuk pilihan jawaban | Cek batas pemakaian | Kata wajib disaring |
| [Open Trivia DB](https://opentdb.com/api_config.php) | Kuis bonus | Tidak perlu | Berbahasa Inggris dan bukan khusus anak. 1 permintaan per 5 detik per IP. Lisensi CC BY-SA 4.0, cantumkan sumber |

Alternatif pustaka JavaScript: [maths-game-problem-generator](https://github.com/robinl/maths-game-problem-generator), untuk soal hitung usia SD kurikulum Inggris.

> Pencarian awal tidak menemukan API bank soal gratis berbahasa Indonesia untuk kelas 2 SD. Karena itu pembuat soal otomatis menjadi jalur utama, dan API hanya pelengkap.

Alur soal dari API:

```text
Ambil dari API -> ubah ke format soal -> saring -> status "menunggu"
-> orang tua menyetujui -> masuk bank soal -> tampil ke anak
```

Aturan:
- Panggilan API lewat server, tidak langsung dari perangkat anak.
- Hasil disimpan di database, jadi latihan tetap jalan saat API mati.
- Soal dari luar **tidak pernah** tampil ke anak sebelum disetujui.
- Simpan nama sumber, tautan, dan lisensi pada setiap soal.
- Jangan mengambil soal dari situs yang tidak mengizinkannya.

## 5. Penilaian

| Hasil latihan | Bintang | Pesan |
|---|---|---|
| 85% ke atas | 3 | Sudah dikuasai |
| 60% sampai 84% | 2 | Sedikit lagi |
| Di bawah 60% | 1 | Ulangi materi bersama |

- Nilai dihitung dari jawaban **pertama**. Setelah salah, anak melihat pembahasan dan boleh mencoba lagi.
- Bantuan boleh dipakai dan dicatat, tanpa mengurangi nilai.
- Waktu dicatat untuk laporan saja. Hitung mundur hanya ada di mode tantangan.
- Bintang terbaik disimpan dan tidak turun.

**Laporan orang tua:** ketepatan per topik, perkembangan mingguan, lama belajar, soal yang sering salah, saran topik berikutnya, dan unduh PDF.

## 6. Fitur lanjutan

| Fitur | Cara kerja | Prioritas |
|---|---|---|
| Tingkat menyesuaikan | 3 benar berturut-turut naik tingkat, 2 salah berturut-turut turun | Tinggi |
| Ulang soal yang salah | Soal muncul lagi setelah 1, 3, 7, dan 14 hari | Tinggi |
| Bacakan soal | Suara bahasa Indonesia dan Inggris | Tinggi |
| Misi harian | Target singkat, misalnya 10 soal | Tinggi |
| Lencana dan koleksi | Hadiah dari usaha, bukan hanya nilai | Sedang |
| Bisa tanpa internet | PWA, hasil dikirim saat kembali online | Sedang |
| Batas waktu layar | Diatur orang tua | Sedang |
| Cetak lembar soal | PDF beserta kunci jawaban | Sedang |
| Buat soal dengan AI | Orang tua menulis topik, AI membuat draf, orang tua menyetujui | Rendah, biasanya berbayar |
| Latihan pengucapan | Pengenalan suara di browser | Rendah, dukungan browser berbeda-beda |

## 7. Tampilan

- Rancang untuk layar 360 px dulu, lalu tablet dan laptop.
- Tombol minimal 44 px, teks soal minimal 20 px.
- Satu soal per layar, kalimat pendek, dan tidak perlu geser ke samping.
- Benar atau salah ditandai dengan warna **dan** teks.
- Semua soal seret juga bisa dijawab dengan ketuk.
- Suara dan animasi bisa dimatikan.
- Tema: peta laut dengan pulau tiap topik dan penyu sebagai pemandu.

## 8. Teknologi

| Bagian | Pilihan |
|---|---|
| Backend | Laravel |
| Tampilan | Vue + Inertia + Tailwind CSS |
| Permainan | SVG dan Pointer Events, Phaser hanya bila perlu |
| Database | SQLite saat pengembangan, MySQL saat online |
| Suara | Web Speech API dan berkas audio |
| Tanpa internet | PWA dan IndexedDB |
| Pengujian | Pest atau PHPUnit, dan Playwright untuk tampilan HP |

## 9. Data

| Tabel | Kolom utama |
|---|---|
| `users` | nama, email, password |
| `children` | user_id, nama_panggilan, avatar, pin_hash, kelas |
| `subjects` | nama, slug |
| `topics` | subject_id, nama, slug, urutan |
| `questions` | topic_id, tipe, tingkat, isi (JSON), pembahasan, sumber, lisensi, status |
| `sessions_belajar` | child_id, topic_id, mode, mulai, selesai, nilai, bintang |
| `answers` | session_id, question_id (boleh kosong), snapshot_soal (JSON), jawaban, benar, bantuan, durasi |
| `reviews` | child_id, question_id (boleh kosong), snapshot_soal (JSON), tahap, tanggal_ulang |
| `badges`, `child_badges` | syarat, tanggal didapat |

`snapshot_soal` menyimpan isi soal saat dikerjakan, termasuk soal otomatis, supaya laporan tetap benar walau soal diubah.

Contoh format soal:

```json
{
  "pelajaran": "matematika",
  "topik": "pembagian",
  "tipe": "pilihan_ganda",
  "tingkat": 1,
  "pertanyaan": "Ada 12 kue dibagi rata untuk 3 anak. Tiap anak dapat berapa?",
  "pilihan": ["3", "4", "5", "6"],
  "jawaban": "4",
  "pembahasan": "3 x 4 = 12, jadi 12 : 3 = 4.",
  "sumber": "manual",
  "status": "disetujui"
}
```

```json
{
  "pelajaran": "sempoa",
  "topik": "teman-kecil",
  "tipe": "sempoa_hitung",
  "tingkat": 4,
  "pertanyaan": "3 + 4",
  "jawaban": 7,
  "langkah": ["Bentuk 3", "Tambah 5", "Kurang 1"],
  "sumber": "otomatis",
  "status": "disetujui"
}
```

## 10. Keamanan dan privasi anak

- Simpan nama panggilan saja, tanpa foto, alamat, atau nama sekolah.
- Tidak ada iklan, obrolan, atau tautan keluar di halaman anak.
- Data anak tidak dikirim ke API luar.
- Halaman orang tua dilindungi login, dan percobaan PIN dibatasi.
- Orang tua bisa mengunduh dan menghapus data anak.

## 11. Tahap pengerjaan

- [ ] **Tahap 1, dasar:** login orang tua, profil anak, peta pulau, bank soal manual, penilaian
- [ ] **Tahap 2, matematika:** pembuat soal otomatis, permainan seret, pembahasan bergambar
- [ ] **Tahap 3, sempoa:** komponen sempoa, level 1 sampai 5
- [ ] **Tahap 4, Bahasa Inggris:** daftar kata, audio, soal pasangkan dan eja
- [ ] **Tahap 5, API:** ambil soal, antrean persetujuan, cache
- [ ] **Tahap 6, lanjutan:** tingkat menyesuaikan, ulang soal, laporan PDF, PWA, sempoa level 6 dan 7

## 12. Versi 1 dianggap selesai jika

- [ ] Anak bisa menyelesaikan latihan ketiga pelajaran dari HP tanpa dibantu soal teknis.
- [ ] Tampilan rapi di lebar 360, 768, dan 1280 px.
- [ ] Orang tua bisa membuat satu soal manual dalam waktu kurang dari 2 menit.
- [ ] 1.000 soal otomatis per topik lolos uji: jawaban benar, pilihan tidak kembar, angka dalam batas.
- [ ] Nilai sempoa selalu sesuai dengan posisi manik.
- [ ] Latihan tetap berjalan saat semua API luar mati.
- [ ] Soal dari API tidak tampil sebelum disetujui.
- [ ] Nilai yang dikerjakan di HP anak terlihat di HP orang tua.
