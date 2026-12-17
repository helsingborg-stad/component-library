@element([
    'classList' => $classList,
    'attributeList' => $attributeList
])
    @element([
        'componentElement' => 'select',
        'attributeList' => $selectAttributeList,
    ])
        @foreach($options as $option)
            @option([
                'id' => $option['id'],
                'value' => $option['value'],
                'label' => $option['label'],
                'selected' => $option['selected'] ?? false,
                'disabled' => $option['disabled'] ?? false,
                'type' => $multiple ? 'checkbox' : 'radio',
                'size' => $size
            ])
            @endoption
        @endforeach
    @endelement 
@endelement