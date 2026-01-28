@extends('layouts.app')

@section('title', 'User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen User</h2>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah User
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-eclipse align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            @php
                                $roleLabels = [
                                    'superadmin' => 'Super Admin',
                                    'admin' => 'Admin',
                                    'leader_cashier' => 'Leader Kasir',
                                    'cashier' => 'Kasir',
                                    'manager' => 'Manajer',
                                ];
                                $roleBadge = match ($user->role) {
                                    'admin' => 'danger',
                                    'superadmin' => 'dark',
                                    'leader_cashier' => 'warning',
                                    'manager' => 'info',
                                    default => 'primary',
                                };
                            @endphp
                            <td><span class="badge bg-{{ $roleBadge }}">{{ $roleLabels[$user->role] ?? ucfirst($user->role) }}</span></td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                @php $authUser = auth()->user(); @endphp
                                @if($authUser->isSuperadmin())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus user ini? (soft delete, bisa direstore di Recycle Bin)')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                {{ $user->id === $authUser->id ? 'disabled' : '' }}>
                                            <i class="bi bi-archive"></i> Soft Delete
                                        </button>
                                    </form>
                                @elseif($authUser->isAdmin())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus permanen user ini? Data tidak dapat dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                {{ $user->id === $authUser->id ? 'disabled' : '' }}>
                                            <i class="bi bi-x-circle"></i> Hard Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada user</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
