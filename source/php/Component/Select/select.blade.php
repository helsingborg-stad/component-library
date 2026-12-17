@element([
    'classList' => $classList,
    'attributeList' => $attributeList
])
    {{-- Native select: holds the form value, and is the UI on iOS/Android --}}
    @element([
        'componentElement' => 'select',
        'attributeList' => $selectAttributeList,
    ])
        @if(!$multiple)
            {{-- Empty first option: shown when nothing is selected, and the value a removed selection falls back to --}}
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $key => $label)
            <option value="{{ $key }}" @if($isSelected($key)) selected @endif>{{ $label }}</option>
        @endforeach
    @endelement

    <div class="{{ $baseClass }}__field">
        {{-- Selected values, rendered from the value template --}}
        <div class="{{ $baseClass }}__values" data-js-select-values></div>

        <div class="{{ $baseClass }}__toggle" role="combobox" tabindex="0" aria-haspopup="listbox" aria-expanded="false" aria-controls="{{ $dropdownId }}" data-js-select-toggle>
            <span class="{{ $baseClass }}__placeholder" data-js-select-placeholder>{{ $placeholder }}</span>
        </div>
    </div>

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
        @foreach($options as $key => $label)
            @include('Select.partials.option')
        @endforeach
    @endpopover
@endelement
