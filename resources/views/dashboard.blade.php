@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="alert alert-info">
    You are logged in as a **{{ ucfirst(session('user_data.name')) }}

    **.
    @if(Session::get('user_data.role.name') === 'admin')
        <p>You have access to <a href="{{ route('admin.users.index') }}">Admin User Management</a>.</p>
    @else
        <p>You have basic user privileges.</p>
    @endif
</div>
@endsection