@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Feat One</h1>

    <div class="top-actions">
        <a href="{{ route('feat-ones.create') }}" class="btn btn-primary">Create</a>
        <a href="{{ route('feat-ones.index') }}" class="btn btn-back">← Back</a>
    </div>

    <table class="table" border="1">
        <thead>
        <tr>
            <th>SN</th>
            <th>Field1</th>
            <th>Field2</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @forelse($data as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $d->field1 }}</td>
                <td>{{ $d->field2 }}</td>
                <td>{{ $d->created_at }}</td>
                <td>
                    <a href="{{ route('feat-ones.edit', $d->id) }}" class="btn btn-edit">Edit</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No featone found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
