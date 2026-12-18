@button([
    'style' => 'basic',
    'icon' => 'close',
    'size' => 'sm',
    'color' => 'default',
    'ariaLabel' => $buttonClearLabel,
    'classList' => [$baseClass . '__clear'],
    'attributeList' => [
        'hidden' => '',
        'data-js-select-clear' => ''
    ]
])
@endbutton
