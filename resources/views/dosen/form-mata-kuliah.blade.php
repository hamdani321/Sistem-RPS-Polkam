@extends('dosen.layout')

@section('content')
    <div class="row">
        <div class="card">

            <div class="card-header">
                <h3>Dashboard</h3>
            </div>

            <div class="card-body">
                <form action="{{ url('dosen/tambah-mata-kuliah') }}" method="POST">

                    @csrf

                    <label for="" class="form-label">Nama Mata Kuliah</label>
                    <input type="text" class="form-control mb-3" name="nama">

                    <label for="" class="form-label">Kode Mata Kuliah</label>
                    <input type="text" class="form-control mb-3" name="kode">

                    <label for="" class="form-label">Semester</label>
                    <select name="semester_id" class="form-select mb-3" id="">
                        <option>Pilih</option>

                        @foreach ($semester as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach

                    </select>

                    <label for="" class="form-label">SKS Teori</label>
                    <input type="number" class="form-control mb-3" name="sks_teori">

                    <label for="" class="form-label">SKS Praktek</label>
                    <input type="number" class="form-control mb-3" name="sks_praktek">

                    <label for="" class="form-label">Sifat</label>
                    <select name="sifat" class="form-select mb-3" id="">
                        <option>Pilih</option>
                        <option value="Wajib">Wajib</option>
                        <option value="Tidak Wajib">Tidak Wajib</option>
                    </select>


                    <button class="btn btn-sm btn-success">Simpan</button>
                </form>

            </div>
        </div>
    </div>
@endsection
