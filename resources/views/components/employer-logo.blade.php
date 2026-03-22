@props(['employer', 'width' => 90])
<img src="{{ asset($employer->logo) }}" alt="Company Logo" class="rounded-xl bg-gray-100 overflow-hidden" width="{{ $width }}" />