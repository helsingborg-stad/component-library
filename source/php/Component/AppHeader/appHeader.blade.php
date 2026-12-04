<!-- appHeader.blade.php -->
<{{ $componentElement }} class="{{ $class }}" {!! $attribute !!}>
    <div class="{{ $baseClass }}__start">
        @if ($hasBackButton)
            <a class="{{ $baseClass }}__button {{ $baseClass }}__back" href="{{ $backHref }}" aria-label="{{ $backLabel }}">
                @icon(['icon' => 'arrow_back_ios_new', 'size' => 'md'])
                @endicon
            </a>
        @endif
        @if ($startHasData)
            {!! $start !!}
        @endif
    </div>

    <div class="{{ $baseClass }}__title">{{ $title }}</div>

    <div class="{{ $baseClass }}__end">
        @if ($endHasData)
            {!! $end !!}
        @endif
    </div>
</{{ $componentElement }}>
