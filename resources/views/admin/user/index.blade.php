@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-users mr-2 "></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{ route('userCreate') }}" class="btn btn-md btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Tambah Data
            </a>
        </div>
        <div class="">
            <a href="{{ route('userExcel') }}" class="btn btn-md btn-success">
                <i class="fas fa-file-excel mr-2"></i>
                Excel
            </a>
            <a href="{{ route('userPdf') }}" class="btn btn-md btn-danger" target="_blank">
                <i class="fas fa-file-excel mr-2"></i>
                PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white font-weight-bold">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>
                            <i class="fas fa-cog"> Aksi</i>
                        </th>
                    </tr>
                </thead>
                <tbody class="font-weight-bold">
                    @foreach ($users as $user)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->email }}</td>
                        <td class="text-center">
                            @if ($user->jabatan == 'Admin')
                            <span class="badge badge-dark">
                                {{ $user->jabatan }}
                            </span>
                            @else
                            <span class="badge badge-success">
                                {{ $user->jabatan }}
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($user->is_tugas == false)
                            <span class="badge badge-danger">
                                Belum Ditugaskan
                            </span>
                            @else
                            <span class="badge badge-info">
                                Sudah Ditugaskan
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('userEdit', $user->id) }}" class="btn btn-warning btn-sm mb-1">
                                <i class="fas fa-edit"> Ubah</i>
                            </a>
                            <button class="btn btn-danger btn-sm mb-1" data-toggle="modal" data-target="#exampleModal{{ $user->id }}">
                                <i class="fas fa-trash"> Hapus</i>
                            </button>
                            @include('admin.user.modal')
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection