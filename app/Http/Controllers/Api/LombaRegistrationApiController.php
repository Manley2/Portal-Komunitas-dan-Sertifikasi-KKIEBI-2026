<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LombaRegistration;
use App\Rules\IndonesianPhoneNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LombaRegistrationApiController extends Controller
{
    public function index(): JsonResponse
    {
        $tableExists = Schema::hasTable('lomba_registrations');

        $registrations = $tableExists
            ? LombaRegistration::query()->latest()->get()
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
            'nim' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:255', new IndonesianPhoneNumber()],
            'pilihan_peran' => ['required', 'string', 'max:255'],
            'motivasi' => ['nullable', 'string'],
            'status_tim' => ['required', 'string', 'max:255'],
            'pernyataan_komitmen' => ['required', 'accepted'],
        ]);

        $validated['pernyataan_komitmen'] = (bool) $validated['pernyataan_komitmen'];

        $registration = LombaRegistration::create($validated);

        return response()->json([
            'message' => 'Pendaftaran lomba berhasil disimpan.',
            'data' => $registration,
        ], 201);
    }
}
