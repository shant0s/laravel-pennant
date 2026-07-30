@extends('layouts.app')

@section('content')

<div class="container">
    <form action="{{ route('feat-ones.update', ["feat_one" => $id]) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="field1">Field 1</label>
            <input type="text" name="field1" id="field1" value="{{ $data->field1 }}">
        </div>

        <div class="form-group">
            <label for="field2">Field 2</label>
            <input type="text" name="field2" id="field2" value="{{ $data->field2 }}">
        </div>
        <input type="hidden" name="_method" value="PUT" />
        <button type="submit">Submit</button>
    </form>
</div>

@endsection
