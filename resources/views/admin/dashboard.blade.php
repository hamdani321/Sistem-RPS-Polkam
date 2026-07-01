@extends('admin.layout')

@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Dashboard Admin</h3>
            </div>
            <div class="card-body">

                <table class="table table-striped table-border">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>

                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp
                        @foreach ($userLogin as $user)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-success">{{ $user->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
