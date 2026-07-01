<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\MataKuliahModel;
use App\Models\NotifikasiModel;
use App\Models\ProdiModel;
use App\Models\RepositoryModel;
use App\Models\SemesterModel;
use App\Models\User;
use Illuminate\Http\Request;

class KaprodiController extends Controller
{
    public function dashboard()
    {
        // $dataUsers = User::where(['users.role_id' => 1, "dosen.prodi_id" => session('prodi_id')])->join("dosen", "users.id", '=', "dosen.users_id")->first();

        $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
        $mataKuliah = MataKuliahModel::with(["dosen", 'repositories:id,mata_kuliah_id,path,kategori,status'])->where('prodi_id', session('prodi_id'))->get();

        // return response()->json($mataKuliah);
        return view('kaprodi.dashboard', compact('mataKuliah', 'notifikasi'));
    }

    public function perangkat_mengajar()
    {
        $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
        $mataKuliah = MataKuliahModel::with(["dosen", 'repositories:id,mata_kuliah_id,path,kategori,status'])->where('prodi_id', session('prodi_id'))->get();

        return view('kaprodi.perangkat-mengajar', compact('notifikasi', 'mataKuliah'));
    }

    public function repositories()
    {
        return view('kaprodi.repositories');
    }

    public function approve_repo($repoId)
    {

        $repo = RepositoryModel::with(['mata_kuliah' => function ($queryMataKuliah) {
            return $queryMataKuliah->with(['dosen' => function ($queryDosen) {
                return $queryDosen->with(['users']);
            }]);
        }])->where('id', $repoId)->get()->first();
        // return response()->json($repo);
        if ($repo) {
            $repo->status = "Approve";

            $repo->save();

            NotifikasiModel::create([
                'users_id' => $repo->mata_kuliah->dosen->users->id,
                "subjek" => "Approve " . $repo->kategori,
                "deskripsi" => "Kaprodi sudah memverifikasi file " . $repo->kategori,
                "status" => "Unread",
                'created_at' => now('Asia/Jakarta'),
                'updated_at' => now('Asia/Jakarta')
            ]);

            return redirect("/kaprodi/mata-kuliah/detail/" . $repo->mata_kuliah_id)->with("message", "Berhasil approve repositori");
        }

        return back()->with("failed", "Data tidak ditemukan!");
    }

    public function reject_repo(Request $request)
    {


        // return response()->json($request->post());

        $request->validate(['message' => ['required']]);
        $repo = RepositoryModel::with(['mata_kuliah' => function ($queryMataKuliah) {
            return $queryMataKuliah->with(['dosen' => function ($queryDosen) {
                return $queryDosen->with(['users']);
            }]);
        }])->where('id', $request->post('repositori_id'))->get()->first();
        // return response()->json($repo);
        if ($repo) {
            $repo->status = "Reject";
            $repo->message = $request->post('message');

            $repo->save();

            NotifikasiModel::create([
                'users_id' => $repo->mata_kuliah->dosen->users->id,
                "subjek" => "Reject " . $repo->kategori,
                "deskripsi" => "Silahkan upload ulang file $repo->kategori yang baru!\n Note : " . $request->post('message'),
                "status" => "Unread",
                'created_at' => now('Asia/Jakarta'),
                'updated_at' => now('Asia/Jakarta')
            ]);

            return redirect("/kaprodi/mata-kuliah/detail/" . $repo->mata_kuliah_id)->with("message", "Berhasil reject repositori");
        }

        return back()->with("failed", "Data tidak ditemukan!");
    }

    function detail_mata_kuliah($mataKuliahId)
    {
        $mataKuliah = MataKuliahModel::with(['repositories'])->where(['id' => $mataKuliahId])->get()->first();
        // return response()->json($mataKuliah);
        $semester = SemesterModel::all();
        $notifikasi = NotifikasiModel::where(['users_id' => session('id')])->get();
        return view('kaprodi.detail-mata-kuliah', compact('mataKuliah', 'semester', 'notifikasi'));
    }

    public function profile()
    {
        return view('kaprodi.profile');
    }

    public function form_edit_mata_kuliah($mataKuliahId)
    {
        $mataKuliah = MataKuliahModel::with(['repositories'])->where(['id' => $mataKuliahId])->get()->first();
        // return response()->json($mataKuliah);
        $semester =  SemesterModel::all();
        if ($mataKuliah) {
            $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
            return view('kaprodi.edit-matkul', compact('mataKuliah', 'semester', 'notifikasi'));
        }
        return redirect('/kaprodi/dashboard')->with('message', "Data tidak ditemukan");
    }

    public function edit_mata_kuliah(Request $request)
    {

        $request->validate([
            'semester_id' => ['required', 'not_in:Pilih'],
            "rps" => ['mimes:pdf'],
            "sap" => ['mimes:pdf'],
            "modul" => ['mimes:pdf'],
            "uts" => ['mimes:pdf']
        ]);
        $files = ['rps', "sap", 'modul', 'uts'];

        $mataKuliah = MataKuliahModel::find($request->post('id'));

        if ($mataKuliah) {
            $mataKuliah->nama = $request->post('nama');
            $mataKuliah->sks_teori = $request->post('sks_teori');
            $mataKuliah->sks_praktek = $request->post('sks_praktek');
            $mataKuliah->sifat = $request->post('sifat');
            $mataKuliah->semester_id = $request->post('semester_id');

            if ($mataKuliah->save()) {

                foreach ($files as $key => $value) {
                    if ($request->hasFile($value)) {
                        RepositoryModel::where(['mata_kuliah_id' => $mataKuliah->id, "kategori" => $value])->update(['path' => $request->file($value)->store("/uploads")]);
                    }
                }

                return redirect('/kaprodi/dashboard')->with("message", "Berhasil edit data!");
            }
        }
        return redirect('/kaprodi/dashboard')->with('message', "Data tidak ditemukan");
    }
}
