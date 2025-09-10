@extends('layouts.app')

@section('title', 'Announcements - Company Portal')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Announcements</h4>
                        <p class="text-muted mb-0">Stay updated with company news and announcements</p>
                    </div>
                    <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                        Create Announcement
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-4">
                        <div class="input-group" style="max-width: 400px;">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Search announcements...">
                        </div>
                    </div>

                    <!-- Announcements List -->
                    @forelse($announcements ?? [] as $announcement)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="card-title">{{ $announcement->title ?? 'Company Policy Update' }}</h5>
                                    <p class="card-text">{{ $announcement->description ?? 'This is a brief description of the announcement content...' }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>{{ $announcement->user->name ?? 'Admin User' }}
                                        <i class="fas fa-clock ms-3 me-1"></i>{{ $announcement->created_at ? $announcement->created_at->format('M d, Y') : 'Jan 15, 2024' }}
                                    </small>
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('announcements.edit', $announcement->id ?? 1) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('announcements.destroy', $announcement->id ?? 1) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this announcement?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                        <h5>No announcements</h5>
                        <p class="text-muted">Get started by creating a new announcement.</p>
                        <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                            Create Announcement
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
