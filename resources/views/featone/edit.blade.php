@use(\App\Domain\Pennant\Constants\FeatureNames)
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit Feat One'). " ".$id }}</div>

                <div class="card-body">
                    <form action="{{ route('feat-ones.update', ['feat_one' => $id]) }}" method="POST">
                        @csrf

                        <div class="mb-3 row">
                            <label for="field1" class="col-md-4 col-form-label text-md-end">{{ __('Field 1') }}</label>
                            <div class="col-md-6">
                                <input id="field1"
                                       type="text"
                                       class="form-control @error('field1') is-invalid @enderror"
                                       name="field1"
                                       value="{{ old('field1', $data->field1) }}"
                                       autocomplete="off">
                                @error('field1')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="field2" class="col-md-4 col-form-label text-md-end">{{ __('Field 2') }}</label>
                            <div class="col-md-6">
                                <input id="field2"
                                       type="text"
                                       class="form-control @error('field2') is-invalid @enderror"
                                       name="field2"
                                       value="{{ old('field2', $data->field2) }}"
                                       autocomplete="off">
                                @error('field2')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        @includeIf(FeatureNames::FEAT_ONE_V1->value.'::edit', [
                            'data' => $data
                        ])

                        <input type="hidden" name="_method" value="PUT" />

                        <div class="mb-0 row">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Submit') }}
                                </button>
                                <a href="{{ route('feat-ones.index') }}" class="btn btn-secondary ms-2">
                                    {{ __('Cancel') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
