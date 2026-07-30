@use(\App\Domain\Pennant\Constants\FeatureNames)

@feature(FeatureNames::FEAT_ONE_V1->value)
<a href="{{ route('feat-ones.show', $d->id) }}" class="btn">View</a>
@endfeature
