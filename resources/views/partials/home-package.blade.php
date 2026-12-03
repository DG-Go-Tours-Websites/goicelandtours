{{--
    One package card in the home page carousels. TEST: the category-page design (tile).
    To go back to the original ribbon card, change 'tile' to 'ribbon' below.
--}}
@php $design = 'tile'; @endphp
@if ($design === 'tile')
    <x-package-tile :package="$package" :roomy="true" />
@else
    <x-package-card :package="$package" :gps="true" :full="$type->slug !== 'self-drive'" />
@endif
