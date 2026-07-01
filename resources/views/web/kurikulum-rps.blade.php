@extends('web.index2')

@section('content')
    <section>
        <div class="container-fluid">
            <h3 class="text-center">Rencana Pembelajaran Semester</h3>

            <div class="row">
                <h4>Rencana Pembelajaran Semester</h4>
                <div class="col-12">

                    <div class="table-wrapper">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th colspan="11">Semester Ganjil</th>
                                </tr>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th>SMT</th>
                                    <th>Sifat</th>
                                    <th>SKS T</th>
                                    <th>SKS P</th>
                                    <th>Link Modul</th>
                                    <th>Link RPS</th>
                                    <th>Kontrak Perkuliahan</th>
                                    <th>Download</th>
                                </tr>
                            </thead>

                            <tbody>

                                @isset($mataKuliah['Ganjil'])
                                    @php
                                        $nomorList = 1;
                                    @endphp

                                    @foreach ($mataKuliah['Ganjil'] as $item)
                                        <tr>
                                            <td>{{ $nomorList++ }}</td>
                                            <td>{{ $item->kode }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->semester_id }}</td>
                                            <td>{{ $item->sifat }}</td>
                                            <td>{{ $item->sks_teori }}</td>
                                            <td>{{ $item->sks_praktek }}</td>
                                            <td>
                                                @if ($item->repositories->count() > 0)
                                                    @if ($item->repositories->where('kategori', 'modul')->first())
                                                        <a target="_blank"
                                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'modul')->first()->path }}">{{ $item->kode }}</a>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->repositories->count() > 0)
                                                    @if ($item->repositories->where('kategori', 'rps')->first())
                                                        <a href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}"
                                                            download="">{{ $item->kode }}</a>
                                                    @endif
                                                @endif

                                            </td>
                                            <td>
                                                @if ($item->repositories->count() > 0)
                                                    @if ($item->repositories->where('kategori', 'kontrak_kuliah')->first())
                                                        <a
                                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'kontrak_kuliah')->first()->path }}">{{ $item->kode }}</a>
                                                    @endif
                                                @endif
                                            </td>

                                            <td>
                                                @if ($item->repositories->count() > 0)
                                                    @if ($item->repositories->where('kategori', 'modul')->first())
                                                        <a href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'modul')->first()->path }}"
                                                            download>Download
                                                            Modul</a>
                                                    @endif
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach
                                @endisset
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-12">

                    <div class="table-wrapper">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th colspan="11">Semester Genap</th>

                                </tr>

                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th>SMT</th>
                                    <th>Sifat</th>
                                    <th>SKS T</th>
                                    <th>SKS P</th>
                                    <th>Link Modul</th>
                                    <th>Link RPS</th>
                                    <th>Kontrak Perkuliahan</th>
                                    <th>Download</th>
                                </tr>
                            </thead>

                            <tbody>

                                @isset($mataKuliah['Genap'])
                                    @php
                                        $nomor = 1;
                                    @endphp
                                    @foreach ($mataKuliah['Genap'] as $item)
                                        <tr>
                                            <td>{{ $nomor++ }}</td>
                                            <td>{{ $item->kode }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->semester_id }}</td>
                                            <td>{{ $item->sifat }}</td>
                                            <td>{{ $item->sks_teori }}</td>
                                            <td>{{ $item->sks_praktek }}</td>
                                            <td>
                                                @if ($item->repositories->count() > 0)
                                                    @if ($item->repositories->where('kategori', 'modul')->first())
                                                        <a
                                                            href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'modul')->first()->path }}">{{ $item->kode }}</a>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>

                                                @if ($item->repositories->where('kategori', 'rps')->first())
                                                    <a
                                                        href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'rps')->first()->path }}">{{ $item->kode }}</a>
                                                @endif


                                            </td>

                                            <td>

                                                @if ($item->repositories->where('kategori', 'kontrak_kuliah')->first())
                                                    <a href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'kontrak_kuliah')->first()->path }}"
                                                        download>Download</a>
                                                @endif


                                            </td>

                                            <td>

                                                @if ($item->repositories->where('kategori', 'modul')->first())
                                                    <a href="{{ asset('/storage') }}/{{ $item->repositories->where('kategori', 'modul')->first()->path }}"
                                                        download>Download Modul</a>
                                                @endif


                                            </td>
                                        </tr>
                                    @endforeach
                                @endisset

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
