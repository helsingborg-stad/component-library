{{-- Visual only: no name, so it is never submitted. The native select holds the value. --}}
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
