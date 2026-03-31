@php
    $toasts = collect([
        ['key' => 'status', 'class' => 'alert-success', 'message' => session('status')],
        ['key' => 'success', 'class' => 'alert-success', 'message' => session('success')],
        ['key' => 'error', 'class' => 'alert-error', 'message' => session('error')],
        ['key' => 'warning', 'class' => 'alert-warning', 'message' => session('warning')],
        ['key' => 'info', 'class' => 'alert-info', 'message' => session('info')],
    ])->filter(fn ($toast) => filled($toast['message']));
@endphp

@if ($toasts->isNotEmpty())
    <div class="toast toast-bottom toast-end z-[100]" data-toast-container>
        @foreach ($toasts as $toast)
            <div role="alert" data-toast class="alert {{ $toast['class'] }} translate-y-0 opacity-100 shadow-lg transition-all duration-300">
                <span>{{ $toast['message'] }}</span>
            </div>
        @endforeach
    </div>
@endif
