<?php

return [
    'phases' => [
        'A' => 'Kelas 1–2',
        'B' => 'Kelas 3–4',
        'C' => 'Kelas 5–6',
    ],
    'subjects' => [
        'matematika' => [
            'topics' => [
                'penjumlahan' => ['grades' => [1, 2, 3], 'objective' => 'Menjumlahkan bilangan secara bertahap.', 'lesson' => 'Pisahkan bilangan menjadi puluhan dan satuan. Jumlahkan satuan, lalu puluhan; gabungkan hasilnya.', 'example' => '23 + 14 = (20 + 10) + (3 + 4) = 37.'],
                'pengurangan' => ['grades' => [1, 2, 3], 'objective' => 'Menentukan selisih dan sisa suatu bilangan.', 'lesson' => 'Pengurangan dapat dipahami sebagai mengambil sebagian atau mencari jarak antara dua bilangan.', 'example' => '35 − 12 = (30 − 10) + (5 − 2) = 23.'],
                'perkalian' => ['grades' => [2, 3, 4], 'objective' => 'Memahami perkalian sebagai kelompok yang sama banyak.', 'lesson' => 'Perkalian adalah penjumlahan berulang dari kelompok berukuran sama.', 'example' => '3 kelompok berisi 4 benda: 4 + 4 + 4 = 3 × 4 = 12.'],
                'pembagian' => ['grades' => [3, 4, 5], 'objective' => 'Membagi sejumlah benda sama rata.', 'lesson' => 'Pembagian membagi suatu jumlah menjadi kelompok sama banyak. Periksa hasilnya dengan perkalian.', 'example' => '12 kue dibagi kepada 3 anak: 12 ÷ 3 = 4 kue per anak.'],
                'pecahan' => ['grades' => [3, 4, 5, 6], 'objective' => 'Mengenali bagian dari satu keseluruhan yang dibagi sama besar.', 'lesson' => 'Penyebut menyatakan jumlah seluruh bagian yang sama besar; pembilang menyatakan bagian yang dipilih.', 'example' => 'Satu pizza dibagi 4 bagian sama besar. Dua bagian ditulis 2/4.'],
                'waktu' => ['grades' => [1, 2, 3, 4], 'objective' => 'Membaca waktu pada jam analog.', 'lesson' => 'Jarum pendek menunjukkan jam. Jarum panjang menunjukkan menit; saat menunjuk angka 12 berarti menit ke-00 dan angka 6 berarti menit ke-30.', 'example' => 'Jarum pendek di angka 3 dan jarum panjang di 12 menunjukkan pukul 03.00.'],
                'uang' => ['grades' => [1, 2, 3, 4], 'objective' => 'Menghitung nilai uang dan jumlah belanja sederhana.', 'lesson' => 'Jumlahkan nilai setiap barang untuk mengetahui total belanja. Pastikan satuannya sama, yaitu rupiah.', 'example' => 'Rp2.000 + Rp3.000 = Rp5.000.'],
            ],
        ],
        'sempoa' => [
            'topics' => [
                'level-1' => ['grades' => [1, 2], 'objective' => 'Mengenali nilai manik satuan pada sempoa.', 'lesson' => 'Pada sempoa soroban, manik bawah bernilai satu dan manik atas bernilai lima saat digeser ke arah palang.', 'example' => 'Dua manik bawah aktif menunjukkan angka 2.'],
                'level-2' => ['grades' => [2, 3], 'objective' => 'Membentuk bilangan puluhan dan satuan.', 'lesson' => 'Setiap lajur memiliki nilai tempat. Lajur di kiri bernilai sepuluh kali lajur di kanannya.', 'example' => '3 puluhan dan 5 satuan membentuk 35.'],
                'level-3' => ['grades' => [2, 3, 4], 'objective' => 'Melakukan penjumlahan dan pengurangan dasar dengan sempoa.', 'lesson' => 'Bentuk bilangan awal, lalu gerakkan manik sesuai operasi. Periksa nilai pada setiap lajur.', 'example' => '8 − 3 = 5.'],
                'level-4' => ['grades' => [3, 4], 'objective' => 'Menggunakan pasangan bilangan yang membentuk lima.', 'lesson' => 'Teman kecil membantu menghitung saat manik bawah tidak cukup. Pasangan angka yang jumlahnya lima dapat digunakan sebagai strategi.', 'example' => '2 dan 3 adalah pasangan pembentuk 5.'],
                'level-5' => ['grades' => [4, 5], 'objective' => 'Menggunakan pasangan bilangan yang membentuk sepuluh.', 'lesson' => 'Teman besar memakai pasangan angka yang jumlahnya sepuluh untuk membantu operasi lintas nilai tempat.', 'example' => '7 perlu ditambah 3 agar menjadi 10.'],
                'level-6' => ['grades' => [4, 5, 6], 'objective' => 'Menghitung rangkaian operasi dengan urut.', 'lesson' => 'Kerjakan operasi satu per satu dari nilai terakhir, dan catat perubahan agar tidak kehilangan urutan.', 'example' => 'Mulai dari 8, tambah 3 menjadi 11, lalu kurangi 2 menjadi 9.'],
                'level-7' => ['grades' => [5, 6], 'objective' => 'Melatih visualisasi manik untuk berhitung mental.', 'lesson' => 'Bayangkan posisi manik dan perubahan nilainya. Mulai perlahan, lalu cek kembali hasil dengan sempoa nyata.', 'example' => 'Bayangkan 6, tambah 2, hasilnya 8.'],
            ],
        ],
        'english' => [
            'topics' => [
                'numbers' => ['grades' => [1, 2, 3], 'objective' => 'Mengenali nama angka dasar dalam bahasa Inggris.', 'lesson' => 'Pelajari bentuk kata dan bunyi angka. Hubungkan kata Inggris dengan jumlah bendanya.', 'example' => 'Three berarti tiga.'],
                'colors' => ['grades' => [1, 2, 3], 'objective' => 'Mengenali kosakata warna dasar.', 'lesson' => 'Gunakan warna benda di sekitar untuk mengingat kata bahasa Inggrisnya.', 'example' => 'The sky is blue. Blue berarti biru.'],
                'animals' => ['grades' => [1, 2, 3], 'objective' => 'Menyebutkan nama hewan yang sering ditemui.', 'lesson' => 'Kelompokkan kosakata hewan berdasarkan lingkungan atau ciri yang mudah dikenali.', 'example' => 'A cat is a domestic animal. Cat berarti kucing.'],
                'fruits' => ['grades' => [1, 2, 3], 'objective' => 'Mengenali nama buah dalam bahasa Inggris.', 'lesson' => 'Latih kosakata buah dengan mencocokkan kata, gambar, dan warna buah.', 'example' => 'An apple is a fruit. Apple berarti apel.'],
                'body' => ['grades' => [1, 2, 3, 4], 'objective' => 'Menyebutkan anggota tubuh dalam bahasa Inggris.', 'lesson' => 'Gunakan lagu atau gerakan sederhana untuk mengingat kosakata anggota tubuh.', 'example' => 'I have two hands. Hands berarti tangan.'],
                'family' => ['grades' => [1, 2, 3, 4], 'objective' => 'Menyebutkan anggota keluarga dalam bahasa Inggris.', 'lesson' => 'Gunakan kosakata keluarga untuk memperkenalkan hubungan sederhana.', 'example' => 'Mother means ibu.'],
                'classroom' => ['grades' => [1, 2, 3, 4], 'objective' => 'Mengenali benda dan orang di kelas.', 'lesson' => 'Amati benda di kelas lalu sebutkan nama Inggrisnya dengan artikel a atau an bila sesuai.', 'example' => 'A book means sebuah buku.'],
                'days' => ['grades' => [2, 3, 4, 5], 'objective' => 'Menyebutkan dan mengurutkan nama hari.', 'lesson' => 'Nama hari dalam bahasa Inggris diawali huruf kapital. Monday sampai Sunday membentuk satu pekan.', 'example' => 'Monday berarti Senin.'],
                'greetings' => ['grades' => [1, 2, 3, 4], 'objective' => 'Menggunakan sapaan dan ungkapan sopan sederhana.', 'lesson' => 'Pilih sapaan sesuai waktu dan gunakan ungkapan sopan saat meminta bantuan atau berterima kasih.', 'example' => 'Good morning berarti selamat pagi.'],
                'verbs' => ['grades' => [4, 5, 6], 'objective' => 'Mengenali kata kerja untuk kegiatan sehari-hari.', 'lesson' => 'Kata kerja menunjukkan tindakan. Gunakan kata kerja sederhana untuk menyusun kalimat pendek.', 'example' => 'I read a book. Read berarti membaca.'],
                'pronouns' => ['grades' => [4, 5, 6], 'objective' => 'Memilih kata ganti orang dalam kalimat sederhana.', 'lesson' => 'Kata ganti menggantikan nama orang atau benda. I untuk diri sendiri, you untuk lawan bicara, he/she untuk orang yang dibicarakan.', 'example' => 'Rina is kind. She is kind.'],
                'daily-routines' => ['grades' => [4, 5, 6], 'objective' => 'Menceritakan rutinitas harian dengan kosakata waktu.', 'lesson' => 'Susun kegiatan berdasarkan urutan waktu dan gunakan kata kerja sederhana.', 'example' => 'I wake up in the morning.'],
            ],
        ],
        'literasi' => [
            'topics' => [
                'membaca-awal' => ['grades' => [1, 2], 'objective' => 'Membaca kalimat sederhana dengan tanda baca yang tepat.', 'lesson' => 'Awali kalimat dengan huruf kapital. Gunakan tanda titik untuk pernyataan dan tanda tanya untuk pertanyaan.', 'example' => 'Ibu membaca buku.'],
                'memahami-cerita' => ['grades' => [3, 4], 'objective' => 'Mengidentifikasi tokoh, latar, gagasan utama, dan amanat.', 'lesson' => 'Cari siapa yang terlibat, kapan dan di mana kejadian berlangsung, lalu simpulkan pokok cerita.', 'example' => 'Tokoh adalah pelaku dalam cerita; latar tempat menjelaskan lokasi kejadian.'],
                'menulis-cerita' => ['grades' => [5, 6], 'objective' => 'Menyusun cerita pendek dengan paragraf dan urutan yang jelas.', 'lesson' => 'Buat kerangka awal, susun peristiwa secara runtut, lalu baca ulang untuk memperbaiki pilihan kata dan tanda baca.', 'example' => 'Gunakan “kemudian” untuk menghubungkan dua peristiwa berurutan.'],
            ],
        ],
        'ipas' => [
            'topics' => [
                'tumbuhan-hewan' => ['grades' => [3, 4], 'objective' => 'Menjelaskan kebutuhan hidup dan hubungan sederhana makhluk hidup.', 'lesson' => 'Makhluk hidup membutuhkan lingkungan yang sesuai. Tumbuhan dan hewan saling berhubungan dalam ekosistem.', 'example' => 'Akar menyerap air dari tanah; daun menggunakan cahaya untuk membantu membuat makanan.'],
                'benda-energi' => ['grades' => [3, 4], 'objective' => 'Mengamati wujud benda dan mengenali sumber energi.', 'lesson' => 'Benda padat mempertahankan bentuknya, sedangkan benda cair mengikuti bentuk wadah. Energi membantu berbagai kegiatan.', 'example' => 'Es yang menerima panas dapat mencair menjadi air.'],
                'bumi-lingkungan' => ['grades' => [5, 6], 'objective' => 'Memahami gerak Bumi, proses air, dan tindakan menjaga lingkungan.', 'lesson' => 'Bumi berotasi pada porosnya. Air bergerak melalui proses seperti penguapan dan hujan; manusia dapat mengurangi sampah.', 'example' => 'Rotasi Bumi menyebabkan pergantian siang dan malam.'],
            ],
        ],
        'civic' => [
            'topics' => [
                'pancasila' => ['grades' => [3, 4, 5, 6], 'objective' => 'Mengenali lambang sila Pancasila dan contoh sikap yang sesuai.', 'lesson' => 'Pancasila terdiri dari lima sila. Lambang setiap sila terdapat pada perisai Garuda Pancasila.', 'example' => 'Bintang adalah lambang sila pertama.'],
                'hidup-rukun' => ['grades' => [1, 2, 3, 4], 'objective' => 'Menerapkan sikap saling menghargai dan bekerja sama.', 'lesson' => 'Dengarkan pendapat orang lain, patuhi kesepakatan bersama, dan bantu teman dengan cara yang baik.', 'example' => 'Merapikan kelas bersama adalah contoh kerja sama.'],
                'seni-sehat' => ['grades' => [3, 4, 5, 6], 'objective' => 'Mengeksplorasi seni dan menerapkan kebiasaan bergerak dengan aman.', 'lesson' => 'Kegiatan seni memberi ruang untuk berekspresi. Saat berolahraga, lakukan pemanasan dan jaga keselamatan.', 'example' => 'Gerak yang mengikuti irama dapat menjadi bagian dari tari.'],
            ],
        ],
    ],
];
