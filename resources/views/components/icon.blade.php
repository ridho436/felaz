@props([
    'name' => 'key',
    'class' => 'size-5',
])

@php
    $icons = [
        'key' => '<circle cx="7.5" cy="15.5" r="4.5" /><path d="m10.8 12.2 8-8M17 5.5l2.5 2.5M14.8 7.7l2.5 2.5" />',
        'lock' => '<rect x="4" y="10" width="16" height="11" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3" />',
        'shield-check' => '<path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z" /><path d="m9 12 2 2 4-4" />',
        'shield-lock' => '<path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z" /><rect x="9" y="11" width="6" height="5" rx="1" /><path d="M10.5 11V9.5a1.5 1.5 0 0 1 3 0V11" />',
        'arrow-right' => '<path d="M5 12h14m-6-6 6 6-6 6" />',
        'arrow-left' => '<path d="m15 18-6-6 6-6" />',
        'eye' => '<path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z" /><circle cx="12" cy="12" r="3" />',
        'eye-off' => '<path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3.1 3.9M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.3 0 2.5-.3 3.5-.8" />',
        'document' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" /><path d="M14 3v5h5M9 13h6m-6 4h4" />',
        'chat' => '<path d="M8 10h8m-8 4h5m-9-8h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H9l-5 3v-14a2 2 0 0 1 2-2Z" />',
        'check' => '<path d="m5 13 4 4L19 7" />',
        'check-circle' => '<circle cx="12" cy="12" r="9" /><path d="m8.5 12 2.5 2.5 4.5-5" />',
        'clipboard' => '<rect x="8" y="4" width="8" height="4" rx="1" /><path d="M9 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3" />',
        'alert' => '<circle cx="12" cy="12" r="9" /><path d="M12 8v4.5m0 3h.01" />',
        'send' => '<path d="m4 12 16-8-6 16-3-7-7-1Z" />',
        'user-shield' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13-2v6m3-3h-6" />',
        'message-warning' => '<path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9 9 0 0 1-3.6-.8L4 21l1.4-4A8.4 8.4 0 0 1 3.6 12a8.4 8.4 0 0 1 8.4-8.4 8.4 8.4 0 0 1 9 7.9Z" /><path d="M12 8v4m0 3h.01" />',
        'shield-alert' => '<path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3Z" /><path d="M12 8v4m0 3h.01" />',
        'user-x' => '<circle cx="9" cy="8" r="3" /><path d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20" /><path d="m17 4 4 4m0-4-4 4" />',
        'monitor-chat' => '<rect x="2.5" y="4" width="19" height="13" rx="2" /><path d="M8 21h8m-4-4v4M7 9h10m-10 4h6" />',
        'trash' => '<path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v6m4-6v6" />',
        'plus' => '<path d="M12 5v14M5 12h14" />',
        'info' => '<circle cx="12" cy="12" r="9" /><path d="M12 11v5m0-8h.01" />',
    ];
@endphp

<svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    {!! $icons[$name] ?? '' !!}
</svg>
