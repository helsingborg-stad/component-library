@element([
    'classList' => $classList,
    'attributeList' => $attributeList
])
    @element([
        'componentElement' => 'select',
        'attributeList' => $selectAttributeList,
    ])
        @if(!$multiple)
            @element([
                'componentElement' => 'option',
                'hideIfNoContent' => false,
                'attributeList' => ['value' => '']
            ])
            @endelement
        @endif
        @foreach($options as $key => $label)
            @element([
                'componentElement' => 'option',
                'attributeList' => array_merge(['value' => $key], $isSelected($key) ? ['selected' => 'selected'] : [])
            ])
                {{ $label }}
            @endelement
        @endforeach
    @endelement

    @element([
        'classList' => [$baseClass . '__field'],
    ])
        @element([
            'classList' => [$baseClass . '__values'],
            'attributeList' => ['data-js-select-values' => '1']
        ])
            <!-- Selected values will be rendered here -->
        @endelement
        @element([
            'hideIfNoContent' => false,
            'classList' => [$baseClass . '__toggle'],
            'attributeList' => [
                'role' => 'combobox',
                'tabindex' => '0',
                'aria-haspopup' => 'listbox',
                'aria-expanded' => 'false',
                'aria-controls' => $dropdownId,
                'data-js-select-toggle' => ''
            ]
        ])
            @element([
                'componentElement' => 'span',
                'hideIfNoContent' => false,
                'classList' => [$baseClass . '__placeholder'],
                'attributeList' => ['data-js-select-placeholder' => '']
            ])
                {{ $placeholder }}
            @endelement
        @endelement
        @include('Select.partials.clear')
        @icon([
            'icon' => 'keyboard_arrow_down',
            'size' => 'md',
            'decorative' => true,
            'classList' => [$baseClass . '__chevron']
        ])
        @endicon
    @endelement

    @include('Select.partials.value-template')

    @popover([
        'id' => $dropdownId,
        'relative' => true,
        'horizontalPlacement' => 'left',
        'verticalPlacement' => 'bottom',
        'classList' => [$baseClass . '__popover'],
        'attributeList' => ['data-js-select-popover' => ''],
        'type' => 'manual'
    ])
        @if($search)
            @include('Select.partials.search')
            @include('Select.partials.searchNoResults')
        @endif
        @foreach($options as $key => $label)
            @include('Select.partials.option')
        @endforeach
    @endpopover
@endelement
