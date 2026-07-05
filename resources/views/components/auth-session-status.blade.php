@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-4 font-medium text-sm text-clinic-green bg-clinic-softgreen rounded-lg px-4 py-3']) }}>
        {{ $status }}
    </div>
@endif