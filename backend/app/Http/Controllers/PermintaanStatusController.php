<?php

namespace App\Http\Controllers;

use App\Enums\PrioritasPermintaan;
use App\Http\Requests\CatatProgresRequest;
use App\Http\Requests\SelesaikanPermintaanRequest;
use App\Http\Requests\SetujuiPermintaanRequest;
use App\Http\Requests\TolakPermintaanRequest;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PermintaanStatusController extends Controller
{
    public function __construct(private readonly PermintaanWorkflow $workflow) {}

    public function verifikasi(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('verify', $permintaan);

        $this->workflow->verifikasi($permintaan, $request->user());

        return $this->kembali($permintaan, 'Permintaan berhasil diverifikasi.');
    }

    public function tolak(TolakPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $this->workflow->tolak($permintaan, $request->user(), $request->string('catatan')->toString());

        return $this->kembali($permintaan, 'Permintaan telah ditolak.');
    }

    public function setujui(SetujuiPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $developer = User::query()->findOrFail($request->integer('developer_id'));

        $this->workflow->setujui(
            $permintaan,
            $request->user(),
            PrioritasPermintaan::from($request->input('prioritas')),
            $developer,
        );

        return $this->kembali($permintaan, 'Permintaan disetujui dan developer ditugaskan.');
    }

    public function kerjakan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('kerjakan', $permintaan);

        $this->workflow->kerjakan($permintaan, $request->user());

        return $this->kembali($permintaan, 'Pengerjaan dimulai.');
    }

    public function selesaikan(SelesaikanPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $this->workflow->selesai($permintaan, $request->user(), $request->string('catatan')->toString());

        return $this->kembali($permintaan, 'Permintaan ditandai selesai.');
    }

    public function progres(CatatProgresRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $this->workflow->catatProgres($permintaan, $request->user(), $request->string('catatan')->toString());

        return $this->kembali($permintaan, 'Catatan progres tersimpan.');
    }

    private function kembali(Permintaan $permintaan, string $pesan): RedirectResponse
    {
        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('success', $pesan);
    }
}
