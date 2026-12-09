<?php

use App\Enums\JenisPermintaan;
use App\Enums\PrioritasPermintaan;
use App\Enums\StatusPermintaan;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function buatOperator(PerangkatDaerah $pd): User
{
    return User::factory()->operator()->forPerangkatDaerah($pd)->create();
}

function buatPermintaan(User $pemohon, array $atribut = []): Permintaan
{
    return Permintaan::factory()->create([
        'perangkat_daerah_id' => $pemohon->perangkat_daerah_id,
        'pemohon_id' => $pemohon->id,
        'developer_id' => null,
        ...$atribut,
    ]);
}

it('operator dapat membuat permintaan dengan nomor otomatis dan riwayat pertama', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);

    $response = $this->actingAs($operator)->post(route('permintaan.store'), [
        'judul' => 'Aplikasi Arsip Digital',
        'jenis' => JenisPermintaan::AplikasiBaru->value,
        'deskripsi' => 'Membutuhkan arsip digital.',
        'target_tanggal' => now()->addMonth()->toDateString(),
    ]);

    $permintaan = Permintaan::query()->firstOrFail();

    $response->assertRedirect(route('permintaan.show', $permintaan));
    expect($permintaan->nomor)->toBe('REQ-'.now()->format('Y').'-0001')
        ->and($permintaan->perangkat_daerah_id)->toBe($pd->id)
        ->and($permintaan->pemohon_id)->toBe($operator->id)
        ->and($permintaan->status)->toBe(StatusPermintaan::Diajukan)
        ->and($permintaan->prioritas)->toBeNull()
        ->and($permintaan->developer_id)->toBeNull();

    $riwayat = $permintaan->riwayatStatus()->firstOrFail();
    expect($riwayat->status_dari)->toBeNull()
        ->and($riwayat->status_ke)->toBe(StatusPermintaan::Diajukan->value)
        ->and($riwayat->user_id)->toBe($operator->id);
});

it('nomor permintaan tetap unik dan berurutan per tahun', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);

    foreach (range(1, 3) as $i) {
        $this->actingAs($operator)->post(route('permintaan.store'), [
            'judul' => 'Judul '.$i,
            'jenis' => JenisPermintaan::PerbaikanBug->value,
            'deskripsi' => 'Deskripsi '.$i,
            'target_tanggal' => now()->addMonth()->toDateString(),
        ]);
    }

    $nomor = Permintaan::query()->orderBy('nomor')->pluck('nomor')->all();

    expect($nomor)->toBe([
        'REQ-'.now()->format('Y').'-0001',
        'REQ-'.now()->format('Y').'-0002',
        'REQ-'.now()->format('Y').'-0003',
    ]);
});

it('validasi permintaan wajib', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);

    $this->actingAs($operator)
        ->post(route('permintaan.store'), [])
        ->assertSessionHasErrors(['judul', 'jenis', 'deskripsi', 'target_tanggal']);
});

it('validasi jenis permintaan harus sesuai pilihan', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);

    $this->actingAs($operator)->post(route('permintaan.store'), [
        'judul' => 'X',
        'jenis' => 'tidak_valid',
        'deskripsi' => 'X',
        'target_tanggal' => now()->toDateString(),
    ])->assertSessionHasErrors('jenis');
});

it('lampiran pdf tersimpan dan file non-allowed ditolak', function () {
    Storage::fake('local');
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);

    $this->actingAs($operator)->post(route('permintaan.store'), [
        'judul' => 'Dengan lampiran',
        'jenis' => JenisPermintaan::AplikasiBaru->value,
        'deskripsi' => 'Deskripsi',
        'target_tanggal' => now()->addMonth()->toDateString(),
        'lampiran' => UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
    ])->assertRedirect();

    $permintaan = Permintaan::query()->firstOrFail();
    expect($permintaan->lampiran)->toHaveCount(1);
    Storage::disk('local')->assertExists($permintaan->lampiran->first()->path);

    $this->actingAs($operator)->post(route('permintaan.store'), [
        'judul' => 'Script',
        'jenis' => JenisPermintaan::AplikasiBaru->value,
        'deskripsi' => 'Deskripsi',
        'target_tanggal' => now()->addMonth()->toDateString(),
        'lampiran' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
    ])->assertSessionHasErrors('lampiran');
});

