@extends('layouts.app')

@section('title', 'Admin User Management')

@section('content')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2><i class="fas fa-users"></i> User Management (Total: {{ $meta['total'] ?? 'N/A' }})</h2>
    <p class="text-muted">Currently viewing page {{ $meta['current_page'] ?? 'N/A' }} of {{ $meta['last_page'] ?? 'N/A' }}.</p>
</div>
    
<div class="d-flex justify-content-between mb-3">
    <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex w-50">
        <input type="text" name="q" class="form-control me-2" placeholder="Search by name or email" value="{{ $search ?? '' }}">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
        @if($search)
            <a href="{{ route('admin.users.index') }}" class="btn btn-link">Clear</a>
        @endif
    </form>
    
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
        <i class="fas fa-plus"></i> Create New User
    </button>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user['id'] }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td><span class="badge bg-{{ $user['role']['name'] === 'admin' ? 'danger' : ($user['role']['name'] === 'manager' ? 'warning text-dark' : 'info') }}">{{ ucfirst($user['role']['name']) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('Y-m-d') }}</td>
                    <td>
                        <button class="btn btn-sm btn-info me-1">Edit</button>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (isset($meta['last_page']) && $meta['last_page'] > 1)
    <nav>
        <ul class="pagination justify-content-center">
            @foreach ($pagination as $link)
                {{-- Append the search query 'q' to pagination links if search is active --}}
                @php
                    $url = $link['url'];
                    if ($search && $url) {
                        $url = $url . '&q=' . urlencode($search);
                    }
                    $pageClass = $link['active'] ? 'active' : '';
                    $disabledClass = is_null($link['url']) ? 'disabled' : '';
                @endphp

                <li class="page-item {{ $pageClass }} {{ $disabledClass }}">
                    {{-- Use the full URL provided by the API and modified with the search query --}}
                    <a class="page-link" href="{{ $url }}" rel="{{ $link['label'] === '&laquo; Previous' ? 'prev' : ($link['label'] === 'Next &raquo;' ? 'next' : '') }}">
                        {!! $link['label'] !!}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
@endsection