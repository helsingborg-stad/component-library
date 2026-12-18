{{-- Filters the options. No name, so it is never submitted. --}}
@field([
    'type' => 'search',
    'label' => $searchPlaceholder,
    'hideLabel' => true,
    'placeholder' => $searchPlaceholder,
    'autocomplete' => 'off',
    'icon' => ['icon' => 'search'],
    'size' => 'sm',
    'classList' => [$baseClass . '__search'],
    'fieldAttributeList' => ['data-js-select-search' => '']
])
@endfield
