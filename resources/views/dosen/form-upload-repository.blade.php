@extends('dosen.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Dashboard</h3>
            </div>

            <div class="card-body">
                <form action="{{ url('dosen/upload-repository') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="mata_kuliah_id" value="{{ $mataKuliah->id }}">
                    <input type="hidden" name="prodi_id" value="{{ $mataKuliah->prodi_id }}">

                    <label for="" class="form-label">File RPS</label>
                    <input type="file" class="form-control mb-3" name="rps">

                    <label for="" class="form-label">File RP</label>
                    <input type="file" class="form-control mb-3" name="rp">

                    <label for="" class="form-label">File Modul</label>
                    <input type="file" class="form-control mb-3" name="modul">

                    {{-- <label for="" class="form-label">File Soal UTS</label>
                    <input type="file" class="form-control mb-3" name="uts"> --}}

                    <label for="" class="form-label">File Kontrak Perkuliahan</label>
                    <input type="file" class="form-control mb-3" name="kontrak_kuliah">


                    <button class="btn btn-sm btn-success">Simpan</button>
                </form>

            </div>
        </div>
    </div>
@endsection
