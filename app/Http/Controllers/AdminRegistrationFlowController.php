<?php

namespace App\Http\Controllers;

use App\Models\RegistrationFlow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRegistrationFlowController extends Controller
{
    public function index(): View
    {
        $flows = RegistrationFlow::query()
            ->orderBy('type')
            ->orderBy('sequence')
            ->orderBy('id')
            ->get()
            ->groupBy('type');

        $settings = [
            'lomba_title' => \App\Models\Setting::get('lomba_title', 'Papper Reading Club'),
            'lomba_description' => \App\Models\Setting::get('lomba_description', 'Jelajahi informasi kegiatan Paper Reading Club yang sedang dibuka dan lengkapi seluruh persyaratan agar proses pendaftaran berjalan lancar.'),
            'lomba_title_align' => \App\Models\Setting::get('lomba_title_align', 'center'),
            'lomba_description_align' => \App\Models\Setting::get('lomba_description_align', 'center'),
            'sertifikasi_title' => \App\Models\Setting::get('sertifikasi_title', 'Portal Pendaftaran Sertifikasi'),
            'sertifikasi_description' => \App\Models\Setting::get('sertifikasi_description', 'Dapatkan sertifikasi profesional untuk menguatkan kompetensi, portofolio, dan jenjang karier Anda.'),
            'sertifikasi_title_align' => \App\Models\Setting::get('sertifikasi_title_align', 'center'),
            'sertifikasi_description_align' => \App\Models\Setting::get('sertifikasi_description_align', 'center'),
        ];

        return view('modules.admin.flows', [
            'activeTab' => 'alur',
            'navigationMode' => 'links',
            'flows' => [
                'lomba' => $flows->get('lomba', collect()),
                'sertifikasi' => $flows->get('sertifikasi', collect()),
            ],
            'settings' => $settings,
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'lomba_title' => ['required', 'string', 'max:255'],
            'lomba_description' => ['required', 'string'],
            'lomba_title_align' => ['required', 'in:left,center,right,justify'],
            'lomba_description_align' => ['required', 'in:left,center,right,justify'],
            'sertifikasi_title' => ['required', 'string', 'max:255'],
            'sertifikasi_description' => ['required', 'string'],
            'sertifikasi_title_align' => ['required', 'in:left,center,right,justify'],
            'sertifikasi_description_align' => ['required', 'in:left,center,right,justify'],
        ]);

        $keys = [
            'lomba_title', 'lomba_description', 'lomba_title_align', 'lomba_description_align',
            'sertifikasi_title', 'sertifikasi_description', 'sertifikasi_title_align', 'sertifikasi_description_align'
        ];

        foreach ($keys as $key) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
        }

        return back()->with('status', 'Pengaturan header portal berhasil diperbarui.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFlow($request);

        RegistrationFlow::create($validated);

        return back()->with('status', 'Kotak alur baru berhasil ditambahkan.');
    }

    public function update(Request $request, RegistrationFlow $registrationFlow): RedirectResponse
    {
        $validated = $this->validateFlow($request);

        $registrationFlow->update($validated);

        return back()->with('status', 'Kotak alur berhasil diperbarui.');
    }

    public function destroy(RegistrationFlow $registrationFlow): RedirectResponse
    {
        $registrationFlow->delete();

        return back()->with('status', 'Kotak alur berhasil dihapus.');
    }

    protected function validateFlow(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:lomba,sertifikasi'],
            'sequence' => ['required', 'integer', 'min:1', 'max:99'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'link' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
