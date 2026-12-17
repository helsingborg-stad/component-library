{{-- One selected value. Cloned by the select script, which fills in the label and the full aria-label. --}}
<template data-js-select-value-template>
    @element([
        'componentElement' => 'button',
        'classList' => [$baseClass . '__value'],
        'attributeList' => [
            'type' => 'button',
            'aria-label' => $buttonRemoveLabel,
            'data-js-select-value' => ''
        ]
    ])
        @element([
            'componentElement' => 'span',
            'hideIfNoContent' => false,
            'classList' => [$baseClass . '__value-label'],
            'attributeList' => ['data-js-select-value-label' => '']
        ])
        @endelement
        @icon([
            'icon' => 'close',
            'size' => 'sm',
            'decorative' => true,
            'classList' => [$baseClass . '__value-icon']
        ])
        @endicon
    @endelement
</template>
