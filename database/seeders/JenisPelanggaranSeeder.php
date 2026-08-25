<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisPelanggaran;

class JenisPelanggaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ═══════════════════════════════════════
            // PELANGGARAN RINGAN
            // ═══════════════════════════════════════
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Terlambat hadir sampai dengan 5 menit tanpa alasan yang dapat dipertanggungjawabkan', 'poin' => -2, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Terlambat hadir lebih dari 5 menit sampai dengan 15 menit tanpa alasan yang dapat dipertanggungjawabkan', 'poin' => -5, 'konsekuensi' => 'Pembinaan; pengulangan 3x dalam satu bulan diberikan penugasan edukatif'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Terlambat hadir lebih dari 15 menit', 'poin' => -10, 'konsekuensi' => 'Penugasan edukatif dan pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidak menggunakan seragam sesuai ketentuan sekolah tanpa alasan yang dapat dipertanggungjawabkan', 'poin' => -5, 'konsekuensi' => 'Diminta menyesuaikan apabila memungkinkan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidak menggunakan atribut seragam sesuai ketentuan', 'poin' => -3, 'konsekuensi' => 'Diminta melengkapi atribut'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Rambut atau penampilan tidak sesuai ketentuan sekolah', 'poin' => -5, 'konsekuensi' => 'Diberi batas waktu untuk menyesuaikan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidak membawa perlengkapan belajar/tugas yang diperlukan', 'poin' => -3, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidak membawa buku agenda siswa', 'poin' => -5, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidur saat pembelajaran tanpa alasan yang dapat diterima', 'poin' => -5, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Bermain, bercanda berlebihan, atau melakukan aktivitas yang tidak berkaitan dengan pembelajaran sehingga mengganggu proses belajar', 'poin' => -10, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Keluar kelas tanpa izin guru selama kegiatan pembelajaran', 'poin' => -10, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Membuang atau meninggalkan sampah tidak pada tempatnya', 'poin' => -5, 'konsekuensi' => 'Membersihkan area yang ditentukan dan pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Makan saat pembelajaran tanpa alasan yang diterima', 'poin' => -5, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_ringan', 'sub_kategori' => null, 'deskripsi' => 'Tidak mengikuti kegiatan Cleaning Time tanpa alasan yang sah', 'poin' => -5, 'konsekuensi' => 'Melaksanakan tugas kebersihan tambahan sesuai arahan guru'],

            // ═══════════════════════════════════════
            // PELANGGARAN SEDANG
            // ═══════════════════════════════════════
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Etika dan Sikap', 'deskripsi' => 'Berbicara kasar, menghina, atau menggunakan kata-kata yang tidak pantas kepada teman', 'poin' => -15, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Etika dan Sikap', 'deskripsi' => 'Tidak menghormati guru, tenaga kependidikan, tamu sekolah, atau warga sekolah lainnya', 'poin' => -20, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Etika dan Sikap', 'deskripsi' => 'Melakukan body shaming, penghinaan personal, atau ejekan terhadap kondisi fisik seseorang', 'poin' => -35, 'konsekuensi' => 'Pembinaan intensif'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Etika dan Sikap', 'deskripsi' => 'Menghina atau mengejek agama, suku, ras, budaya, bahasa, atau identitas seseorang', 'poin' => -35, 'konsekuensi' => 'Pembinaan intensif'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Etika dan Sikap', 'deskripsi' => 'Mengucilkan teman secara sengaja atau menghasut teman untuk memusuhi seseorang', 'poin' => -35, 'konsekuensi' => 'Pembinaan intensif'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Integritas Akademik', 'deskripsi' => 'Mencontek tugas atau pekerjaan rumah', 'poin' => -25, 'konsekuensi' => 'Tugas diulang dengan nilai maksimal sesuai KKM'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Integritas Akademik', 'deskripsi' => 'Melakukan plagiarisme tugas, proyek, laporan, atau karya akademik', 'poin' => -30, 'konsekuensi' => 'Perbaikan tugas dengan nilai maksimal sesuai KKM'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Integritas Akademik', 'deskripsi' => 'Mencontek atau melakukan tindakan kecurangan lainnya pada saat asesmen, ulangan, atau ujian', 'poin' => -50, 'konsekuensi' => 'Pemanggilan orang tua/wali, Remedial dengan nilai maksimal sesuai KKM, SP-1'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Integritas Akademik', 'deskripsi' => 'Memalsukan surat izin, tanda tangan orang tua/wali, atau dokumen akademik', 'poin' => -40, 'konsekuensi' => 'Pemanggilan orang tua/wali, SP 1, dan program pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Penggunaan Teknologi Digital', 'deskripsi' => 'Membawa atau menggunakan HP, smartwatch, atau gawai digital lain yang seharusnya disimpan tanpa izin', 'poin' => -30, 'konsekuensi' => 'Gawai diamankan oleh Wakil Kepala Sekolah Bidang Kesiswaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Penggunaan Teknologi Digital', 'deskripsi' => 'Mengambil foto, video, atau rekaman warga sekolah tanpa izin yang melanggar privasi', 'poin' => -30, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Penggunaan Teknologi Digital', 'deskripsi' => 'Mengunggah atau menyebarkan foto, video, atau rekaman warga sekolah tanpa izin', 'poin' => -50, 'konsekuensi' => 'Pemanggilan orang tua/wali, SP 1, dan program pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Penggunaan Teknologi Digital', 'deskripsi' => 'Membuat atau menyebarkan konten digital yang merugikan nama baik warga sekolah', 'poin' => -50, 'konsekuensi' => 'Pemanggilan orang tua/wali, SP 1, dan program pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Ketertiban dan Keamanan', 'deskripsi' => 'Membawa barang yang tidak berkaitan dengan kegiatan pembelajaran dan dilarang', 'poin' => -25, 'konsekuensi' => 'Barang diamankan oleh sekolah'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Ketertiban dan Keamanan', 'deskripsi' => 'Keluar area sekolah tanpa izin selama jam pelajaran atau kegiatan sekolah', 'poin' => -25, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Ketertiban dan Keamanan', 'deskripsi' => 'Mengendarai kendaraan bermotor ke sekolah tanpa memenuhi ketentuan hukum dan ketentuan sekolah', 'poin' => -50, 'konsekuensi' => 'Pemanggilan orang tua/wali, SP 1, dan program pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Ketertiban dan Keamanan', 'deskripsi' => 'Dibonceng oleh murid yang mengendarai kendaraan bermotor tanpa SIM', 'poin' => -25, 'konsekuensi' => 'Pembinaan dan pemberitahuan kepada orang tua/wali'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Pergaulan dan Etika Pergaulan', 'deskripsi' => 'Berada berdua dengan murid lain di ruang tertutup atau tidak dalam pengawasan guru tanpa kepentingan pembelajaran', 'poin' => -20, 'konsekuensi' => 'Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Pergaulan dan Etika Pergaulan', 'deskripsi' => 'Bergandengan tangan secara romantis, saling merangkul, atau melakukan tindakan bermesraan', 'poin' => -35, 'konsekuensi' => 'Pembinaan intensif, pemanggilan orang tua/wali, dan Pembinaan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Pergaulan dan Etika Pergaulan', 'deskripsi' => 'Berpelukan, berciuman atau melakukan kontak fisik romantis yang bersifat intim', 'poin' => -50, 'konsekuensi' => 'Pembinaan intensif, pemanggilan orang tua/wali, dan SP 1'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Fasilitas dan Aset Sekolah', 'deskripsi' => 'Menggunakan fasilitas sekolah tidak sesuai prosedur sehingga menyebabkan kerusakan karena kelalaian', 'poin' => -20, 'konsekuensi' => 'Bertanggung jawab memperbaiki atau mengganti kerusakan'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Fasilitas dan Aset Sekolah', 'deskripsi' => 'Mencoret meja, kursi, dinding, toilet, loker, buku perpustakaan, atau fasilitas sekolah lainnya (vandalisme ringan)', 'poin' => -25, 'konsekuensi' => 'Membersihkan atau mengembalikan seperti semula'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Fasilitas dan Aset Sekolah', 'deskripsi' => 'Menghilangkan atau merusak buku perpustakaan, buku paket, atau inventaris sekolah karena kelalaian', 'poin' => -25, 'konsekuensi' => 'Mengganti dengan buku/barang yang sama'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Fasilitas dan Aset Sekolah', 'deskripsi' => 'Merusak tanaman, taman, atau fasilitas lingkungan sekolah akibat tindakan yang tidak bertanggung jawab', 'poin' => -25, 'konsekuensi' => 'Memperbaiki atau mengganti kerusakan serta melaksanakan tugas layanan sosial'],
            ['kategori' => 'pelanggaran_sedang', 'sub_kategori' => 'Fasilitas dan Aset Sekolah', 'deskripsi' => 'Merusak fasilitas sekolah dengan sengaja sehingga mengganggu kegiatan belajar', 'poin' => -50, 'konsekuensi' => 'SP 1, memperbaiki atau mengganti kerusakan, pemanggilan orang tua/wali'],

            // ═══════════════════════════════════════
            // PELANGGARAN BERAT
            // ═══════════════════════════════════════
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Perundungan (Bullying)', 'deskripsi' => 'Melakukan perundungan (bullying) yang memenuhi unsur bullying berdasarkan hasil investigasi sekolah', 'poin' => -75, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Perundungan (Bullying)', 'deskripsi' => 'Mengorganisasi, menghasut, atau mengajak orang lain melakukan perundungan', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Perundungan (Bullying)', 'deskripsi' => 'Mengintimidasi atau mengancam warga sekolah sehingga menimbulkan rasa takut atau tekanan psikologis', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Pelecehan Seksual', 'deskripsi' => 'Mengucapkan komentar, candaan, siulan, atau pertanyaan yang bermuatan seksual', 'poin' => -50, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Pelecehan Seksual', 'deskripsi' => 'Menunjukkan gestur, ekspresi, simbol, gambar, video, atau materi bermuatan seksual kepada orang lain', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Kekerasan Fisik', 'deskripsi' => 'Melakukan kontak fisik agresif secara sengaja yang mengakibatkan rasa sakit namun tidak menyebabkan cedera yang memerlukan penanganan medis', 'poin' => -50, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Kekerasan Fisik', 'deskripsi' => 'Melakukan kekerasan fisik agresif secara sengaja sehingga menyebabkan cedera, luka, atau memerlukan penanganan medis', 'poin' => -75, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Kekerasan Fisik', 'deskripsi' => 'Terlibat dalam perkelahian spontan tanpa perencanaan', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Kekerasan Fisik', 'deskripsi' => 'Membawa benda yang berpotensi digunakan untuk melukai orang lain tanpa alasan yang sah', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Diskriminasi dan Intoleransi', 'deskripsi' => 'Menghina atau merendahkan seseorang berdasarkan agama, suku, ras, budaya, bahasa, jenis kelamin, kondisi fisik sehingga menimbulkan konflik', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Rokok dan Zat Adiktif', 'deskripsi' => 'Membawa rokok, vape, rokok elektronik, liquid vape, atau produk tembakau lainnya ke sekolah', 'poin' => -60, 'konsekuensi' => 'SP 2'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Rokok dan Zat Adiktif', 'deskripsi' => 'Menggunakan atau mengonsumsi rokok, vape, rokok elektronik, atau produk tembakau selama kegiatan sekolah', 'poin' => -75, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Rokok dan Zat Adiktif', 'deskripsi' => 'Memberikan, menjual, meminjamkan, atau mengajak murid lain menggunakan rokok, vape, atau produk tembakau', 'poin' => -75, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Integritas Akademik', 'deskripsi' => 'Menyebarkan soal ujian, kisi-kisi rahasia, dokumen akademik, atau dokumen internal sekolah kepada pihak lain tanpa izin', 'poin' => -75, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Pelanggaran Digital', 'deskripsi' => 'Melakukan cyberbullying', 'poin' => -60, 'konsekuensi' => 'SP 3'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Perusakan Fasilitas', 'deskripsi' => 'Merusak sarana pembelajaran atau aset sekolah bernilai tinggi secara sengaja (TV, komputer, Chromebook, perangkat laboratorium)', 'poin' => -60, 'konsekuensi' => 'SP 2, mengganti atau memperbaiki kerusakan, konseling wajib'],
            ['kategori' => 'pelanggaran_berat', 'sub_kategori' => 'Perusakan Fasilitas', 'deskripsi' => 'Melakukan vandalisme secara berulang atau bersama-sama yang menyebabkan kerusakan fasilitas sekolah', 'poin' => -75, 'konsekuensi' => 'SP 2, Sidang Pembinaan, mengganti kerugian'],

            // ═══════════════════════════════════════
            // PELANGGARAN SANGAT BERAT
            // ═══════════════════════════════════════
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Tindak Pidana', 'deskripsi' => 'Pencurian atau percobaan pencurian', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Tindak Pidana', 'deskripsi' => 'Perampasan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Tindak Pidana', 'deskripsi' => 'Pemerasan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Tindak Pidana', 'deskripsi' => 'Penipuan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Tindak Pidana', 'deskripsi' => 'Pemalsuan dokumen, identitas, atau data', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Kekerasan Berat', 'deskripsi' => 'Pengeroyokan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Kekerasan Berat', 'deskripsi' => 'Perkelahian yang direncanakan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Kekerasan Berat', 'deskripsi' => 'Kekerasan yang menyebabkan cedera berat', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Kekerasan Berat', 'deskripsi' => 'Membawa atau menggunakan senjata untuk mengancam atau melukai orang lain', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Kekerasan Seksual', 'deskripsi' => 'Menyentuh, meraba, memegang, atau melakukan kontak fisik pada bagian tubuh pribadi orang lain tanpa persetujuan', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Narkotika dan Alkohol', 'deskripsi' => 'Memiliki atau membawa narkotika', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Narkotika dan Alkohol', 'deskripsi' => 'Menggunakan narkotika', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Narkotika dan Alkohol', 'deskripsi' => 'Mengedarkan atau menjual narkotika', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Narkotika dan Alkohol', 'deskripsi' => 'Membawa atau mengonsumsi minuman beralkohol', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Perundungan Berat', 'deskripsi' => 'Perundungan yang menyebabkan trauma fisik atau psikologis serius', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Perundungan Berat', 'deskripsi' => 'Perundungan yang menyebabkan korban tidak berani hadir ke sekolah', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],
            ['kategori' => 'pelanggaran_sangat_berat', 'sub_kategori' => 'Perundungan Berat', 'deskripsi' => 'Perundungan yang dilakukan secara terencana atau sistematis', 'poin' => -100, 'konsekuensi' => 'SP3 + Sidang'],

            // ═══════════════════════════════════════
            // REWARD
            // ═══════════════════════════════════════
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Juara tingkat Internasional', 'poin' => 50, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Juara tingkat Nasional', 'poin' => 40, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Juara tingkat Provinsi', 'poin' => 30, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Juara tingkat Kota/Kabupaten', 'poin' => 20, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Finalis/Final Round kompetisi tingkat Nasional atau Internasional', 'poin' => 15, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Juara kompetisi tingkat sekolah', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Rata-rata nilai rapor ≥95 selama satu semester', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Akademik', 'deskripsi' => 'Rata-rata nilai rapor 90–94,99 selama satu semester', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Juara tingkat Internasional (Non Akademik)', 'poin' => 50, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Juara tingkat Nasional (Non Akademik)', 'poin' => 40, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Juara tingkat Provinsi (Non Akademik)', 'poin' => 30, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Juara tingkat Kota/Kabupaten (Non Akademik)', 'poin' => 20, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Juara tingkat sekolah (Non Akademik)', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Pengurus OSIS/MPK yang aktif selama satu periode', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Ketua panitia kegiatan sekolah', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Prestasi Nonakademik', 'deskripsi' => 'Anggota panitia kegiatan sekolah yang aktif', 'poin' => 3, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Literasi', 'deskripsi' => 'Murid dengan capaian literasi terbaik setiap semester', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Literasi', 'deskripsi' => 'Menyelesaikan target literasi sekolah secara konsisten', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Literasi', 'deskripsi' => 'Karya literasi dipublikasikan oleh sekolah atau memenangkan lomba literasi', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Kebersihan', 'deskripsi' => 'Kelas Terbersih Juara 1', 'poin' => 10, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Kebersihan', 'deskripsi' => 'Kelas Terbersih Juara 2', 'poin' => 7, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Program Kebersihan', 'deskripsi' => 'Kelas Terbersih Juara 3', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Membantu menyiapkan tempat ibadah sekolah', 'poin' => 3, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Membantu pelaksanaan kegiatan sekolah minimal 1 sesi kegiatan', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Menjadi panitia atau petugas yang menjalankan tugas dengan baik selama kegiatan sekolah', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Membantu guru atau tenaga kependidikan dalam pekerjaan yang bersifat pelayanan sekolah atas penugasan resmi', 'poin' => 3, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Membantu menjaga kebersihan lingkungan sekolah di luar jadwal piket kelas', 'poin' => 3, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Membantu penataan perpustakaan, laboratorium, ruang ibadah, ruang kelas, atau fasilitas sekolah lainnya', 'poin' => 3, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Menjadi relawan dalam kegiatan sosial atau pengabdian masyarakat yang diselenggarakan sekolah', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Menjadi mentor (peer tutor) bagi teman yang mengalami kesulitan belajar atas penugasan guru minimal 3 kali pertemuan', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Menjadi duta sekolah, penerima tamu, atau pendamping kegiatan resmi sekolah', 'poin' => 5, 'konsekuensi' => null],
            ['kategori' => 'reward', 'sub_kategori' => 'Penghargaan Karakter', 'deskripsi' => 'Menginisiasi kegiatan sosial, lingkungan, atau kemanusiaan yang disetujui sekolah', 'poin' => 10, 'konsekuensi' => null],
        ];

        foreach ($data as $item) {
            JenisPelanggaran::create($item);
        }
    }
}