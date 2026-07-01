<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\DosenController;
use App\Http\Controllers\Kaprodi\KaprodiController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('web.hero');
});

// Route::get('/', [WebController::class, "redirect_rps_tif"]);

Route::get('/login', [AuthController::class, "login"]);
Route::post("/auth", [AuthController::class, "auth"]);
Route::post('/auth/role', [AuthController::class, 'role']);
Route::get('/logout', [AuthController::class, "logout"]);
Route::get('/role-akses', [AuthController::class, "role_akses"]);

Route::get('/dosen/dashboard', [DosenController::class, "dashboard"]);
Route::get('/dosen/perangkat-mengajar', [DosenController::class, "perangkat_mengajar"]);
Route::get("/dosen/profile", [DosenController::class, "profile"]);
Route::get('/dosen/form-tambah-mata-kuliah', [DosenController::class, "form_tambah_mata_kuliah"]);
Route::post('/dosen/tambah-mata-kuliah', [DosenController::class, "tambah_mata_kuliah"]);
Route::get('/dosen/upload-repository/{matakuliahId}', [DosenController::class, "form_upload_repository"]);
Route::post('/dosen/upload-repository', [DosenController::class, "upload_repository"]);
Route::get('/dosen/mata-kuliah/edit/{mataKuliahId}', [DosenController::class, "form_edit_mata_kuliah"]);
Route::post('/dosen/edit-mata-kuliah', [DosenController::class, "edit_mata_kuliah"]);

Route::get('/kaprodi/dashboard', [KaprodiController::class, "dashboard"]);
Route::get('/kaprodi/repositories', [KaprodiController::class, "repositories"]);
Route::get('/kaprodi/perangkat-mengajar', [KaprodiController::class, "perangkat_mengajar"]);
Route::get('/kaprodi/profile', [KaprodiController::class, "profile"]);
Route::get('/kaprodi/mata-kuliah/edit/{mataKuliahId}', [KaprodiController::class, "form_edit_mata_kuliah"]);
Route::post('/kaprodi/edit-mata-kuliah', [KaprodiController::class, "edit_mata_kuliah"]);
Route::get('/kaprodi/mata-kuliah/detail/{mataKuliahId}', [KaprodiController::class, "detail_mata_kuliah"]);

Route::get('/kaprodi/mata-kuliah/approve-repo/{repoId}', [KaprodiController::class, "approve_repo"]);
Route::post('/kaprodi/mata-kuliah/reject-repo', [KaprodiController::class, "reject_repo"]);

Route::get('/akademik/rps/prodi/{prodiId}', [WebController::class, "rps_prodi"]);
Route::get('/akademik/visi-misi/prodi/{prodiId}', [WebController::class, "visi_misi_prodi"]);
Route::get('/akademik/kalender-akademik', [WebController::class, "kalender_akademik"]);

Route::get('/admin/dashboard', [AdminController::class, "dashboard"]);
Route::get('/admin/dosen', [AdminController::class, 'dosen']);
Route::get('/admin/dosen/tambah', [AdminController::class, 'form_tambah_dosen']);
Route::post('/admin/dosen/tambah', [AdminController::class, 'tambah_dosen']);
Route::post('/admin/dosen/edit', [AdminController::class, 'edit_dosen']);
Route::get('/admin/dosen/hapus/{dosenId}', [AdminController::class, 'delete_dosen']);
Route::get('/admin/dosen/edit/{dosenId}', [AdminController::class, 'form_edit_dosen']);

Route::get('/admin/prodi', [AdminController::class, 'prodi']);
Route::post('/admin/prodi/ganti-kaprodi', [AdminController::class, 'ganti_kaprodi']);

Route::get('/profile/visi-misi', [WebController::class, "visi_misi"]);
Route::get('/profile/sejarah', [WebController::class, "sejarah"]);
