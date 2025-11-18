<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['admin','staff'])->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'frist_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users',
            'role' => 'required|in:admin,staff',
            'password' => 'required|min:8'
        ], [
            'frist_name.required' => 'Nama harus diisi',
            'frist_name.min' => 'Nama minimal 3 karakter',
            'last_name.required' => 'Nama harus diisi',
            'last_name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        User::create([
            'name' => $request->frist_name . '' . $request->last_namne,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,staff',
            'password' => 'nullable|min:8|confirmed'
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diupdate!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah admin menghapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('failed', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.trash')->with('success', 'User berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);

        // Cegah menghapus permanen user yang sedang login
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('failed', 'Tidak dapat menghapus permanen akun sendiri!');
        }

        $user->forceDelete();
        return redirect()->route('admin.users.trash')->with('success', 'User berhasil dihapus permanen!');
    }

    // ===== AUTH AREA =====
    public function storePublic(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:8',
        ], [
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $createUser = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun! Silakan login');
        } else {
            return redirect()->route('signup')->with('error', 'Gagal membuat akun, silakan coba lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            // kalau admin ke dashboard, selain itu home
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil dilakukan!');
            } else if (Auth::user()->role == 'staff') {
                return redirect()->route('staff.promos.index')->with('success', 'Login berhasil dilakukan!');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal Login! coba lagi');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Berhasil logout! Silakan login kembali');
    }

    public function exportExcel()
    {
        $file_name = "data-pengguna.xlsx";
        return Excel::download(new UserExport, $file_name);
    }

    //cari data

    public function datafordatatables()
{
    $users = User::query();

    return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('imgposter', function ($data) {
            $urlImage = asset('storage/' . $data->poster);
            return '<img src="' . $urlImage . '" alt="poster" style="max-width:80px;max-height:100px;"/>';
        })
        ->addColumn('activedBadge', function ($data) {
            if ($data->actived == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-aktif</span>';
            }
        })
        ->addColumn('buttons', function ($data) {
            $jsonData = e(json_encode($data));
            $btnDetail = '<button class="btn btn-info me-1" onclick="showModal(' . $jsonData . ')">Detail</button>';
            $btnEdit = '<a href="' . route('admin.users.edit', $data['id']) .'" class="btn btn-warning me-1">Edit</a>';
            $btnDelete = '<form action="' . route('admin.users.delete', $data['id']) .'" method="POST" style="display:inline-block;">'.
                csrf_field().
                method_field('DELETE').
                '<button class="btn btn-danger" type="submit" onclick="return confirm(\'Yakin ingin menghapus data?\')">Delete</button>'.
                '</form>';

            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="' . route('admin.users.nonaktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'.
                     csrf_field().
                     method_field('PATCH').
                     '<button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm(\'Yakin ingin menonaktifkan film?\')">Non-aktif</button>'.
                     '</form>';
            } else {
                $btnNonAktif = '<form action="' . route('admin.users.aktif', $data['id']) . '" method="POST" style="display:inline-block;margin-left:6px;">'.
                    csrf_field().
                    method_field('PATCH').
                    '<button class="btn btn-sm btn-outline-success" type="submit" onclick="return confirm(\'Yakin ingin mengaktifkan film?\')">Aktifkan</button>'.
                    '</form>';
            }

            return '<div class="d-flex align-items-center">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
        })
        ->rawColumns(['imgposter', 'activedBadge', 'buttons'])
        ->make(true);
}
}