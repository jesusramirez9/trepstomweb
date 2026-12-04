@php
    $columns = 'grid-cols-[minmax(0,1.8fr)_minmax(0,0.9fr)_minmax(0,1.6fr)_90px_120px_minmax(0,1.5fr)]';
@endphp

<section class="flex max-w-[1200px] flex-col gap-5">
    <x-admin.page-header title="Clientes" :subtitle="$totalClients.' registrados'">
        <x-slot:actions>
            @can('create', \App\Models\Proposal::class)
                <x-admin.button variant="secondary" wire:click="openQuick">Propuesta rápida</x-admin.button>
            @endcan
            <x-admin.button wire:click="openCreate">Nuevo cliente</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap items-center gap-3">
        <x-admin.input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Buscar por nombre, negocio o correo"
            aria-label="Buscar clientes"
            class="max-w-[380px] flex-[1_1_280px] px-3.5"
        />
        <div class="flex flex-wrap gap-1.5">
            <x-admin.chip wire:click="filterByRubro('')" :active="$rubro === ''">Todos</x-admin.chip>
            @foreach ($rubros as $option)
                <x-admin.chip wire:key="rubro-{{ $option->value }}" wire:click="filterByRubro('{{ $option->value }}')" :active="$rubro === $option->value">{{ $option->label() }}</x-admin.chip>
            @endforeach
        </div>
    </div>

    <x-admin.table wire:loading.class="opacity-60" wire:target="search,filterByRubro">
        <x-admin.table.head :columns="$columns">
            <span>Cliente</span><span>Rubro</span><span>Contacto</span><span>Propuestas</span><span>Estado</span><span>Dominio</span>
        </x-admin.table.head>

        @forelse ($this->clients as $client)
            @php($service = $client->services->first())
            <x-admin.table.row :columns="$columns" :href="route('admin.clients.show', $client)" wire:key="client-{{ $client->id }}">
                <div class="flex min-w-0 flex-col gap-0.5">
                    <span class="truncate text-[15px] font-semibold">{{ $client->business_name }}</span>
                    <span class="truncate text-muted">{{ $client->contact_name }}</span>
                </div>
                <span class="text-text-2">{{ $client->rubro->label() }}</span>
                <div class="flex min-w-0 flex-col gap-0.5 text-text-2">
                    <span class="truncate">{{ $client->email ?? '—' }}</span>
                    <span class="tabular-nums">{{ $client->phone }}</span>
                </div>
                <span class="text-text-2 tabular-nums">{{ $client->proposals_count }}</span>
                <x-admin.pill :tone="$client->status->tone()">{{ $client->status->label() }}</x-admin.pill>
                <div class="flex min-w-0 flex-col gap-0.5">
                    @if ($service)
                        <span class="truncate font-semibold">{{ $service->domain }}</span>
                        <span class="text-xs {{ $service->status()->textClass() }}">{{ $service->type->label() }} · vence {{ \App\Services\Formato::date($service->expires_on) }}</span>
                    @else
                        <span class="font-semibold">Sin asignar</span>
                    @endif
                </div>
            </x-admin.table.row>
        @empty
            <x-admin.empty-state>No hay clientes que coincidan con la búsqueda.</x-admin.empty-state>
        @endforelse
    </x-admin.table>

    <x-admin.modal wire:model="showCreateModal" title="Nuevo cliente">
        <form wire:submit="save" class="flex flex-col gap-3.5">
            @include('livewire.admin.clients.partials.contact-fields', ['prefix' => 'form'])

            <div class="flex flex-col gap-3 border-t border-line pt-3.5">
                <span class="font-display text-base font-semibold">Dominio y hosting</span>
                @include('livewire.admin.clients.partials.service-fields', ['prefix' => 'form'])
            </div>

            <div class="flex flex-wrap justify-end gap-2.5 pt-1.5">
                <x-admin.button variant="outline" size="base" x-on:click="$wire.showCreateModal = false">Cancelar</x-admin.button>
                <x-admin.button type="submit" size="base">Guardar cliente</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

    <x-admin.modal wire:model="showQuickModal" title="Propuesta para un prospecto" subtitle="Para alguien que aún no te escribió desde la web. Solo necesitas su nombre y negocio.">
        <form wire:submit="saveQuick" class="flex flex-col gap-3.5">
            <x-admin.field label="Nombre" name="quick.contact_name">
                <x-admin.input wire:model="quick.contact_name" placeholder="Nombre y apellido" />
            </x-admin.field>
            <x-admin.field label="Negocio" name="quick.business_name">
                <x-admin.input wire:model="quick.business_name" placeholder="Nombre del negocio" />
            </x-admin.field>
            <x-admin.field label="Rubro" name="quick.rubro">
                <x-admin.select wire:model="quick.rubro">
                    @foreach ($rubros as $option)
                        <option value="{{ $option->value }}">{{ $option->label() }}</option>
                    @endforeach
                </x-admin.select>
            </x-admin.field>

            <div class="flex flex-wrap justify-end gap-2.5 pt-1.5">
                <x-admin.button variant="outline" size="base" x-on:click="$wire.showQuickModal = false">Cancelar</x-admin.button>
                <x-admin.button type="submit" size="base">Crear y armar propuesta</x-admin.button>
            </div>
        </form>
    </x-admin.modal>
</section>
