@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks mr-2 "></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-end">
        <div class="mb-1 mr-2">
            @if (auth()->user()->is_tugas == true)
            <a href="{{ route('tugasPdf') }}" class="btn btn-md btn-danger" target="_blank">
                <i class="fas fa-file-excel mr-2"></i>
                PDF
            </a>
            @endif
        </div>
    </div>
    <div class="card-body">
        @if (auth()->user()->is_tugas == true)
        <div class="row">
            <div class="col-3">
                Nama
            </div>
            <div class="col-7">
                : {{ $tugas->user->nama }}
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                Email
            </div>
            <div class="col-7">
                : {{ $tugas->user->email }}
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                Tugas
            </div>
            <div class="col-7">
                : {{ $tugas->tugas }}
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                Tanggal Mulai
            </div>
            <div class="col-7">
                : {{ $tugas->tanggal_mulai->translatedFormat('d F Y') }}
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                Tanggal Selesai
            </div>
            <div class="col-7">
                : {{ $tugas->tanggal_selesai->translatedFormat('d F Y') }}
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-3">
                Status
            </div>
            <div class="col-9">
                : <span class="badge badge-danger">Belum Ditugaskan</span>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection