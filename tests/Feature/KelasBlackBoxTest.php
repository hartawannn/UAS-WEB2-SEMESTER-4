<?php

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view kelas management page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.kelas.index'))
        ->assertStatus(200)
        ->assertSee('Manajemen Data Kelas')
        ->assertSee('Tambah Kelas');
});

test('admin can create kelas with valid data', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $guru = Guru::create([
        'user_id' => User::factory()->create(['role' => 'guru'])->id,
        'nidn' => '1234567890',
        'nama' => 'Budi Santoso',
        'mata_pelajaran_utama' => 'Matematika',
        'no_hp' => '081234567890',
        'alamat' => 'Bandung',
    ]);

    $response = $this->actingAs($admin)
        ->post(route('admin.kelas.store'), [
            'nama_kelas' => 'XII IPA 1',
            'wali_kelas_id' => $guru->id,
            'tingkat' => 'XII',
            'jurusan' => 'IPA',
        ]);

    $response->assertRedirect(route('admin.kelas.index'));
    $response->assertSessionHas('success', 'Data kelas berhasil ditambahkan!');
    $this->assertDatabaseHas('kelas', [
        'nama_kelas' => 'XII IPA 1',
        'wali_kelas_id' => $guru->id,
    ]);
});

test('admin cannot create kelas without required fields', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)
        ->from(route('admin.kelas.create'))
        ->post(route('admin.kelas.store'), [
            'nama_kelas' => '',
            'wali_kelas_id' => '',
            'tingkat' => '',
            'jurusan' => '',
        ]);

    $response->assertSessionHasErrors(['nama_kelas', 'wali_kelas_id', 'tingkat']);
    $response->assertRedirect();
    $this->assertDatabaseCount('kelas', 0);
});
