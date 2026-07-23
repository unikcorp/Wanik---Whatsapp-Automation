{{--
    Reusable file-upload field with a preview of the current image and the
    recommended dimensions, so it's clear what's already uploaded and what
    size to prepare before choosing a replacement.

    Required: $name, $label
    Optional: $hint (recommended size text), $current (existing image path), $required (bool)
--}}
@php
    $fieldId = 'img-upload-' . $name;
@endphp
<div class="from-group row mt-2">
    <label class="col-lg-12">{{ $label }}</label>
    <div class="col-lg-12">
        @if(!empty($hint))
        <small class="form-text text-muted d-block mb-2">{{ $hint }}</small>
        @endif

        <div class="d-flex align-items-center flex-wrap mb-2" style="gap:12px;">
            <img id="{{ $fieldId }}-preview"
                 src="{{ !empty($current) ? asset($current) : '' }}"
                 alt="{{ $label }}"
                 class="rounded border {{ empty($current) ? 'd-none' : '' }}"
                 style="max-height:110px;max-width:200px;object-fit:contain;padding:6px;background-image:linear-gradient(45deg,#eee 25%,transparent 25%),linear-gradient(-45deg,#eee 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#eee 75%),linear-gradient(-45deg,transparent 75%,#eee 75%);background-size:16px 16px;background-position:0 0,0 8px,8px -8px,-8px 0;">
            <small id="{{ $fieldId }}-label" class="form-text text-muted {{ empty($current) ? 'd-none' : '' }}">{{ __('Currently uploaded image') }}</small>
        </div>

        <input type="file"
               id="{{ $fieldId }}"
               class="form-control"
               name="{{ $name }}"
               accept="image/*"
               {{ ($required ?? false) ? 'required' : '' }}
               onchange="(function(input){
                   var img = document.getElementById('{{ $fieldId }}-preview');
                   var label = document.getElementById('{{ $fieldId }}-label');
                   if (input.files && input.files[0]) {
                       img.src = URL.createObjectURL(input.files[0]);
                       img.classList.remove('d-none');
                       label.textContent = '{{ __('New image (not saved yet)') }}';
                       label.classList.remove('d-none');
                   }
               })(this)">
    </div>
</div>
