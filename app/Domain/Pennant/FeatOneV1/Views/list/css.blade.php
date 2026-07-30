@use(\App\Domain\Pennant\Constants\FeatureNames)

@feature(FeatureNames::FEAT_ONE_V1->value)
<style>
    .delete-btn {
        display: none;
    }
</style>
@endfeature
