@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks mr-2 "></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header bg-primary">
        <div class="mb-1 mr-2">
            <a href="{{ route('tugas') }}" class="btn btn-md btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('tugasStore') }}" method="POST">
            @csrf
            <!-- Form 1 -->
            <div class="row mb-2">
                <!-- Form Nama -->
                <div class="col-xl-12 mb-xl-2">
                    <label for="nama" class="form-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <select name="user_id" id="nama" class="form-control">
                        <option selected disabled>-- Pilih Nama Karyawan --</option>
                        @foreach ( $user as $name )
                        <option value="{{ $name->id }}">{{ $name->nama }}</option>
                        @endforeach
                    </select>
                    @error('user_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <!-- Form 2 -->
            <div class="row mb-2">
                <!-- Form Tugas -->
                <div class="col-xl-12 mb-xl-2">
                    <label for="tugas" class="form-label">
                        <span class="text-danger">*</span>
                        Tugas :
                    </label>
                    <textarea name="tugas" rows="5" class="form-control"></textarea>
                    @error('tugas')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <!-- Form 3 -->
            <div class="row mb-2">
                <!-- Form tanggal mulai -->
                <div class="col-xl-6 mb-2">
                    <label for="tanggal_mulai" class="form-label">
                        <span class="text-danger">*</span>
                        Tanggal Mulai :
                    </label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control">
                    @error('tanggal_mulai')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <!-- Form tanggal selesai -->
                <div class="col-xl-6 mb-2">
                    <label for="tanggal_selesai" class="form-label">
                        <span class="text-danger">*</span>
                        Tanggal Selesai :
                    </label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control">
                    @error('tanggal_selesai')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-md btn-primary">
                    <span class="mr-2 fas fa-save"></span>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection