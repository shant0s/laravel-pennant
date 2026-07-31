@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Users</h1>

    <div class="top-actions">
        <a href="{{ url('/') }}" class="btn btn-back">← Back</a>
    </div>

    <table class="table" border="1">
        <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Company</th>
            <th>Organization</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->company?->name }}</td>
                <td>{{ $user->organization?->name }}</td>
                <td>{{ $user->created_at }}</td>
                <td>
                    <button class="btn btn-edit">Edit</button>
                    <button class="btn btn-delete">Delete</button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No users found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
