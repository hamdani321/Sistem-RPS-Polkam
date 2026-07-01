@extends('admin.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-6">

                <div class="card card-form shadow-lg">

                    <div class="form-header text-center">
                        <h4>Form Input Data Dosen</h4>
                        <small>Silakan isi data dengan benar</small>
                    </div>

                    <div class="card-body p-4">

                        <form action="{{ url('/admin/dosen/edit') }}" method="POST">

                            @csrf


                            <input type="hidden" name="dosen_id" value="{{ $dosen->id }}">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" value="{{ $dosen->nama }}"
                                    class="form-control @error('nama')
                                    is-invalid
                                @enderror"
                                    placeholder="Masukkan Nama">
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" name="email" value="{{ $dosen->email }}"
                                    class="form-control @error('email')
                                    is-invalid
                                @enderror"
                                    placeholder="Masukkan Email">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label class="form-label fw-bold">NIDN</label>
                                <input type="number" name="nidn" value="{{ $dosen->nidn }}"
                                    class="form-control @error('nidn')
                                    is-invalid
                                @enderror"
                                    placeholder="Masukkan NIDN">
                                @error('nidn')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">NRP</label>
                                <input type="number" name="nrp" value="{{ $dosen->nrp }}"
                                    class="form-control @error('nrp')
                                    is-invalid
                                @enderror"
                                    placeholder="Masukkan NRP">
                                @error('nrp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="mb-4">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin')
                                    is-invalid
                                @enderror">
                                    <option>Pilih</option>
                                    <option value="L" @selected($dosen->jenis_kelamin == 'L')>Laki-laki</option>
                                    <option value="P" @selected($dosen->jenis_kelamin == 'P')>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" value="{{ old('password') }}"
                                    class="form-control @error('password')
                                    is-invalid
                                @enderror"
                                    placeholder="Password">
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation"
                                    value="{{ old('password_confirmation') }}"
                                    class="form-control @error('password_confirmation')
                                    is-invalid
                                @enderror"
                                    placeholder="Konfirmasi Password">
                                @error('password_confirmation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Program Studi</label>
                                <select name="prodi_id"
                                    class="form-select @error('prodi_id')
                                    is-invalid
                                @enderror">
                                    <option>Pilih</option>
                                    @foreach ($prodi as $item)
                                        <option value="{{ $item->id }}" @selected($item->id == $dosen->prodi_id)>
                                            {{ $item->nama }}</option>
                                    @endforeach
                                </select>
                                @error('prodi_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-submit">
                                    Simpan Data
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
