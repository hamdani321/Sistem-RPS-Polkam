@extends('admin.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-head">
                <h3>Data Kaprodi</h3>
            </div>
            <div class="card-body">

                <table class="table table-hovered table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kaprodi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp
                        @foreach ($prodi as $item)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kaprodi?->nama }}</td>
                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modal-{{ $item->id }}">
                                        Ganti Kaprodi
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="modal-{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ url('/admin/prodi/ganti-kaprodi') }}" method="POST">


                                                    @csrf

                                                    <input type="hidden" name="prodi_id" value="{{ $item->id }}">

                                                    <input type="hidden" name="kaprodi" value="{{$item->dosen_id}}" id="">

                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Ganti Kaprodi
                                                            {{ $item->nama }}</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">

                                                        <select name="dosen_id" class="form-select" id="">
                                                            <option>Pilih Prodi</option>
                                                            @foreach ($dosen->where('prodi_id', $item->id) as $itemDosen)
                                                                <option value="{{ $itemDosen->id }}">{{ $itemDosen->nama }}
                                                                </option>
                                                            @endforeach
                                                        </select>


                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection
