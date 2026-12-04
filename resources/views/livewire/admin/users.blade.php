<section class="flex max-w-[1000px] flex-col gap-5">
    <x-admin.page-header title="Usuarios y permisos" subtitle="Cada usuario ve solo los módulos que permite su rol.">
        <x-slot:actions>
            <x-admin.button wire:click="openInvite">Invitar usuario</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-col rounded-2xl border border-line bg-white p-[22px]">
        <h2 class="m-0 mb-2 font-display text-lg font-semibold">Equipo</h2>
        @foreach ($users as $user)
            <div wire:key="user-{{ $user->id }}" class="flex flex-wrap items-center gap-x-4 gap-y-2.5 border-t border-line-soft py-3.5">
                <x-admin.avatar :name="$user->name" class="bg-tint! text-brand-wine!" />
                <div class="flex min-w-0 flex-[1_1_200px] flex-col gap-0.5">
                    <span class="text-[15px] font-semibold">{{ $user->name }}</span>
                    <span class="truncate text-[13px] text-muted">{{ $user->email }}</span>
                </div>
                @if ($user->is_owner)
                    <span class="py-2 text-sm font-semibold">Administrador (titular)</span>
                @else
                    <x-admin.select
                        class="w-auto py-2"
                        aria-label="Rol de {{ $user->name }}"
                        wire:change="changeRole({{ $user->id }}, $event.target.value)"
                    >
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected($user->adminRole() === $role)>{{ $role->label() }}</option>
                        @endforeach
                    </x-admin.select>
                @endif
                @if ($user->status === \App\UserStatus::Invitado)
                    <button type="button" wire:click="resendInvite({{ $user->id }})" class="cursor-pointer text-[13px] font-semibold text-brand-red hover:text-brand-wine">Reenviar invitación</button>
                @endif
                <x-admin.pill :tone="$user->status->tone()">{{ $user->status->label() }}</x-admin.pill>
            </div>
        @endforeach
    </div>

    <div class="flex flex-col overflow-x-auto rounded-2xl border border-line bg-white p-[22px]">
        <h2 class="m-0 mb-3 font-display text-lg font-semibold">Permisos por rol</h2>
        <div class="flex min-w-[520px] flex-col">
            <div class="grid grid-cols-[minmax(0,1fr)_repeat(3,110px)] gap-2 border-b border-line py-2.5 text-xs font-semibold tracking-[0.06em] text-muted uppercase">
                <span>Permiso</span>
                @foreach ($roles as $role)
                    <span class="text-center">{{ $role->label() }}</span>
                @endforeach
            </div>
            @foreach ($permissions as $permission)
                <div wire:key="permission-{{ $permission->value }}" class="grid grid-cols-[minmax(0,1fr)_repeat(3,110px)] items-center gap-2 border-b border-line-soft py-3 text-sm">
                    <span>{{ $permission->label() }}</span>
                    @foreach ($roles as $role)
                        <div class="flex justify-center">
                            <input
                                type="checkbox"
                                class="size-[18px] cursor-pointer accent-brand-red disabled:cursor-default"
                                aria-label="{{ $permission->label() }} · {{ $role->label() }}"
                                @checked(in_array($permission->value, $matrix[$role->value], true))
                                @disabled($role === \App\AdminRole::Administrador)
                                wire:click="togglePermission('{{ $role->value }}', '{{ $permission->value }}')"
                            >
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
        <span class="pt-3 text-[13px] text-muted">El rol Administrador siempre tiene todos los permisos. Los cambios se aplican al instante a todo el equipo.</span>
    </div>

    <x-admin.modal wire:model="showInvite" title="Invitar usuario" subtitle="Recibirá un correo para crear su contraseña.">
        <form wire:submit="invite" id="invite-form" class="flex flex-col gap-3.5">
            <x-admin.field label="Nombre" name="name">
                <x-admin.input wire:model="name" autocomplete="off" />
            </x-admin.field>
            <x-admin.field label="Correo" name="email">
                <x-admin.input type="email" wire:model="email" autocomplete="off" inputmode="email" />
            </x-admin.field>
            <x-admin.field label="Rol" name="role">
                <x-admin.select wire:model="role">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </x-admin.select>
            </x-admin.field>
        </form>

        <x-slot:footer>
            <x-admin.button variant="outline" size="base" x-on:click="$wire.showInvite = false">Cancelar</x-admin.button>
            <x-admin.button type="submit" form="invite-form" size="base">Enviar invitación</x-admin.button>
        </x-slot:footer>
    </x-admin.modal>
</section>
