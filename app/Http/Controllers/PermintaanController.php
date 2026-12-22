<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Support\KodePermintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $permintaans = $user->isAdmin()
            ? Permintaan::with(['user', 'ruang'])->latest()->get()
            : $user->permintaans()->with('ruang')->latest()->get();

        return view('permintaan.index', compact('permintaans'));
    }

    public function create(): View
    {
        $this->authorize('create', Permintaan::class);

        $ruangs = Ruang::orderBy('kode')->get();

        return view('permintaan.create', compact('ruangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Permintaan::class);

        $data = $request->validate([
            'ruang_id' => ['required', 'integer', 'exists:ruangs,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        $permintaan = new Permintaan([
            'ruang_id' => $data['ruang_id'],
            'catatan' => $data['catatan'],
        ]);
        $permintaan->kode = KodePermintaan::berikutnya();
        $permintaan->user_id = $request->user()->id;
        $permintaan->status = Permintaan::STATUS_MENUNGGU;
        $permintaan->save();

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('sukses', 'Permintaan berhasil dibuat.');
    }

    public function show(Permintaan $permintaan): View
    {
        $this->authorize('view', $permintaan);

        $permintaan->load(['user', 'ruang']);

        return view('permintaan.show', compact('permintaan'));
    }

    public function putuskan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('decide', $permintaan);

        $data = $request->validate([
            'status' => ['required', Rule::in([Permintaan::STATUS_DISETUJUI, Permintaan::STATUS_DITOLAK])],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        $permintaan->status = $data['status'];
        $permintaan->catatan_admin = $data['catatan_admin'];
        $permintaan->save();

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('sukses', 'Keputusan berhasil disimpan.');
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('cancel', $permintaan);

        $permintaan->delete();

        return redirect()
            ->route('permintaan.index')
            ->with('sukses', 'Permintaan dibatalkan.');
    }
}
