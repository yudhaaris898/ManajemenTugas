@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-edit mr-2 "></i>
    {{ $title }}
</h1>
<div class="card">
    <div class="card-header bg-warning">
        <div class="mb-1 mr-2">
            <a href="{{ route('user') }}" class="btn btn-md btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('userUpdate', $user->id) }}" method="POST">
            @csrf
            <!-- Form 1 -->
            <div class="row mb-2">
                <!-- Form nama -->
                <div class="col-xl-6 mb-2">
                    <label for="nama" class="form-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ $user->nama }}">
                    @error('nama')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <!-- Form Email -->
                <div class="col-xl-6">
                    <label for="email" class="form-label">
                        <span class="text-danger">*</span>
                        Email :
                    </label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}">
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <!-- Form 2 -->
            <div class="row mb-2">
                <!-- Form Jabatan -->
                <div class="col-xl-12 mb-xl-2">
                    <label for="jabatan" class="form-label">
                        <span class="text-danger">*</span>
                        Jabatan :
                    </label>
                    <select name="jabatan" id="jabatan" class="form-control">
                        <option disabled>-- Pilih Jabatan --</option>
                        <option value="Admin" {{ $user->jabatan == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Karyawan" {{ $user->jabatan == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                    @error('jabatan')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <!-- Form 3 -->
            <div class="row mb-2">
                <!-- Form password -->
                <div class="col-xl-6 mb-2">
                    <label for="password" class="form-label">
                        <span class="text-danger">*</span>
                        Password :
                    </label>
                    <input type="password" name="password" id="password" class="form-control">
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <!-- Form Email -->
                <div class="col-xl-6 mb-2">
                    <label for="password_confirm" class="form-label">
                        <span class="text-danger">*</span>
                        Password Konfirmasi :
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirm" class="form-control">
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-md btn-primary">
                    <span class="mr-2 fas fa-edit"></span>
                    Edit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection