# Prompt untuk AI Agent (salin semua di bawah ini)

Kamu bekerja di proyek website PHP native "PSDM" yang sedang terbuka. Tugasmu HANYA memasukkan foto ke galeri.

Sumber foto: [TULIS LOKASI FOLDER FOTO DI SINI, contoh: D:\Foto PSDM]

Aturan:
1. Jangan hapus, pindahkan, atau ubah file asli di folder sumber. Selalu salin.
2. Salin foto ke salah satu folder sesuai isinya:
   - assets/galeri/kegiatan     (acara, rapat, pelatihan, program kerja)
   - assets/galeri/kebersamaan  (makan bersama, foto santai, jalan-jalan)
   - assets/galeri/kenangan     (foto angkatan, penutupan, momen berkesan)
   Kalau ragu, masukkan ke "kenangan" dan beri tahu saya daftarnya.
3. Format yang didukung: jpg, jpeg, png, webp, gif. Foto HEIC ubah dulu ke jpg.
4. Ubah nama salinan menjadi huruf kecil tanpa spasi, contoh: makrab-01.jpg.
5. Kompres salinan: sisi terpanjang maksimal 1600px, kualitas sekitar 80. Jaga orientasi foto tetap tegak (perhatikan EXIF) dan hapus data lokasi (GPS).
6. Foto tampil otomatis. Jangan tambahkan keterangan atau judul foto.
7. Jangan ubah file lain dan jangan ubah desain.
8. Setelah selesai jalankan: php -S localhost:8000 dan pastikan semua foto tampil di bagian Galeri.
9. Laporkan jumlah foto per kategori dan foto yang gagal dimasukkan.
