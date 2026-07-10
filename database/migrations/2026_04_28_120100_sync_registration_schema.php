<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->syncLombaRegistrationsTable();
        $this->syncSertifikasiRegistrationsTable();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left empty.
        // This migration normalizes legacy schemas and is safe to keep as-is on rollback.
    }

    private function syncLombaRegistrationsTable(): void
    {
        if (! Schema::hasTable('lomba_registrations')) {
            return;
        }

        Schema::table('lomba_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('lomba_registrations', 'email')) {
                $table->string('email')->nullable()->after('nim');
            }

            if (! Schema::hasColumn('lomba_registrations', 'pernyataan_komitmen')) {
                $table->boolean('pernyataan_komitmen')->default(false)->after('status_tim');
            }

            $createdAtMissing = ! Schema::hasColumn('lomba_registrations', 'created_at');
            $updatedAtMissing = ! Schema::hasColumn('lomba_registrations', 'updated_at');

            if ($createdAtMissing && $updatedAtMissing) {
                $table->timestamps();
            } elseif ($createdAtMissing) {
                $table->timestamp('created_at')->nullable()->after('pernyataan_komitmen');
            } elseif ($updatedAtMissing) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });
    }

    private function syncSertifikasiRegistrationsTable(): void
    {
        if (! Schema::hasTable('sertifikasi_registrations')) {
            return;
        }

        Schema::table('sertifikasi_registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('sertifikasi_registrations', 'email')) {
                $table->string('email')->nullable()->after('nip');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'program_studi')) {
                $table->string('program_studi')->nullable()->after('email');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'whatsapp')) {
                $table->string('whatsapp')->nullable()->after('program_studi');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'status_pegawai')) {
                $table->string('status_pegawai')->nullable()->after('whatsapp');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'kategori')) {
                $table->string('kategori')->nullable()->after('status_pegawai');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'judul_sertifikasi')) {
                $table->string('judul_sertifikasi')->nullable()->after('kategori');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'waktu_pelaksanaan')) {
                $table->string('waktu_pelaksanaan')->nullable()->after('judul_sertifikasi');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'tempat')) {
                $table->string('tempat')->nullable()->after('waktu_pelaksanaan');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'penyelenggara')) {
                $table->string('penyelenggara')->nullable()->after('tempat');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'cp_penyelenggara')) {
                $table->string('cp_penyelenggara')->nullable()->after('penyelenggara');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'web_penyelenggara')) {
                $table->string('web_penyelenggara')->nullable()->after('cp_penyelenggara');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'biaya')) {
                $table->string('biaya')->nullable()->after('web_penyelenggara');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'justifikasi_pemilihan_judul')) {
                $table->text('justifikasi_pemilihan_judul')->nullable()->after('biaya');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'tanggal_pelaksanaan')) {
                $table->date('tanggal_pelaksanaan')->nullable()->after('justifikasi_pemilihan_judul');
            }

            if (! Schema::hasColumn('sertifikasi_registrations', 'poster_path')) {
                $table->string('poster_path')->nullable()->after('tanggal_pelaksanaan');
            }

            $createdAtMissing = ! Schema::hasColumn('sertifikasi_registrations', 'created_at');
            $updatedAtMissing = ! Schema::hasColumn('sertifikasi_registrations', 'updated_at');

            if ($createdAtMissing && $updatedAtMissing) {
                $table->timestamps();
            } elseif ($createdAtMissing) {
                $table->timestamp('created_at')->nullable()->after('poster_path');
            } elseif ($updatedAtMissing) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });

        if (
            Schema::hasColumn('sertifikasi_registrations', 'prodi')
            && Schema::hasColumn('sertifikasi_registrations', 'program_studi')
        ) {
            DB::table('sertifikasi_registrations')
                ->whereNull('program_studi')
                ->update(['program_studi' => DB::raw('prodi')]);
        }
    }
};
