<?php

use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;

function workflowOperator(PerangkatDaerah $pd): User
{
    return User::factory()->operator()->forPerangkatDaerah($pd)->create();
}

function workflowPermintaan(StatusPermintaan $status, ?User $developer = null): Permintaan
{
    $pd = PerangkatDaerah::factory()->create();
    $operator = workflowOperator($pd);

    return Permintaan::factory()->create([
        'perangkat_daerah_id' => $pd->id,
        'pemohon_id' => $operator->id,
        'developer_id' => $developer?->id,
        'status' => $status,
    ]);
}

it('admin dapat memverifikasi permintaan diajukan dan riwayat tercatat', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diajukan);

    $this->actingAs($admin)->patch(route('permintaan.verifikasi', $permintaan))
        ->assertRedirect(route('permintaan.show', $permintaan));

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Diverifikasi);

    $riwayat = $permintaan->riwayatStatus()->latest('id')->first();
    expect($riwayat->status_dari)->toBe(StatusPermintaan::Diajukan->value)
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Diverifikasi->value)
        ->and($riwayat->user_id)->toBe($admin->id);
});

it('admin tidak dapat memverifikasi permintaan yang sudah diverifikasi', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diverifikasi);

    $this->actingAs($admin)->patch(route('permintaan.verifikasi', $permintaan))->assertForbidden();
});

it('penolakan tanpa alasan gagal', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diajukan);

    $this->actingAs($admin)->patch(route('permintaan.tolak', $permintaan), [])
        ->assertSessionHasErrors('catatan');

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Diajukan);
});

it('penolakan dengan alasan berhasil dan alasan tersimpan di riwayat', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diajukan);

    $this->actingAs($admin)->patch(route('permintaan.tolak', $permintaan), [
        'catatan' => 'Dokumen tidak lengkap',
    ])->assertRedirect(route('permintaan.show', $permintaan));

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Ditolak);

    $riwayat = $permintaan->riwayatStatus()->latest('id')->first();
    expect($riwayat->status_dari)->toBe(StatusPermintaan::Diajukan->value)
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Ditolak->value)
        ->and($riwayat->catatan)->toBe('Dokumen tidak lengkap');
});

it('persetujuan tanpa developer gagal', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diverifikasi);

    $this->actingAs($admin)->patch(route('permintaan.setujui', $permintaan), [
        'prioritas' => PrioritasPermintaan::Tinggi->value,
    ])->assertSessionHasErrors('developer_id');

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Diverifikasi);
});

it('persetujuan menolak user yang bukan developer', function () {
    $admin = User::factory()->admin()->create();
    $operator = User::factory()->operator()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diverifikasi);

    $this->actingAs($admin)->patch(route('permintaan.setujui', $permintaan), [
        'prioritas' => PrioritasPermintaan::Tinggi->value,
        'developer_id' => $operator->id,
    ])->assertSessionHasErrors('developer_id');
});

it('persetujuan menolak tanpa prioritas', function () {
    $admin = User::factory()->admin()->create();
    $developer = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diverifikasi);

    $this->actingAs($admin)->patch(route('permintaan.setujui', $permintaan), [
        'developer_id' => $developer->id,
    ])->assertSessionHasErrors('prioritas');
});

it('persetujuan dengan prioritas dan developer berhasil', function () {
    $admin = User::factory()->admin()->create();
    $developer = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diverifikasi);

    $this->actingAs($admin)->patch(route('permintaan.setujui', $permintaan), [
        'prioritas' => PrioritasPermintaan::Sedang->value,
        'developer_id' => $developer->id,
    ])->assertRedirect(route('permintaan.show', $permintaan));

    $permintaan->refresh();
    expect($permintaan->status)->toBe(StatusPermintaan::Disetujui)
        ->and($permintaan->prioritas)->toBe(PrioritasPermintaan::Sedang)
        ->and($permintaan->developer_id)->toBe($developer->id);

    $riwayat = $permintaan->riwayatStatus()->latest('id')->first();
    expect($riwayat->status_dari)->toBe(StatusPermintaan::Diverifikasi->value)
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Disetujui->value);
});

it('developer yang ditugaskan melihat hanya permintaannya', function () {
    $dev1 = User::factory()->developer()->create();
    $dev2 = User::factory()->developer()->create();

    $milikDev1 = workflowPermintaan(StatusPermintaan::Disetujui, $dev1);
    $milikDev2 = workflowPermintaan(StatusPermintaan::Disetujui, $dev2);

    $this->actingAs($dev1)->get(route('permintaan.index'))
        ->assertOk()
        ->assertSee($milikDev1->nomor)
        ->assertDontSee($milikDev2->nomor);
});

it('developer lain dilarang membuka permintaan dev2', function () {
    $dev1 = User::factory()->developer()->create();
    $dev2 = User::factory()->developer()->create();
    $milikDev2 = workflowPermintaan(StatusPermintaan::Disetujui, $dev2);

    $this->actingAs($dev1)->get(route('permintaan.show', $milikDev2))->assertForbidden();
});

