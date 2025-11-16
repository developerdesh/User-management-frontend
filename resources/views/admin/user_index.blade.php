<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@php
function generatePaginationLinks($pagination, $current_per_page, $current_search) {
    if (empty($pagination['links'])) {
        return '';
    }

    $html = '<nav><ul class="pagination justify-content-center">';
    $baseRoute = route('admin.users.index');

    foreach ($pagination['links'] as $link) {
        if (empty($link['url']) && ($link['label'] === '&laquo; Previous' || $link['label'] === 'Next &raquo;')) {
            $html .= '<li class="page-item disabled"><span class="page-link">' . str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo;', '&raquo;'], $link['label']) . '</span></li>';
            continue;
        }
        
        $isActive = $link['active'] ? 'active' : '';
        $isDisabled = empty($link['url']) ? 'disabled' : '';

        if (!empty($link['url'])) {
            $parsed = parse_url($link['url']);
            parse_str($parsed['query'] ?? '', $query);
        
            $url = route('admin.users.index', array_merge($query, [
                'per_page' => $current_per_page,
                'search'   => $current_search,
            ]));
        } else {
            $url = '';
        }
        
        $url .= (parse_url($url, PHP_URL_QUERY) ? '&' : '?') . 'per_page=' . $current_per_page;
        if ($current_search) {
            $url .= '&search=' . urlencode($current_search);
        }

        $label = str_replace(['&laquo; Previous', 'Next &raquo;'], ['&laquo;', '&raquo;'], $link['label']);

        $html .= "<li class='page-item {$isActive} {$isDisabled}'><a class='page-link' href='{$url}'>{$label}</a></li>";
    }

    $html .= '</ul></nav>';
    return $html;
}
@endphp

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h2 class="mb-0">Admin User Management</h2>
                </div>
                <div class="card-body">
                    {{-- Alert Messages --}}
                    @if (Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                    @endif
                    @if (Session::has('error'))
                        <div class="alert alert-danger">{{ Session::get('error') }}</div>
                    @endif
                    
                    <p class="lead">Welcome, **Admin**!</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                        <h4 class="mb-0">Registered User List</h4>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Create New User</a>
                    </div>

                    {{-- Search and Per Page Controls --}}
                    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-4">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Search (Name/Email)</label>
                                <input type="text" class="form-control" id="search" name="search" value="{{ $current_search }}" placeholder="Search users...">
                            </div>
                            <div class="col-md-3">
                                <label for="per_page" class="form-label">Items per Page</label>
                                <select class="form-select" id="per_page" name="per_page">
                                    @foreach ([5, 10, 25, 50] as $num)
                                        <option value="{{ $num }}" @if($current_per_page == $num) selected @endif>{{ $num }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5 d-flex">
                                <button type="submit" class="btn btn-primary me-2">Apply Filters</button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mt-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Loop through the users fetched from the Backend API --}}
                                @forelse ($users as $user)
                                    <tr>
                                        {{-- Array access is safe now that the controller ensures clean data --}}
                                        <td>{{ $user['id'] }}</td>
                                        <td>{{ $user['name'] }}</td>
                                        <td>{{ $user['email'] }}</td>
                                        <td>
                                            <span class="badge {{ $user['role']['name'] === 'admin' ? 'bg-danger' : ($user['role']['name'] === 'manager' ? 'bg-warning text-dark' : 'bg-success') }}">
                                                {{ ucfirst($user['role']['name']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.users.edit', ['id' => $user['id']]) }}" class="btn btn-sm btn-info">Edit</a>
                                            
                                            {{-- Delete Form (Requires confirmation) --}}
                                            <form action="{{ route('admin.users.destroy', ['id' => $user['id']]) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Are you sure you want to delete user {{ $user['name'] }} (ID: {{ $user['id'] }})? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No users found matching your criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Display Pagination Links --}}
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-muted mb-0">
                            Showing {{ $pagination['from'] ?? 0 }} to {{ $pagination['to'] ?? 0 }} of {{ $pagination['total'] ?? 0 }} users.
                        </p>
                        {!! generatePaginationLinks($pagination, $current_per_page, $current_search) !!}
                    </div>
                    
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Go back to Dashboard</a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="mt-4 d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>