@extends('layouts.app')

@section('title', 'Users - Company Portal')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Users</h4>
                        <p class="text-muted mb-0">Manage user accounts and permissions</p>
                    </div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        Add User
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-4">
                        <div class="input-group" style="max-width: 400px;">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Search users...">
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users ?? [] as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                {{ substr($user->name ?? 'John Doe', 0, 2) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $user->name ?? 'John Doe' }}</div>
                                                <small class="text-muted">{{ $user->position ?? 'Software Developer' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email ?? 'john.doe@company.com' }}</td>
                                    <td>
                                        <span class="badge {{ ($user->role->name ?? 'employee') == 'admin' ? 'bg-danger' : 'bg-success' }}">
                                            {{ ucfirst($user->role->name ?? 'employee') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ ($user->status ?? 'active') == 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($user->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Jan 15, 2024' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('users.edit', $user->id ?? 1) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('users.destroy', $user->id ?? 1) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5>No users</h5>
                                        <p class="text-muted">Get started by adding a new user.</p>
                                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                                            Add User
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