it('developer yang ditugaskan dapat mengubah status menjadi dikerjakan', function () {
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Disetujui, $dev);

    $this->actingAs($dev)->patch(route('permintaan.kerjakan', $permintaan))
        ->assertRedirect(route('permintaan.show', $permintaan));

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Dikerjakan);
});

it('developer lain tidak dapat memulai pekerjaan permintaan dev2', function () {
    $dev1 = User::factory()->developer()->create();
    $dev2 = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Disetujui, $dev2);

    $this->actingAs($dev1)->patch(route('permintaan.kerjakan', $permintaan))->assertForbidden();
    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Disetujui);
});

it('developer dapat menambahkan catatan progres tanpa mengubah status', function () {
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Dikerjakan, $dev);

    $this->actingAs($dev)->post(route('permintaan.progres', $permintaan), [
        'catatan' => 'Unit test selesai',
    ])->assertRedirect();

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Dikerjakan);

    $riwayat = $permintaan->riwayatStatus()->latest('id')->first();
    expect($riwayat->status_dari)->toBe(StatusPermintaan::Dikerjakan->value)
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Dikerjakan->value)
        ->and($riwayat->catatan)->toBe('Unit test selesai')
        ->and($riwayat->user_id)->toBe($dev->id);
});

it('penyelesaian tanpa catatan gagal', function () {
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Dikerjakan, $dev);

    $this->actingAs($dev)->patch(route('permintaan.selesaikan', $permintaan), [])
        ->assertSessionHasErrors('catatan');

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Dikerjakan);
});

it('penyelesaian dengan catatan berhasil', function () {
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Dikerjakan, $dev);

    $this->actingAs($dev)->patch(route('permintaan.selesaikan', $permintaan), [
        'catatan' => 'Sudah deploy',
    ])->assertRedirect(route('permintaan.show', $permintaan));

    expect($permintaan->refresh()->status)->toBe(StatusPermintaan::Selesai);

    $riwayat = $permintaan->riwayatStatus()->latest('id')->first();
    expect($riwayat->catatan)->toBe('Sudah deploy')
        ->and($riwayat->status_dari)->toBe(StatusPermintaan::Dikerjakan->value)
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Selesai->value);
});

it('admin tidak dapat menjalankan aksi status developer', function () {
    $admin = User::factory()->admin()->create();
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Disetujui, $dev);

    $this->actingAs($admin)->patch(route('permintaan.kerjakan', $permintaan))->assertForbidden();
});

it('operator tidak dapat memverifikasi atau mengubah status', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = workflowOperator($pd);
    $permintaan = Permintaan::factory()->create([
        'perangkat_daerah_id' => $pd->id,
        'pemohon_id' => $operator->id,
    ]);

    $this->actingAs($operator)->patch(route('permintaan.verifikasi', $permintaan))->assertForbidden();
});

it('perpindahan status ilegal ditolak server', function (string $aksi, StatusPermintaan $awal) {
    $admin = User::factory()->admin()->create();
    $dev = User::factory()->developer()->create();
    $permintaan = workflowPermintaan($awal, $dev);

    $this->actingAs($admin)->patch(route('permintaan.'.$aksi, $permintaan))->assertForbidden();

    expect($permintaan->refresh()->status)->toBe($awal);
})->with([
    'diajukan tidak bisa langsung selesai lewat setujui' => ['setujui', StatusPermintaan::Diajukan],
    'ditolak tidak bisa disetujui' => ['setujui', StatusPermintaan::Ditolak],
    'selesai tidak bisa diverifikasi' => ['verifikasi', StatusPermintaan::Selesai],
    'dikerjakan tidak bisa diverifikasi' => ['verifikasi', StatusPermintaan::Dikerjakan],
]);

it('riwayat status tampil berurutan ascending pada halaman detail', function () {
    $admin = User::factory()->admin()->create();
    $permintaan = workflowPermintaan(StatusPermintaan::Diajukan);

    $permintaan->riwayatStatus()->create([
        'user_id' => $permintaan->pemohon_id,
        'status_dari' => null,
        'status_ke' => StatusPermintaan::Diajukan->value,
        'catatan' => 'Riwayat pertama',
        'waktu' => now()->subHour(),
    ]);

    $this->actingAs($admin)->patch(route('permintaan.verifikasi', $permintaan));

    $this->actingAs($admin)->get(route('permintaan.show', $permintaan))
        ->assertOk()
        ->assertSeeTextInOrder(['Riwayat pertama', 'Diverifikasi']);
});

it('tidak ada fitur penghapusan riwayat', function () {
    expect(collect(app('router')->getRoutes())->contains(
        fn ($route) => str_contains($route->uri, 'riwayat') && in_array('DELETE', $route->methods)
    ))->toBeFalse();
});
