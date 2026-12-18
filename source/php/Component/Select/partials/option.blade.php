{{-- Visual only: no name, so it is never submitted. The native select holds the value. --}}
{{-- The wrapper is what the search hides. It holds the label as plain text to match against. --}}
@element(['attributeList' => ['data-js-select-search-item' => strip_tags((string) $label)]])
    @option([
        'name' => false,
        'value' => (string) $key,
        'label' => $label,
        'checked' => $isSelected($key),
        'type' => $multiple ? 'checkbox' : 'radio',
        'size' => $size,
        'attributeList' => ['data-js-select-option' => '']
    ])
    @endoption
@endelement