it('operator hanya melihat permintaan perangkat daerahnya pada daftar', function () {
    $pdA = PerangkatDaerah::factory()->create();
    $pdB = PerangkatDaerah::factory()->create();
    $operatorA = buatOperator($pdA);
    $operatorB = buatOperator($pdB);

    $milikA = buatPermintaan($operatorA);
    buatPermintaan($operatorB);

    $this->actingAs($operatorA)->get(route('permintaan.index'))
        ->assertOk()
        ->assertSee($milikA->nomor);
});

it('operator dilarang membuka permintaan perangkat daerah lain (404/403)', function () {
    $pdA = PerangkatDaerah::factory()->create();
    $pdB = PerangkatDaerah::factory()->create();
    $operatorA = buatOperator($pdA);
    $operatorB = buatOperator($pdB);

    $milikB = buatPermintaan($operatorB);

    $this->actingAs($operatorA)->get(route('permintaan.show', $milikB))->assertForbidden();
});

it('operator dapat mengubah permintaan berstatus diajukan', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);
    $permintaan = buatPermintaan($operator);

    $this->actingAs($operator)->put(route('permintaan.update', $permintaan), [
        'judul' => 'Judul Baru',
        'jenis' => JenisPermintaan::PengembanganFitur->value,
        'deskripsi' => 'Deskripsi baru',
        'target_tanggal' => now()->addMonth()->toDateString(),
        'status' => StatusPermintaan::Selesai->value,
        'prioritas' => PrioritasPermintaan::Tinggi->value,
    ])->assertRedirect(route('permintaan.show', $permintaan));

    $permintaan->refresh();
    expect($permintaan->judul)->toBe('Judul Baru')
        ->and($permintaan->status)->toBe(StatusPermintaan::Diajukan)
        ->and($permintaan->prioritas)->toBeNull();
});

it('operator tidak dapat mengubah permintaan yang sudah diverifikasi', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);
    $permintaan = buatPermintaan($operator, ['status' => StatusPermintaan::Diverifikasi]);

    $this->actingAs($operator)->put(route('permintaan.update', $permintaan), [
        'judul' => 'Gagal',
        'jenis' => JenisPermintaan::AplikasiBaru->value,
        'deskripsi' => 'Gagal',
        'target_tanggal' => now()->toDateString(),
    ])->assertForbidden();
});

it('operator dapat menghapus permintaan berstatus diajukan via soft delete', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);
    $permintaan = buatPermintaan($operator);

    $permintaan->riwayatStatus()->create([
        'user_id' => $operator->id,
        'status_dari' => null,
        'status_ke' => StatusPermintaan::Diajukan->value,
        'waktu' => now(),
    ]);

    $this->actingAs($operator)->delete(route('permintaan.destroy', $permintaan))
        ->assertRedirect(route('permintaan.index'));

    expect(Permintaan::query()->find($permintaan->id))->toBeNull()
        ->and(Permintaan::withTrashed()->find($permintaan->id))->not->toBeNull();
    $this->assertDatabaseHas('riwayat_status', ['permintaan_id' => $permintaan->id]);
});

it('operator tidak dapat menghapus permintaan yang sudah diverifikasi', function () {
    $pd = PerangkatDaerah::factory()->create();
    $operator = buatOperator($pd);
    $permintaan = buatPermintaan($operator, ['status' => StatusPermintaan::Diverifikasi]);

    $this->actingAs($operator)->delete(route('permintaan.destroy', $permintaan))->assertForbidden();
});

it('admin dan developer tidak dapat memakai route create operator', function () {
    $admin = User::factory()->admin()->create();
    $developer = User::factory()->developer()->create();

    $this->actingAs($admin)->get(route('permintaan.create'))->assertForbidden();
    $this->actingAs($developer)->get(route('permintaan.create'))->assertForbidden();
});
