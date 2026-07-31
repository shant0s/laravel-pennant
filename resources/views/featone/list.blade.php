@use(\App\Domain\Pennant\Constants\FeatureNames)
@extends('layouts.app')

@section('custom-css')

@includeIf(FeatureNames::FEAT_ONE_V1->value.'::list.css')

@endsection
@section('content')
<div class="container">
    <h1>Feat One</h1>

    <div class="top-actions">
        <a href="{{ route('feat-ones.create') }}" class="btn btn-primary">Create</a>
        <a href="{{ route('feat-ones.index') }}" class="btn btn-back">← Back</a>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th>SN</th>
            <th>Field 1</th>
            <th>Field 2</th>
            @includeIf(FeatureNames::FEAT_ONE_V1->value.'::list.table-header')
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
                @includeIf(FeatureNames::FEAT_ONE_V1->value.'::list.table-body', [
                    'd' => $d
                ])
                <td>{{ $d->created_at }}</td>
                <td>
                    <a href="{{ route('feat-ones.edit', $d->id) }}" class="btn btn-edit">Edit</a>
                    @includeIf(FeatureNames::FEAT_ONE_V1->value.'::list.table-action', [
                        'd' => $d
                        ])
                    <div>
                        <form method="POST" action="{{ route('feat-ones.destroy', $d->id) }}" class="delete-btn">
                            @csrf
                            @method('DELETE')
                            <input class="btn btn-edit" type="submit" value="Delete">
                        </form>
                    </div>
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
