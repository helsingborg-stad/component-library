{{-- Shown by the search when nothing matches. role="status" announces it to screen readers. --}}
@typography([
    'element' => 'div',
    'classList' => [ $baseClass . '__search-no-results' ],
    'attributeList' => [
        'role' => 'status',
        'hidden' => '',
        'data-js-select-search-no-results' => ''
    ]
])
    {{ $searchNoResultsText }}
@endtypography
