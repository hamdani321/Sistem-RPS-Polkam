@extends('admin.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-head">
                <h3>Data Dosen</h3>
            </div>
            <div class="card-body">

                <a href="{{ url('admin/dosen/tambah') }}" class="btn btn-sm btn-primary">Tambah</a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('failed'))
                    <div class="alert alert-success">
                        {{ session('failed') }}
                    </div>
                @endif

                {{ $dataTable->table() }}

                {{-- <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>NIDN</th>
                            <th>NRP</th>
                            <th>Jenis Kelamin</th>
                            <th>Prodi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp
                        @foreach ($dosen as $item)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->nidn }}</td>
                                <td>{{ $item->nrp }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->prodi?->nama }}</td>
                                <td>
                                    <a class="btn btn-sm btn-primary"
                                        href="{{ url('/admin/dosen/edit') }}/{{ $item->id }}">Edit</a>

                                    <a class="btn btn-sm btn-danger"
                                        href="{{ url('/admin/dosen/hapus') }}/{{ $item->id }}">Hapus</a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $dosen->links() }} --}}

            </div>
        </div>
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
    @endpush
@endsection
