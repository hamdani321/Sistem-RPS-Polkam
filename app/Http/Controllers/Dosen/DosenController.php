<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\MataKuliahModel;
use App\Models\NotifikasiModel;
use App\Models\ProdiModel;
use App\Models\RepositoryModel;
use App\Models\SemesterModel;
use App\Models\User;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class DosenController extends Controller
{
    public function dashboard()
    {
        $dataMataKuliah = MataKuliahModel::with('semester', 'repositories')->where(['dosen_id' => session('dosen_id')])->get();
        // $rps = RepositoryModel::where(['mata_kuliah_id' => $dataMataKuliah->id, "kategori" => "RPS"])->first();
        // $sap = RepositoryModel::where(['mata_kuliah_id' => $dataMataKuliah->id, "kategori" => "SAP"])->first();
        // $modul = RepositoryModel::where(['mata_kuliah_id' => $dataMataKuliah->id, "kategori" => "Modul"])->first();
        // $soalUTS = RepositoryModel::where(['mata_kuliah_id' => $dataMataKuliah->id, "kategori" => "UTS"])->first();
        // return response()->json($dataMataKuliah);
        $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
        return view('dosen.dashboard', compact('dataMataKuliah', 'notifikasi'));
        // return view('dosen.dashboard', compact('dataMataKuliah', "rps", 'sap', 'modul', 'soalUTS'));
    }

    public function form_upload_repository($mataKuliahId)
    {
        $mataKuliah = MataKuliahModel::find($mataKuliahId);
        $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
        return view('dosen.form-upload-repository', compact('mataKuliah', 'notifikasi'));
    }

    public function form_edit_mata_kuliah($mataKuliahId)
    {
        $mataKuliah = MataKuliahModel::with(['repositories'])->where(['id' => $mataKuliahId])->get()->first();
        // return response()->json($mataKuliah);
        $semester =  SemesterModel::all();
        if ($mataKuliah) {
            $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
            return view('dosen.edit-matkul', compact('mataKuliah', 'semester', 'notifikasi'));
        }
        return redirect('/dosen/dashboard')->with('message', "Data tidak ditemukan");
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
                return redirect('/dosen/dashboard')->with("message", "Berhasil edit data!");
            }
        }
        return redirect('/dosen/dashboard')->with('message', "Data tidak ditemukan");
    }

    public function upload_repository(Request $request)
    {

        $mataKuliah = MataKuliahModel::with(['repositories'])->where(['id' => $request->post('mata_kuliah_id')])->first();

        $prodi = ProdiModel::with(['kaprodi' => function ($queryKaprodi) {
            return $queryKaprodi->with(['users']);
        }])->where(['id' => session('prodi_id')])->first();
        // return response()->json($prodi);
        // return response()->json($mataKuliah);
        $file = ['rps', 'sap', "modul", 'uts', 'kontrak_kuliah', 'rp'];
        $dataRepository = [];
        $dataToStore = [];
        $notifikasi = [];
        foreach ($file as $key => $value) {

            foreach ($mataKuliah->repositories as $key => $valueRepository) {
                if ($valueRepository['kategori'] == $value) {
                    continue;
                }
            }

            if ($request->hasFile($value)) {
                $resultStoreFile = $request->file($value)->store("/uploads");
                $dataRepository['mata_kuliah_id'] = $request->post('mata_kuliah_id');
                $dataRepository['prodi_id'] = $request->post('prodi_id');
                $dataRepository['path'] = $resultStoreFile;
                $dataRepository['status'] = "Review";
                $dataRepository['kategori'] = $value;
                $dataRepository['created_at'] = now();
                $dataRepository['updated_at'] = now();
                $dataToStore[] = $dataRepository;
                $notifikasi[] = [
                    'users_id' => $prodi->kaprodi->users->id,
                    "subjek" => "Upload $value",
                    "deskripsi" => "Dosen " . session('username') . " sudah upload file $value",
                    "status" => "Unread",
                    'created_at' => now('Asia/Jakarta'),
                    'updated_at' => now('Asia/Jakarta')
                ];
            }
        }

        // return response()->json($dataToStore);

        $resultStoreData = RepositoryModel::insert($dataToStore);

        if ($resultStoreData) {

            $dataUsers = User::where(['users.role_id' => 1, "dosen.prodi_id" => session('prodi_id')])->join("dosen", "users.email", '=', "dosen.email")->first();

            NotifikasiModel::insert($notifikasi);
            return redirect('/dosen/dashboard')->with("message", "Berhasil upload repository");
        }

        return back()->with("error-message", "Gagal simpan repository!");
        // return response()->json($dataToStore);
    }

    public function perangkat_mengajar()
    {
        $notifikasi = NotifikasiModel::where(['users_id' => session('id')])->get();
        $dataMataKuliah = MataKuliahModel::with('semester', 'repositories')->where(['dosen_id' => session('dosen_id')])->get();

        return view('dosen.perangkat-mengajar', compact('notifikasi', 'dataMataKuliah'));
    }

    public function profile()
    {
        return view('dosen.profile');
    }

    public function form_tambah_mata_kuliah()
    {
        $notifikasi = NotifikasiModel::all();
        $semester = SemesterModel::all();
        return view('dosen.form-mata-kuliah', compact('semester', 'notifikasi'));
    }
    public function tambah_mata_kuliah(Request $request)
    {
        $dataMataKuliah = $request->except('_token');
        $dataMataKuliah['prodi_id'] = session('prodi_id');
        $dataMataKuliah['dosen_id'] = session('dosen_id');
        $dataMataKuliah['semester'] = $request->post('semester_id') % 2 == 0 ? "Genap" : "Ganjil";
        // $dataMataKuliah['kode'] = strtoupper(Str::random(6));
        $result = MataKuliahModel::create($dataMataKuliah);

        if ($result) {
            return redirect('/dosen/dashboard')->with("message", "Berhasil simpan mata kuliah!");
        }

        return back()->with("message", "Gagal simpan data!");
    }
}
