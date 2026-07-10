<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminLombaFormController extends Controller
{
    private const CONFIG_FILE = 'lomba_form.json';

    public static function getDefaultConfig(): array
    {
        return [
            'title' => 'Pendaftaran Persiapan Peserta Semua Lomba',
            'description' => 'Mohon lengkapi informasi di bawah ini agar kami dapat memetakan kebutuhan pendampingan dan menyesuaikan timeline persiapan tim Anda menuju berbagai ajang lomba yang diikuti.',
            'instruction_header' => '',
            'instruction_list' => "Pastikan data yang Anda isikan sudah benar dan mudah dihubungi.\nBersiaplah untuk mengikuti sesi briefing teknis setelah formulir ini kami terima.\nFormulir ini ditujukan bagi mahasiswa aktif dengan ketertarikan mengikuti berbagai lomba dan kompetisi.",
            'footer_note' => '',
            'fields' => [
                'nama' => ['label' => '1. Nama Lengkap', 'placeholder' => 'Tuliskan nama lengkap Anda', 'required' => true, 'visible' => true],
                'nim' => ['label' => '2. NIM', 'placeholder' => 'Masukkan NIM aktif', 'required' => true, 'visible' => true],
                'email' => ['label' => '3. Email Aktif', 'placeholder' => 'nama@kampus.ac.id', 'required' => true, 'visible' => true],
                'program_studi' => ['label' => '4. Program Studi', 'placeholder' => '', 'required' => true, 'visible' => true],
                'whatsapp' => ['label' => '5. Nomor WhatsApp', 'placeholder' => 'Contoh: 081234567890 atau +6281234567890', 'required' => true, 'visible' => true],
                'pilihan_peran' => ['label' => '6. Pilihan Peran', 'placeholder' => '', 'required' => true, 'visible' => true],
                'motivasi' => ['label' => '7. Motivasi Partisipasi Lomba', 'placeholder' => 'Ceritakan motivasi dan harapan Anda mengikuti lomba yang dituju', 'required' => false, 'visible' => true],
                'status_tim' => ['label' => '8. Apakah sudah mempunyai tim?', 'placeholder' => '', 'required' => true, 'visible' => true],
                'pernyataan_komitmen' => ['label' => '9. Pernyataan Komitmen', 'placeholder' => '', 'required' => true, 'visible' => true],
            ],
        ];
    }

    public static function getConfig(): array
    {
        $defaults = self::getDefaultConfig();

        if (Storage::disk('local')->exists(self::CONFIG_FILE)) {
            $json = Storage::disk('local')->get(self::CONFIG_FILE);
            $data = json_decode($json, true);
            if (is_array($data)) {
                return array_merge($defaults, $data);
            }
        }

        return $defaults;
    }

    public function index(): View
    {
        $config = self::getConfig();

        return view('modules.admin.lomba-form', [
            'activeTab' => 'form_lomba',
            'config' => $config,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instruction_header' => ['nullable', 'string', 'max:255'],
            'instruction_list' => ['nullable', 'string'],
            'footer_note' => ['nullable', 'string'],
            'fields' => ['required', 'array'],
            'fields.*.label' => ['required', 'string', 'max:255'],
            'fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'fields.*.required' => ['nullable', 'string'],
            'fields.*.visible' => ['nullable', 'string'],
        ]);

        if (isset($validated['fields'])) {
            foreach ($validated['fields'] as $key => $field) {
                $validated['fields'][$key]['required'] = filter_var($field['required'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $validated['fields'][$key]['visible'] = filter_var($field['visible'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        }

        Storage::disk('local')->put(self::CONFIG_FILE, json_encode($validated, JSON_PRETTY_PRINT));

        return redirect()->route('admin.form_lomba')->with('status', 'Pengaturan form lomba berhasil diperbarui.');
    }
}
