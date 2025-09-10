@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Role Details: {{ $role->name }}</div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Role Information</h5>
                            <p><strong>ID:</strong> {{ $role->id }}</p>
                            <p><strong>Name:</strong> {{ $role->name }}</p>
                            <p><strong>Created:</strong> {{ $role->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Permissions ({{ $role->permissions->count() }})</h5>
                            @if($role->permissions->count() > 0)
                                <ul class="list-group">
                                    @foreach($role->permissions as $permission)
                                        <li class="list-group-item">{{ $permission->name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">No permissions assigned</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">Edit Role</a>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back to Roles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
