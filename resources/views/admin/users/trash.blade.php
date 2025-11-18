@extends('templates.app')

@section('content')
<div class="container mt-5">
    <a href="{{ route('admin.users.index') }}" class="btn btn-primary mb-3">KEMBALI</a>

    {{-- Pesan sukses & gagal --}}
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('failed'))
        <div class="alert alert-danger">{{ Session::get('failed') }}</div>
    @endif

    <h4>🗑️ Data SAMPAH: User</h4>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Tanggal Dihapus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    {{-- ✅ Antisipasi deleted_at null --}}
                    <td>{{ $user->deleted_at ? $user->deleted_at->format('d-m-Y H:i') : '-' }}</td>

                    <td class="d-flex">
                        {{-- Tombol Kembalikan --}}
                        <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">
                                Kembalikan
                            </button>
                        </form>

                        {{-- Tombol Hapus Permanen --}}
                        <form action="{{ route('admin.users.deletePermanent', $user->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus permanen user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus Selamanya
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data di sampah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
