@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h3>Welcome to the Intranet Dashboard</h3>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Documents</h5>
                                    <p class="card-text">{{ $documentsCount ?? 0 }} total documents</p>
                                    <a href="{{ route('documents.index') }}" class="btn btn-primary">View Documents</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Announcements</h5>
                                    <p class="card-text">{{ $announcementsCount ?? 0 }} published announcements</p>
                                    <a href="{{ route('announcements.index') }}" class="btn btn-primary">View Announcements</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Users</h5>
                                    <p class="card-text">{{ $usersCount ?? 0 }} active users</p>
                                    @can('viewAny', App\Models\User::class)
                                        <a href="{{ route('users.index') }}" class="btn btn-primary">Manage Users</a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(isset($recentDocuments) && $recentDocuments->count() > 0)
                    <div class="mt-4">
                        <h4>Recent Documents</h4>
                        <ul class="list-group">
                            @foreach($recentDocuments as $document)
                                <li class="list-group-item">
                                    <strong>{{ $document->title }}</strong>
                                    <small class="text-muted">by {{ $document->user->name ?? 'Unknown' }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if(isset($recentAnnouncements) && $recentAnnouncements->count() > 0)
                    <div class="mt-4">
                        <h4>Recent Announcements</h4>
                        <ul class="list-group">
                            @foreach($recentAnnouncements as $announcement)
                                <li class="list-group-item">
                                    <strong>{{ $announcement->title }}</strong>
                                    <small class="text-muted">by {{ $announcement->user->name ?? 'Unknown' }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection