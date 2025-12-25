<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    /**
     * GET /api/journals
     * Public
     */
    public function index()
    {
        return response()->json([
            'data' => Journal::latest()->get()
        ]);
    }

    /**
     * GET /api/journals/{uuid}
     * Public
     */
    public function show($uuid)
    {
        $journal = Journal::where('uuid', $uuid)->firstOrFail();

        return response()->json([
            'data' => $journal
        ]);
    }

    /**
     * POST /api/journals
     * JWT
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'   => 'required|string',
            'abstrak' => 'required|string',
            'penulis' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $journal = Journal::create($data);

        return response()->json([
            'message' => 'Jurnal berhasil ditambahkan',
            'data'    => $journal
        ], 201);
    }

    /**
     * PUT /api/journals/{uuid}
     * JWT
     */
    public function update(Request $request, $uuid)
    {
        $journal = Journal::where('uuid', $uuid)->firstOrFail();

        $data = $request->validate([
            'judul'   => 'required|string',
            'abstrak' => 'required|string',
            'penulis' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $journal->update($data);

        return response()->json([
            'message' => 'Jurnal berhasil diperbarui',
            'data'    => $journal
        ]);
    }

    /**
     * DELETE /api/journals/{uuid}
     * JWT
     */
    public function destroy($uuid)
    {
        $journal = Journal::where('uuid', $uuid)->firstOrFail();
        $journal->delete();

        return response()->json([
            'message' => 'Jurnal berhasil dihapus'
        ]);
    }
}
