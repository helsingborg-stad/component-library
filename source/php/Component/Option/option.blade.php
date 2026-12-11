<!-- option.blade.php -->
<div class="{{$class}}">
    <input {!! $attribute !!} type="{{$type}}"
        class="{{$baseClass}}__input"
        placeholder="{{$label}}"
        value="{{$value}}"
        @if($required)
            required
            data-required="1"
            aria-required="true"
            data-js-required
        @endif
        @if($checked !== false) checked @endif
        tabindex="0"
        aria-labelledby="label_{{ $id }}"
    >
    <label for="{{ $id }}" class="{{$baseClass}}__label">
        @if($type === 'checkbox')
            @icon([
                'icon' => 'toggleCheckedCheckbox',
                'size' => $size,
                'classList' => [
                    $baseClass . '__icon'
                ]
            ])
            @endicon
        @else
            @icon([
                'icon' => 'toggleCheckedRadio',
                'size' => $size,
                'classList' => [
                    $baseClass . '__icon'
                ]
            ])
            @endicon
        @endif
        <span id="label_{{ $id }}" class="{{$baseClass}}__label-text">{!! $label !!}</span>
    </label>
    <div id="error_input_{{ $id }}_message" class="{{$baseClass}}__input-invalid-message">
        @icon([
            'icon' => 'error',
            'size' => 'sm',
            'classList' => [
                $baseClass . '__error-icon'
            ]
        ])
        @endicon
        <span class="errorText"></span>
    </div>
</div>
