<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\JenisPelanggaran;

class HapusDuplikatPoin extends Command
{
    protected $signature = 'poin:hapus-duplikat';
    protected $description = 'Hapus data duplikat di tabel jenis_pelanggaran';

    public function handle()
    {
        $duplikat = JenisPelanggaran::select('deskripsi')
            ->groupBy('deskripsi')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('deskripsi');

        $hapus = 0;
        foreach ($duplikat as $desc) {
            $items = JenisPelanggaran::where('deskripsi', $desc)
                                     ->orderBy('id')
                                     ->get();
            // Simpan yang pertama, hapus sisanya
            $items->slice(1)->each(function($item) use (&$hapus) {
                $item->delete();
                $hapus++;
            });
        }

        $this->info("Selesai. {$hapus} duplikat dihapus. Sisa: " . JenisPelanggaran::count() . " data.");
    }
}