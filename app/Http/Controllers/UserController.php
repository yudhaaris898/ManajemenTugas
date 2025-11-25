<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Data User',
            'menuAdmin' => 'active',
            'users'      => User::orderBy('jabatan', 'asc')->get(),
        );
        return view('admin/user/index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Tambah Data User',
            'menuAdmin' => 'active',
        );
        return view('admin/user/create', $data);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'nama'      => 'required',
                'email'     => 'required|unique:users,email',
                'jabatan'   => 'required',
                'password'  => 'required|min:8|confirmed',
            ],
            [
                'nama.required'         => 'Nama Tidak Boleh Kosong',
                'email.required'        => 'Email Tidak Boleh Kosong',
                'email.unique'          => 'Email Sudah Digunakan',
                'jabatan.required'      => 'Jabatan Belum Dipilih',
                'password.required'     => 'Password Tidak Boleh Kosong',
                'password.min'          => 'Password Minimal 8 Karakter',
                'password.confirmed'    => 'Password Tidak Sama',
            ]
        );

        $user = new User;
        $user->nama         = $request->nama;
        $user->email        = $request->email;
        $user->jabatan      = $request->jabatan;
        $user->password     = Hash::make($request->password);
        $user->is_tugas     = false;
        $user->save();

        return redirect()->route('user')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $data = array(
            'title'     => 'Ubah Data User',
            'menuAdmin' => 'active',
            'user'      => User::findOrFail($id),
        );
        return view('admin/user/edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'nama'      => 'required',
                'email'     => 'required|unique:users,email,' . $id,
                'jabatan'   => 'required',
                'password'  => 'nullable|min:8|confirmed',
            ],
            [
                'nama.required'         => 'Nama Tidak Boleh Kosong',
                'email.required'        => 'Email Tidak Boleh Kosong',
                'email.unique'          => 'Email Sudah Digunakan',
                'jabatan.required'      => 'Jabatan Belum Dipilih',
                'password.min'          => 'Password Minimal 8 Karakter',
                'password.confirmed'    => 'Password Tidak Sama',
            ]
        );

        $user = User::with('tugas')->findOrFail($id);
        $user->nama         = $request->nama;
        $user->email        = $request->email;
        $user->jabatan      = $request->jabatan;
        if ($request->jabatan == 'Admin') {
            $user->is_tugas = false;
            $user->tugas()->delete();
        }
        if ($request->filled('password')) {
            $user->password     = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('user')->with('success', 'Data Berhasil Di Edit');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user')->with('success', 'Data Berhasil Di Hapus');
    }

    public function excel()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        return Excel::download(new UserExport, 'DataUser_' . $filename . '.xlsx');
    }

    public function pdf()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        $data = array(
            'user'      => User::get(),
            'tanggal'   => now()->format('d-m-Y'),
        );

        $pdf = Pdf::loadView('admin.user.pdf', $data);
        return $pdf->setPaper('a4', 'landscape')->stream('DataUser_' . $filename . '.pdf');
    }
}
