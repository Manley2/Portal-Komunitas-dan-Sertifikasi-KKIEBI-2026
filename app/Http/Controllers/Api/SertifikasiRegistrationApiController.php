<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SertifikasiRegistration;
use App\Rules\IndonesianPhoneNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SertifikasiRegistrationApiController extends Controller
{
    public function index(): JsonResponse
    {
        $tableExists = Schema::hasTable('sertifikasi_registrations');

        $registrations = $tableExists
            ? SertifikasiRegistration::query()->latest()->get()
            : collect();

        return response()->json([
            'data' => $registrations,
            'meta' => [
                'table_exists' => $tableExists,
                'total' => $registrations->count(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:255', new IndonesianPhoneNumber()],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'poster_sertifikasi' => ['required', 'image', 'max:2048'],
        ]);

        $posterPath = $validated['poster_sertifikasi']->store('poster-sertifikasi', 'public');

        $registration = SertifikasiRegistration::create([
            'nama' => $validated['nama'],
            'nip' => $validated['nip'],
            'email' => $validated['email'],
            'kategori' => $validated['kategori'] ?? null,
            'program_studi' => $validated['program_studi'],
            'whatsapp' => $validated['whatsapp'],
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
            'poster_path' => $posterPath,
        ]);

        return response()->json([
            'message' => 'Pendaftaran sertifikasi berhasil disimpan.',
            'data' => $registration,
        ], 201);
    }
}
