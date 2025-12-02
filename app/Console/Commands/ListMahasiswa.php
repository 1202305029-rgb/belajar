<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mahasiswa;

class ListMahasiswa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mahasiswa:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tampilkan daftar Mahasiswa (id, nim, nama, foto)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $mahasiswas = Mahasiswa::all(['id', 'nim', 'nama_mahasiswa', 'foto']);

        if ($mahasiswas->isEmpty()) {
            $this->info('Tidak ada data Mahasiswa.');
            return 0;
        }

        $rows = $mahasiswas->map(function ($m) {
            return [$m->id, $m->nim, $m->nama_mahasiswa, $m->foto];
        })->toArray();

        $this->info('Jumlah Mahasiswa: ' . $mahasiswas->count());
        $this->table(['ID', 'NIM', 'Nama', 'Foto'], $rows);

        return 0;
    }
}
