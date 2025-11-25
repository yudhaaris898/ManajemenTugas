@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks mr-2 "></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{ route('tugasCreate') }}" class="btn btn-md btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Tambah Data
            </a>
        </div>
        <div class="">
            <a href="{{ route('tugasExcel') }}" class="btn btn-md btn-success">
                <i class="fas fa-file-excel mr-2"></i>
                Excel
            </a>
            <a href="{{ route('tugasPdf') }}" class="btn btn-md btn-danger" target="_blank">
                <i class="fas fa-file-excel mr-2"></i>
                PDF
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tugas</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>
                            <i class="fas fa-cog"> Aksi</i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $tugas as $job )
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $job->user->nama }}</td>
                        <td>{{ $job->tugas }}</td>
                        <td class="text-center">
                            {{ $job->tanggal_mulai->translatedFormat('d F Y') }}
                        </td>
                        <td class="text-center">
                            {{ $job->tanggal_selesai->format('d-M-Y') }}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-info btn-sm mb-1" data-toggle="modal" data-target="#modalTugasShow{{ $job->id }}">
                                <i class="fas fa-eye"> Show</i>
                            </button>
                            <a href="{{ route('tugasEdit', $job->id) }}" class="btn btn-warning btn-sm mb-1">
                                <i class="fas fa-edit"> Ubah</i>
                            </a>
                            <button class="btn btn-danger btn-sm mb-1" data-toggle="modal" data-target="#modalTugasDestroy{{ $job->id }}">
                                <i class="fas fa-trash"> Hapus</i>
                            </button>
                            @include('admin.tugas.modal')
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection