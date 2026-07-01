@extends('kaprodi.layout')

@section('content')
    <div class="row">
        <div class="card">

            <div class="card-header">
                <h3>Repository Perangkat Mengajar</h3>
            </div>

            <div class="card-body">


                <h3 class="mt-4">Daftar Perangkat Mengajar</h3>

                <table class="table table-bodered table-hovered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Kuliah</th>
                            <th>Kode Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Semester</th>
                            <th>RPS</th>
                            {{-- <th>SAP</th> --}}
                            <th>Modul</th>
                            <th>Kontrak Kuliah</th>
                            <th>RP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $nomor = 1;
                        @endphp

                        @foreach ($mataKuliah as $item)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->dosen->nama }}</td>
                                <td>{{ $item->semester_id }}</td>
                                <td>
                                    @if ($item->repositories->where('kategori', 'rps')->count() > 0)
                                        <a
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}">
                                            @switch($item->repositories->where('kategori', 'rps')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-primary">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File Ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah diverifikasi</span>
                                                @break
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-primary">Belum upload</span>
                                    @endif


                                </td>

                                <td>
                                    @if ($item->repositories->where('kategori', 'modul')->count() > 0)
                                        <a
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'modul')->first()->path }}">
                                            @switch($item->repositories->where('kategori', 'modul')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-primary">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File Ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah diverifikasi</span>
                                                @break
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-primary">Belum upload</span>
                                    @endif
                                </td>


                                <td>
                                    @if ($item->repositories->where('kategori', 'kontrak_kuliah')->count() > 0)
                                        <a
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'kontrak_kuliah')->first()->path }}">
                                            @switch($item->repositories->where('kategori',
                                                'kontrak_kuliah')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-primary">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File Ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah diverifikasi</span>
                                                @break
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-primary">Belum upload</span>
                                    @endif
                                </td>


                                <td>
                                    @if ($item->repositories->where('kategori', 'rp')->count() > 0)
                                        <a
                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rp')->first()->path }}">
                                            @switch($item->repositories->where('kategori', 'rp')->first()->status)
                                                @case('Review')
                                                    <span class="badge bg-primary">Menunggu Verifikasi</span>
                                                @break

                                                @case('Reject')
                                                    <span class="badge bg-danger">File Ditolak</span>
                                                @break

                                                @case('Approve')
                                                    <span class="badge bg-success">Sudah diverifikasi</span>
                                                @break
                                            @endswitch
                                        </a>
                                    @else
                                        <span class="badge bg-primary">Belum upload</span>
                                    @endif
                                </td>

                                <td>


                                    <a href="{{ url('/kaprodi/mata-kuliah/edit') }}/{{ $item->id }}"
                                        class="btn btn-sm btn-info">Edit</a>
                                    <a href="{{ url('/kaprodi/mata-kuliah/detail') }}/{{ $item->id }}"
                                        class="btn btn-sm btn-success">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                        {{-- <tr>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                            <td>1</td>
                        </tr> --}}
                    </tbody>
                </table>


            </div>

        </div>
    </div>
@endsection
