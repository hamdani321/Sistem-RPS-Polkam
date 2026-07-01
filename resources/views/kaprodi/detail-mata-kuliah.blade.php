@extends('kaprodi.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Detail Mata Kuliah</h3>
            </div>

            <div class="card-body">

                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                <form action="{{ url('kaprodi/edit-mata-kuliah') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id" value="{{ $mataKuliah->id }}">
                    <table class="table table-striped table-bordered">
                        <tr>
                            <td>Nama</td>
                            <td><input type="text" name="nama" class="form-control" value="{{ $mataKuliah->nama }}">
                            </td>
                        </tr>
                        <tr>
                            <td>Kode Mata Kuliah</td>
                            <td><input type="text" name="kode" class="form-control" value="{{ $mataKuliah->kode }}">
                            </td>
                        </tr>
                        <tr>
                            <td>SKS Teori</td>
                            <td><input type="text" name="sks_teori" class="form-control"
                                    value="{{ $mataKuliah->sks_teori }}"></td>
                        </tr>
                        <tr>
                            <td>SKS Praktek</td>
                            <td><input type="text" name="sks_praktek" class="form-control"
                                    value="{{ $mataKuliah->sks_praktek }}"></td>
                        </tr>
                        <tr>
                            <td>Sifat</td>
                            <td><input type="text" name="sifat" class="form-control" value="{{ $mataKuliah->sifat }}">
                            </td>
                        </tr>

                        <tr>
                            <td>Semester</td>
                            <td>
                                <select name="semester_id" class="form-select" id="">
                                    <option>Pilih</option>
                                    @foreach ($semester as $item)
                                        <option value="{{ $item->id }}" @selected($item->id === $mataKuliah->semester_id)>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>



                    </table>


                    {{-- <input type="hidden" name="mata_kuliah_id" value="{{ $mataKuliah->id }}">
                    <input type="hidden" name="prodi_id" value="{{ $mataKuliah->prodi_id }}">

                    <label for="" class="form-label">File RPS</label>
                    <input type="file" class="form-control mb-3" name="rps">

                    <label for="" class="form-label">File SAP</label>
                    <input type="file" class="form-control mb-3" name="sap">

                    <label for="" class="form-label">File Modul</label>
                    <input type="file" class="form-control mb-3" name="modul">

                    <label for="" class="form-label">File Soal UTS</label>
                    <input type="file" class="form-control mb-3" name="uts"> --}}


                    {{-- <button class="btn btn-sm btn-success">Simpan</button> --}}
                </form>

                <table class="table table-striped table-bordered">
                    @foreach ($mataKuliah->repositories as $item)
                        <tr>
                            <td>{{ $item->kategori }}</td>
                            <td>

                                <button type="button" data-bs-toggle="modal" data-bs-target="#file{{ $item->id }}"
                                    class="btn btn-sm btn-primary">Lihat File</button>


                                <a class="btn btn-sm btn-success"
                                    href="{{ url('/kaprodi/mata-kuliah/approve-repo') }}/{{ $item->id }}">Approve</a>


                                <button type="button" data-bs-toggle="modal"
                                    data-bs-target="#modal-reject{{ $item->id }}"
                                    class="btn btn-sm btn-danger">Reject</button>

                                <!-- Modal -->
                                <div class="modal modal-xl fade" id="modal-reject{{ $item->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ url('/kaprodi/mata-kuliah/reject-repo') }}" method="POST">

                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Reject File
                                                        {{ strtoupper($item->kategori) }}</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @csrf

                                                    <input type="hidden" name="repositori_id" value="{{ $item->id }}">

                                                    <textarea name="message" class="form-control" id="" cols="30" rows="10" placeholder="message"></textarea>

                                                    <button type="submit"
                                                        class="btn btn-sm btn-primary mt-2">Simpan</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>


                                <!-- Modal -->
                                <div class="modal modal-xl fade" id="file{{ $item->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">File
                                                    {{ strtoupper($item->kategori) }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe class="w-100" height="700"
                                                    src="{{ asset('storage') }}/{{ $item->path }}"
                                                    frameborder="0"></iframe>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </td>

                        </tr>
                    @endforeach
                </table>

            </div>
        </div>
    </div>
@endsection
