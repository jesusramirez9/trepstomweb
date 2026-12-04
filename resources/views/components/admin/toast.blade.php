{{--
    Aviso flotante. Desde Livewire: $this->dispatch('toast', message: 'Borrador guardado');
    Tras una redirección: session()->flash('toast', '...').
--}}
<div
    x-data="{
        message: @js(session('toast')),
        timer: null,
        show(message) {
            this.message = message;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.message = null, 2600);
        },
    }"
    x-init="if (message) show(message)"
    x-on:toast.window="show($event.detail.message ?? $event.detail[0]?.message ?? $event.detail)"
    x-show="message"
    x-transition.opacity
    x-cloak
    role="status"
    aria-live="polite"
    class="fixed bottom-6 left-1/2 z-60 -translate-x-1/2 rounded-full bg-ink px-5 py-3 text-sm font-medium text-white"
    x-text="message"
></div>
