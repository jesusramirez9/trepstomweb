{{-- Documento de propuesta (vista previa en vivo del editor y portal). $document = ProposalDocument. --}}
<article class="flex flex-col gap-6 rounded-md border border-line bg-white p-[clamp(24px,4vw,44px)] text-sm shadow-[0_12px_40px_rgb(94_13_32/0.08)]">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <img src="{{ asset('assets/trepstom-horizontal.svg') }}" alt="Trepstom" class="h-[26px] w-auto">
        <div class="flex flex-col items-end gap-0.5 text-[13px] text-text-2">
            <span class="font-semibold text-ink">{{ $document['number'] }}</span>
            <span>Emitida: {{ $document['issued'] }}</span>
            <span>Válida hasta: {{ $document['validUntil'] }}</span>
        </div>
    </div>

    <div class="flex flex-col gap-1.5">
        <span class="text-xs font-semibold tracking-[0.08em] text-brand-red uppercase">Propuesta tentativa</span>
        <h2 class="m-0 font-display text-[26px] font-semibold tracking-[-0.01em]">{{ $document['planName'] }} para {{ $document['clientBusiness'] }}</h2>
        <span class="text-text-2">Atención: {{ $document['clientName'] }}</span>
    </div>

    <div class="flex flex-col">
        <div class="flex justify-between gap-4 border-b border-ink py-2.5 text-xs font-semibold tracking-[0.06em] text-muted uppercase">
            <span>Concepto</span><span>Monto</span>
        </div>
        <div class="flex justify-between gap-4 border-b border-line py-3">
            <div class="flex flex-col gap-1.5">
                <span class="font-semibold">{{ $document['planName'] }}</span>
                <ul class="m-0 flex list-disc flex-col gap-0.5 pl-4 text-[13px] text-text-2">
                    @foreach ($document['planItems'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <span class="whitespace-nowrap tabular-nums">{{ $document['planPrice'] }}</span>
        </div>
        @foreach ($document['lines'] as $line)
            <div class="flex justify-between gap-4 border-b border-line py-3">
                <span>{{ $line['description'] }}</span>
                <span class="whitespace-nowrap tabular-nums">{{ $line['amount'] }}</span>
            </div>
        @endforeach
        <div class="flex min-w-60 flex-col gap-1.5 self-end pt-3.5">
            <div class="flex justify-between gap-6 text-text-2"><span>Subtotal</span><span class="tabular-nums">{{ $document['subtotal'] }}</span></div>
            @if ($document['discountPercent'] > 0)
                <div class="flex justify-between gap-6 text-text-2"><span>Descuento {{ rtrim(rtrim(number_format($document['discountPercent'], 2), '0'), '.') }}%</span><span class="tabular-nums">− {{ $document['discount'] }}</span></div>
            @endif
            <div class="flex items-baseline justify-between gap-6 border-t border-ink pt-2">
                <span class="font-semibold">Total (pago único)</span>
                <span class="font-display text-2xl font-semibold text-brand-wine tabular-nums">{{ $document['total'] }}</span>
            </div>
        </div>
    </div>

    @if ($document['includeHosting'])
        <div class="flex justify-between gap-4 rounded-[10px] bg-tint px-4 py-3.5 text-brand-wine">
            <span>Administración anual de dominio y hosting</span>
            <span class="font-semibold whitespace-nowrap">{{ $document['hosting'] }}</span>
        </div>
    @endif

    @if ($document['notes'] !== '')
        <p class="m-0 leading-[1.6] whitespace-pre-wrap text-text-2">{{ $document['notes'] }}</p>
    @endif

    <div class="flex flex-wrap justify-between gap-3 border-t border-line pt-4 text-[13px] text-muted">
        <span>{{ config('trepstom.remitente.address') }}</span><span>{{ config('trepstom.whatsapp_visible') }}</span><span>trepstom.com</span>
    </div>
</article>
