<aside
    id="admin-sidebar"
    x-bind:class="navOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex h-screen w-[236px] flex-none -translate-x-full flex-col border-r border-line bg-white px-3.5 py-[22px] transition-transform duration-200 lg:sticky lg:top-0 lg:z-auto lg:translate-x-0!"
>
    <div class="flex items-start justify-between gap-2">
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="mx-2 mb-1.5 self-start">
            <img src="{{ asset('assets/trepstom-horizontal.svg') }}" alt="Trepstom" class="h-7 w-auto">
        </a>
        <button type="button" x-on:click="navOpen = false" class="-mt-1 cursor-pointer rounded-full p-1.5 text-muted hover:text-brand-red lg:hidden" aria-label="Cerrar menú">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
    </div>
    <span class="mx-2 mb-[22px] text-xs font-semibold tracking-[0.08em] text-muted uppercase">Panel de administración</span>

    <nav class="flex flex-col gap-1" aria-label="Menú principal">
        @foreach ($navigation as $item)
            <a
                href="{{ route($item['route']) }}"
                wire:navigate
                wire:key="nav-{{ $item['route'] }}"
                @if ($item['active']) aria-current="page" @endif
                @class([
                    'flex items-center justify-between gap-2.5 rounded-[10px] px-3 py-[11px] text-[15px] font-semibold transition-colors hover:bg-tint',
                    'bg-tint text-brand-wine' => $item['active'],
                    'text-ink' => ! $item['active'],
                ])
            >
                <span>{{ $item['label'] }}</span>
                @if ($item['badge'])
                    <span class="flex h-[22px] min-w-[22px] items-center justify-center rounded-full bg-brand-red px-[7px] text-xs text-white">{{ $item['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="mt-auto flex flex-col gap-2.5 border-t border-line px-2 pt-4">
        <div class="flex items-center gap-2.5">
            <x-admin.avatar :name="$user->name" />
            <div class="flex min-w-0 flex-col">
                <span class="truncate text-sm font-semibold">{{ $user->name }}</span>
                <span class="truncate text-xs text-muted">{{ $user->adminRole()?->label() }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full cursor-pointer rounded-[10px] border border-line-strong bg-white px-3 py-[9px] text-sm font-semibold text-ink transition-colors hover:border-brand-red hover:text-brand-red">
                Cerrar sesión
            </button>
        </form>
    </div>
</aside>
