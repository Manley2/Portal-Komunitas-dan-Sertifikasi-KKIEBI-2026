<?php

namespace App\Http\Controllers;

use App\Models\LombaRegistration;
use App\Models\SertifikasiRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with certification registration overview.
     */
    public function index(): View
    {
        $tableSertifikasiExists = Schema::hasTable('sertifikasi_registrations');
        $tableLombaExists = Schema::hasTable('lomba_registrations');
        $tableExists = $tableSertifikasiExists || $tableLombaExists;

        $studyPrograms = collect(config('program_studi.options', []));

        $perProgramStudySertifikasi = $tableSertifikasiExists
            ? SertifikasiRegistration::query()
                ->select('program_studi', DB::raw('count(*) as total'))
                ->groupBy('program_studi')
                ->get()
                ->pluck('total', 'program_studi')
            : collect();

        $perProgramStudyLomba = $tableLombaExists
            ? LombaRegistration::query()
                ->select('program_studi', DB::raw('count(*) as total'))
                ->groupBy('program_studi')
                ->get()
                ->pluck('total', 'program_studi')
            : collect();

        return view('modules.admin.dashboard', [
            'activeTab' => 'dashboard',
            'tableExists' => $tableExists,
            'chartLabels' => $studyPrograms,
            'chartValuesSertifikasi' => $studyPrograms->map(
                fn (string $programStudy): int => (int) ($perProgramStudySertifikasi[$programStudy] ?? 0)
            ),
            'chartValuesLomba' => $studyPrograms->map(
                fn (string $programStudy): int => (int) ($perProgramStudyLomba[$programStudy] ?? 0)
            ),
        ]);
    }
}
