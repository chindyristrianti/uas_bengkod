<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Exception;

class PoliController extends Controller
{
    /**
     * Tampilkan daftar poli
     */
    public function index(): View
    {
        try {
            $polis = Poli::orderBy('nama_poli', 'asc')
                ->withCount([
                    'dokters',
                    'jadwalPeriksas' // ✅ HARUS PLURAL
                ])
                ->get();

            return view('admin.polis.index', compact('polis'));

        } catch (Exception $e) {
            Log::error('Failed to load policlinics list', [
                'error' => $e->getMessage()
            ]);

            return view('admin.polis.index', [
                'polis' => collect()
            ])->with('error', 'Gagal memuat data poliklinik.');
        }
    }

    /**
     * Form tambah poli
     */
    public function create(): View
    {
        return view('admin.polis.create');
    }

    /**
     * Simpan poli baru
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'nama_poli' => 'required|string|min:3|max:50|unique:polis,nama_poli',
                'keterangan' => 'nullable|string|min:5|max:500',
            ]);

            Poli::create([
                'nama_poli' => trim($validated['nama_poli']),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            return redirect()
                ->route('admin.poli.index')
                ->with('message', 'Poliklinik berhasil ditambahkan')
                ->with('type', 'success');

        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (Exception $e) {
            Log::error('Failed to create poli', [
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan poliklinik')
                ->withInput();
        }
    }

    /**
     * Form edit poli
     */
    public function edit(Poli $poli): View
    {
        return view('admin.polis.edit', compact('poli'));
    }

    /**
     * Update poli
     */
    public function update(Request $request, Poli $poli): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'nama_poli' => 'required|string|min:3|max:50|unique:polis,nama_poli,' . $poli->id,
                'keterangan' => 'nullable|string|min:5|max:500',
            ]);

            $poli->update([
                'nama_poli' => trim($validated['nama_poli']),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            return redirect()
                ->route('admin.poli.index')
                ->with('message', 'Poliklinik berhasil diperbarui')
                ->with('type', 'success');

        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (Exception $e) {
            Log::error('Failed to update poli', [
                'poli_id' => $poli->id,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Gagal memperbarui poliklinik')
                ->withInput();
        }
    }

    /**
     * Hapus poli
     */
    public function destroy(Poli $poli): RedirectResponse
    {
        try {
            $hasDokter = $poli->dokters()->exists();
            $hasJadwal = $poli->jadwalPeriksas()->exists(); // ✅ FIX

            if ($hasDokter || $hasJadwal) {
                return redirect()
                    ->route('admin.poli.index')
                    ->with('warning', 'Poli tidak dapat dihapus karena masih digunakan.');
            }

            $poli->delete();

            return redirect()
                ->route('admin.poli.index')
                ->with('message', 'Poliklinik berhasil dihapus')
                ->with('type', 'success');

        } catch (Exception $e) {
            Log::error('Failed to delete poli', [
                'poli_id' => $poli->id,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->route('admin.poli.index')
                ->with('error', 'Gagal menghapus poliklinik');
        }
    }
}
