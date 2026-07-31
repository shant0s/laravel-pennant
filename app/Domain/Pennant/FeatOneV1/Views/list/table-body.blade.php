@use(\App\Domain\Pennant\Constants\FeatureNames)

@feature(FeatureNames::FEAT_ONE_V1->value)
    <td>{{ $d->field3 }}</td>
    <td>{{ $d->field4 }}</td>
@endfeature
