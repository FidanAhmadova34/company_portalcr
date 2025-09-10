@extends('layouts.app')

@section('title', 'Documents - Company Portal')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Documents</h4>
                        <p class="text-muted mb-0">Manage and organize your company documents</p>
                    </div>
                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                        Upload Document
                    </a>
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <div class="mb-4">
                        <div class="input-group" style="max-width: 400px;">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Search documents...">
                        </div>
                    </div>

                    <!-- Documents Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Size</th>
                                    <th>Uploaded By</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents ?? [] as $document)
                                <tr>
                                    <td>
                                        @if(Storage::disk('public')->exists($document->path))
                                            <a href="{{ Storage::url($document->path) }}" target="_blank" class="text-decoration-none">
                                                {{ $document->title }}
                                            </a>
                                        @else
                                            <span class="text-muted">{{ $document->title }} <small>(File not found)</small></span>
                                        @endif
                                    </td>
                                    <td>{{ pathinfo($document->path, PATHINFO_EXTENSION) ?: 'Unknown' }}</td>
                                    <td>
                                        @if(Storage::disk('public')->exists($document->path))
                                            {{ round(Storage::disk('public')->size($document->path)/1024, 2) }} KB
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $document->user->name ?? 'Unknown' }}</td>
                                    <td>{{ $document->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('documents.destroy', $document->id) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this document?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-file fa-3x text-muted mb-3"></i>
                                        <h5>No documents</h5>
                                        <p class="text-muted">Get started by uploading a new document.</p>
                                        <a href="{{ route('documents.create') }}" class="btn btn-primary">
                                            Upload Document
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
