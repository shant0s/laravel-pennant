@use(\App\Domain\Pennant\Constants\FeatureNames)

@feature(FeatureNames::FEAT_ONE_V1->value)
<div class="mb-3 row">
    <label for="field3" class="col-md-4 col-form-label text-md-end">{{ __('Field 3') }}</label>
    <div class="col-md-6">
        <input id="field3"
               type="text"
               class="form-control @error('field3') is-invalid @enderror"
               name="field3"
               value="{{ old('field3', $data->field3 ?? '') }}"
               autocomplete="off">
        @error('field3')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="mb-3 row">
    <label for="field4" class="col-md-4 col-form-label text-md-end">{{ __('Field 4') }}</label>
    <div class="col-md-6">
        <input id="field4"
               type="text"
               class="form-control @error('field4') is-invalid @enderror"
               name="field4"
               value="{{ old('field4', $data->field4 ?? '') }}"
               autocomplete="off">
        @error('field4')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
@endfeature
