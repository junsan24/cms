@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'is-invalid text-sm text-red-600 dark:text-red-400 space-y-1 invalid-feedback']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
