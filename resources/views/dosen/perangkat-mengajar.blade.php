@extends('dosen.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Perangkat Mengajar</h3>
            </div>

            <div class="card-body">

                <a href="{{ url('/dosen/form-tambah-mata-kuliah') }}" class="btn btn-sm btn-primary mb-3">Tambah</a>
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
                <table class="table table-bodered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Kuliah</th>
                            <th>Kode Mata Kuliah</th>
                            <th>Semester</th>
                            <th>RPS</th>
                            {{-- <th>SAP</th> --}}
                            <th>Modul</th>
                            <th>Kontrak Kuliah</th>
                            <th>RP</th>
                            <th>Sifat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $nomor = 1;
                        @endphp

                        @foreach ($dataMataKuliah as $item)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->semester_id }}</td>
                                <td>
                                    @if ($item->repositories->where('kategori', 'rps')->count() > 0)
                                        <a target="_blank"
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}">


                                            @switch($item->repositories->where('kategori',
                                                'rps')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-info">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah Diverifikasi</span>
                                                @break

                                                @default
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Belum Upload</span>
                                    @endif

                                </td>

                                <td>

                                    @if ($item->repositories->where('kategori', 'modul')->count() > 0)
                                        <a target="_blank"
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}">


                                            @switch($item->repositories->where('kategori',
                                                'modul')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-info">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah Diverifikasi</span>
                                                @break

                                                @default
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Belum Upload</span>
                                    @endif
                                </td>

                                <td>

                                    @if ($item->repositories->where('kategori', 'kontrak_kuliah')->count() > 0)
                                        <a target="_blank"
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}">


                                            @switch($item->repositories->where('kategori',
                                                'kontrak_kuliah')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-info">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah Diverifikasi</span>
                                                @break

                                                @default
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Belum Upload</span>
                                    @endif

                                </td>


                                <td>

                                    @if ($item->repositories->where('kategori', 'rp')->count() > 0)
                                        <a target="_blank"
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rp')->first()->path }}">


                                            @switch($item->repositories->where('kategori',
                                                'rp')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-info">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah Diverifikasi</span>
                                                @break

                                                @default
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Belum Upload</span>
                                    @endif

                                </td>


                                <td>{{ $item->sifat }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ url('/dosen/upload-repository') }}/{{ $item->id }}">Upload</a>
                                    <a href="{{ url('/dosen/mata-kuliah/edit') }}/{{ $item->id }}"
                                        class="btn btn-sm btn-info">Edit</a>
                                </td>
                            </tr>
                            {{-- <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->semester_id }}</td>
                                <td>Data</td>
                                <td>check</td>
                                <td>check</td>
                                <td>Data</td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ url('/dosen/upload-repository') }}/{{ $item->id }}">Upload</a>
                                </td>
                            </tr> --}}
                        @endforeach



                    </tbody>

                </table>

            </div>
        </div>
    </div>
@endsection
