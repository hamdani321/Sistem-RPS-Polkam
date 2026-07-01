<?php

namespace App\Http\Controllers;

use App\Models\MataKuliahModel;
use App\Models\ProdiModel;
use App\Models\RepositoryModel;
use Illuminate\Http\Request;

class WebController extends Controller
{
    public function rps_prodi($prodiId)
    {
        $dataRps = MataKuliahModel::with(['repositories' => function ($query) {
            // return $query->where("kategori", 'rps');
            // return $query->where(['kategori' => "rps", 'kategori' => "modul", 'status' => "Approve"]);
            return $query->where('kategori', 'rps')->orWhere('kategori', 'modul')->where('status', 'Approve');
        }])->where(['prodi_id' => $prodiId])->get();
        // return response()->json($dataRps);
        $mataKuliah = $dataRps->groupBy("semester");
        // return response()->json($mataKuliah);
        return view('web.kurikulum-rps', compact('mataKuliah'));
    }

    public function visi_misi_prodi($prodiId)
    {
        $prodi = ProdiModel::with(['visi', 'misi'])->where(['id' => $prodiId])->first();
        return view('web.visi-misi-prodi', compact('prodi'));
    }

    public function sejarah()
    {
        return view('web.sejarah');
    }

    public function kalender_akademik()
    {
        return view('web.kalender-akademik');
    }

    public function redirect_rps_tif()
    {
        $dataRps = MataKuliahModel::with(['repositories' => function ($query) {
            return $query->where("kategori", 'rps');
        }])->where(['prodi_id' => 3])->get();
        // return response()->json($dataRps);
        $mataKuliah = $dataRps->groupBy("semester");
        // return response()->json($mataKuliah);
        return view('web.kurikulum-rps', compact('mataKuliah'));
    }

    public function visi_misi()
    {
        return view('web.visi-misi');
    }
}
