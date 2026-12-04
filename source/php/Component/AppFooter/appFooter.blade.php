<!-- appFooter.blade.php -->
@if (!empty($items))
    <{{ $componentElement }} class="{{ $class }}" {!! $attribute !!}>
        <ul class="{{ $baseClass }}__list">
            @foreach ($items as $item)
                <li class="{{ $baseClass }}__item">
                    <a
                        class="{{ $baseClass }}__link {{ $item['active'] ? 'is-active' : '' }}"
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        @if (!empty($item['icon']))
                            @icon(['icon' => $item['icon'], 'size' => 'lg', 'filled' => $item['active'], 'classList' => [$baseClass . '__icon']])
                            @endicon
                        @endif
                        <span class="{{ $baseClass }}__label">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </{{ $componentElement }}>
@endif
