<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('registration_flows')) {
            return;
        }

        $rows = DB::table('registration_flows')
            ->where('type', 'sertifikasi')
            ->orderBy('sequence')
            ->orderBy('id')
            ->get(['id', 'title']);

        $sequence = 1;

        foreach ($rows as $row) {
            $description = null;

            if (str_contains(strtolower($row->title), 'pendaftaran')) {
                $description = 'Peserta mengisi formulir pendaftaran sertifikasi sesuai identitas dan kebutuhan kompetensi.';
            } elseif (str_contains(strtolower($row->title), 'verifikasi')) {
                $description = 'Panitia melakukan verifikasi kelengkapan dan validitas data pendaftaran. Jika ada kekurangan, panitia menghubungi peserta melalui nomor telepon/WhatsApp terdaftar.';
            } elseif (str_contains(strtolower($row->title), 'penjadwalan')) {
                $description = 'Informasi jadwal sertifikasi disampaikan langsung oleh panitia melalui nomor telepon/WhatsApp yang dicantumkan saat pendaftaran.';
            } elseif (str_contains(strtolower($row->title), 'pelaksanaan')) {
                $description = 'Peserta mengikuti proses sertifikasi sesuai skema yang berlaku, baik berupa ujian maupun pelatihan.';
            } elseif (str_contains(strtolower($row->title), 'penerbitan')) {
                $description = 'Sertifikat diterbitkan bagi peserta yang lulus sesuai ketentuan penyelenggara.';
            }

            $payload = [
                'sequence' => $sequence,
            ];

            if ($description !== null) {
                $payload['description'] = $description;
            }

            DB::table('registration_flows')
                ->where('id', $row->id)
                ->update($payload);

            $sequence++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty.
    }
};
