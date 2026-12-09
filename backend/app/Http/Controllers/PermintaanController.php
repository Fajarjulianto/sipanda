<?php

namespace App\Http\Controllers;

use App\Enums\JenisPermintaan;
use App\Enums\PeranUser;
use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Http\Requests\PermintaanRequest;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function __construct(private readonly PermintaanWorkflow $workflow) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Permintaan::class);

        $user = $request->user();

        $query = Permintaan::query()->with(['perangkatDaerah', 'pemohon', 'developer']);

        if ($user->peran === PeranUser::Developer) {
            $query->where('developer_id', $user->id);
        }

        if ($user->peran === PeranUser::Operator) {
            $query->where('perangkat_daerah_id', $user->perangkat_daerah_id);
        }

        return view('permintaan.index', [
            'permintaan' => $query->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Permintaan::class);

        return view('permintaan.form', [
            'permintaan' => null,
            'jenis' => JenisPermintaan::cases(),
        ]);
    }

    public function store(PermintaanRequest $request): RedirectResponse
    {
        $permintaan = Permintaan::query()->create([
            'nomor' => $this->workflow->nomorBerikutnya(),
            'perangkat_daerah_id' => $request->user()->perangkat_daerah_id,
            'pemohon_id' => $request->user()->id,
            'judul' => $request->string('judul')->toString(),
            'jenis' => $request->input('jenis'),
            'deskripsi' => $request->string('deskripsi')->toString(),
            'target_tanggal' => $request->date('target_tanggal'),
            'status' => StatusPermintaan::Diajukan,
        ]);

        $this->simpanLampiran($permintaan, $request->file('lampiran'));

        $this->workflow->diajukan($permintaan, $request->user());

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', 'Permintaan berhasil diajukan.');
    }

    public function show(Request $request, Permintaan $permintaan): View
    {
        $this->authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran'])
            ->load(['riwayatStatus' => fn ($q) => $q->with('user')->orderBy('waktu')->orderBy('id')]);

        $user = $request->user();

        return view('permintaan.show', [
            'permintaan' => $permintaan,
            'developerTersedia' => $user->peran === PeranUser::Admin
                ? User::query()->where('peran', PeranUser::Developer)->orderBy('nama')->get()
                : collect(),
            'prioritas' => PrioritasPermintaan::cases(),
        ]);
    }

    public function edit(Permintaan $permintaan): View
    {
        $this->authorize('update', $permintaan);

        return view('permintaan.form', [
            'permintaan' => $permintaan,
            'jenis' => JenisPermintaan::cases(),
        ]);
    }

    public function update(PermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $permintaan->update([
            'judul' => $request->string('judul')->toString(),
            'jenis' => $request->input('jenis'),
            'deskripsi' => $request->string('deskripsi')->toString(),
            'target_tanggal' => $request->date('target_tanggal'),
        ]);

        $this->simpanLampiran($permintaan, $request->file('lampiran'));

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', 'Permintaan berhasil diperbarui.');
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('delete', $permintaan);

        $permintaan->delete();

        return redirect()
            ->route('permintaan.index')
            ->with('success', 'Permintaan berhasil dihapus.');
    }

    private function simpanLampiran(Permintaan $permintaan, ?UploadedFile $file): void
    {
        if ($file === null) {
            return;
        }

        $permintaan->lampiran()->create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => $file->store('lampiran', 'local'),
            'ukuran' => $file->getSize(),
            'tipe' => $file->getMimeType(),
        ]);
    }
}
