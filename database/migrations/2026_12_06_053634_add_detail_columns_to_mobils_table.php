
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->string('nama_mobil');
            $table->string('merek');
            $table->string('nomor_polisi', 20)->unique();
            $table->integer('tahun');
            $table->string('transmisi', 20);
            $table->integer('kapasitas');
            $table->decimal('harga_per_hari', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('Tersedia');
        });
    }

    public function down(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->dropUnique(['nomor_polisi']);

            $table->dropColumn([
                'nama_mobil',
                'merek',
                'nomor_polisi',
                'tahun',
                'transmisi',
                'kapasitas',
                'harga_per_hari',
                'deskripsi',
                'foto',
                'status',
            ]);
        });
    }
};
