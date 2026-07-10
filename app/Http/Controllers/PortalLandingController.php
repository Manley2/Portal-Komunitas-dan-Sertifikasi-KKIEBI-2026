<?php

namespace App\Http\Controllers;

use App\Models\RegistrationFlow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PortalLandingController extends Controller
{
    public function lomba(): View
    {
        return view('modules.lomba.welcome-lomba', [
            'flowSteps' => $this->getFlowSteps('lomba'),
            'headerTitle' => \App\Models\Setting::get('lomba_title', 'Papper Reading Club'),
            'headerDescription' => \App\Models\Setting::get('lomba_description', 'Jelajahi informasi kegiatan Paper Reading Club yang sedang dibuka dan lengkapi seluruh persyaratan agar proses pendaftaran berjalan lancar.'),
            'lombaTitleAlign' => \App\Models\Setting::get('lomba_title_align', 'center'),
            'lombaDescriptionAlign' => \App\Models\Setting::get('lomba_description_align', 'center'),
        ]);
    }

    public function sertifikasi(): View
    {
        return view('modules.sertifikasi.welcome-sertifikasi', [
            'flowSteps' => $this->getFlowSteps('sertifikasi'),
            'headerTitle' => \App\Models\Setting::get('sertifikasi_title', 'Portal Pendaftaran Sertifikasi'),
            'headerDescription' => \App\Models\Setting::get('sertifikasi_description', 'Dapatkan sertifikasi profesional untuk menguatkan kompetensi, portofolio, dan jenjang karier Anda.'),
            'sertifikasiTitleAlign' => \App\Models\Setting::get('sertifikasi_title_align', 'center'),
            'sertifikasiDescriptionAlign' => \App\Models\Setting::get('sertifikasi_description_align', 'center'),
        ]);
    }

    protected function getFlowSteps(string $type): Collection
    {
        if (! Schema::hasTable('registration_flows')) {
            return collect();
        }

        return RegistrationFlow::query()
            ->where('type', $type)
            ->orderBy('sequence')
            ->orderBy('id')
            ->get();
    }
}
