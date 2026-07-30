{{-- Final State: Add this  --}}
@extends('layouts.app')

@section('content')
<a href="{{ route('feat-ones.index') }}" class="btn btn-back">← Back</a>
<p><b>Field 1:</b> {{ $data->field1 }}</p>
<p><b>Field 2:</b> {{ $data->field2 }}</p>
<p><b>Field 3:</b> {{ $data->field3 }}</p>
<p><b>Field 4:</b> {{ $data->field4 }}</p>
@endsection
