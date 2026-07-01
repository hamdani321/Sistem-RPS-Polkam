<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\DosenDataTable;
use App\Http\Controllers\Controller;
use App\Models\DosenModel;
use App\Models\NotifikasiModel;
use App\Models\ProdiModel;
use App\Models\RoleModel;
use App\Models\User;
use App\Models\UsersRoleModel;
use Illuminate\Http\Request;
use Monolog\Handler\RedisHandler;

class AdminController extends Controller
{
    public function dashboard()
    {
        $userLogin = User::where(['status' => "LOGIN"])->get();
        return view('admin.dashboard', compact('userLogin'));
    }

    public function ganti_kaprodi(Request $request)
    {
        $dosenId = $request->post('dosen_id');
        $prodiId = $request->post('prodi_id');
        $prodi = ProdiModel::find($prodiId);

        if ($prodi) {
            $prodi->dosen_id = $dosenId;

            $role = UsersRoleModel::where(['user_id' => $request->post('user_id'), 'role_id' => 2])->get()->first();
            
            $userRole = UsersRoleModel::where(['user_id' => $request->post('kaprodi'), 'role_id' => 2])->get()->first();

            $dosen = DosenModel::with(['users'])->where(['id' => $request->post('dosen_id')])->get()->first();
            

            if ($userRole){
                $userRole->delete();
            }

            if (!$role) {
            UsersRoleModel::create([
                'user_id' => $dosen->users->id, //$request->post('dosen_id'),
                'role_id' => 2,
            ]);


            }else {
                $role->user_id = $request->post('dosen_id');
                $role->save();
            }

            $prodi->save();
            return redirect('/admin/prodi')->with('success', 'Kaprodi Berhasil Diganti!');
        }
        return back()->with('failed', "Gagal ganti kaprodi!");
    }
    public function dosen(DosenDataTable $dataTable)
    {
        // $notifikasi = NotifikasiModel::where('users_id', session('id'))->get();
        // $dosen = DosenModel::paginate(15);
        return $dataTable->render('admin.dosen');
        // return view('admin.dosen', compact('dosen'));
    }

    public function form_tambah_dosen()
    {
        $prodi = ProdiModel::lazy();
        // return response()->json(DosenModel::with(['prodi'])->get());
        return view('admin.tambah-dosen', compact('prodi'));
    }

    public function form_edit_dosen($dosenId)
    {
        $dosen = DosenModel::find($dosenId);
        $prodi = ProdiModel::lazy();
        return view('admin.edit-dosen', compact('dosen', 'prodi'));
    }

    public function edit_dosen(Request $request)
    {

        // return response()->json($request->post());
        $dataValid = $request->validate([
            'dosen_id' => ['required'],
            'password' => ['confirmed'],
            'nama' => ['required'],
            'email' => ['required', 'email:dns'],
            'nidn' => ['numeric'],
            'nrp' => ['required', 'numeric'],
            'jenis_kelamin' => ['required', 'not_in:Pilih'],
            'prodi_id' => ['required', 'not_in:Pilih']
        ]);

        $dosen = DosenModel::find($dataValid['dosen_id']);
        // fenty@poltek-kampar.ac.id
        if ($dosen) {
            $dosen->nama = $dataValid['nama'];
            $dosen->email = $dataValid['email'];
            $dosen->nidn = $dataValid['nidn'];
            $dosen->nrp = $dataValid['nrp'];
            $dosen->jenis_kelamin = $dataValid['jenis_kelamin'];
            $dosen->prodi_id = $dataValid['prodi_id'];

            if ($request->has('password')) {
                User::whereEmail($dataValid['email'])->update(['password' =>  bcrypt($request->post('password'))]);
            }

            $dosen->save();

            return redirect('/admin/dosen')->with('success', "Berhasil edit data dosen $dosen->nama");
        }
        return back()->with('failed', 'Data dosen tidak ditemukan!');
    }

    public function delete_dosen($dosenId)
    {
        $dosen = DosenModel::find($dosenId);
        if ($dosen) {
            $dosen->delete();
            return redirect('admin/dosen')->with('success', "Berhasil hapus dosen!");
        }

        return back()->with("failed", "Gagal hapus dosen!");
    }

    public function tambah_dosen(Request $request)
    {

        $datavalid = collect($request->validate([
            'password' => ['required', 'confirmed'],
            'nama' => ['required'],
            'email' => ['required', 'email:dns'],
            'nidn' => ['numeric'],
            'nrp' => ['required', 'numeric'],
            'jenis_kelamin' => ['required', 'not_in:Pilih'],
            'prodi_id' => ['required', 'not_in:Pilih']
        ]));

        // return response()->json($datavalid);
        $dosen = DosenModel::create($datavalid->except(['password'])->toArray());
        // return response()->json($dosen);
        if ($dosen) {

            $dataUser = ['email' => $datavalid['email'], 'username' => $datavalid['nama'], 'password' => bcrypt($datavalid['password'])];
            $user = User::create($dataUser);
            UsersRoleModel::create(['user_id' =>  $user->id, 'role_id' => 3]);


            return redirect('admin/dosen')->with('success', 'Berhasil tambah dosen!');
        }
        return redirect('/admin/dosen')->with('failed', 'Gagal tambah dosen!');
    }

    public function prodi()
    {
        $prodi = ProdiModel::with(['kaprodi'])->lazy();

        $dosen = DosenModel::lazy();

        return view('admin.prodi', compact('prodi', 'dosen'));
    }
}
