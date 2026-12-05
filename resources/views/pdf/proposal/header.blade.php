{{-- Cabecera de cada página: logo a la izquierda, número de propuesta y negocio a la derecha. --}}
<div class="doc-header">
    <table>
        <tr>
            <td><img src="{{ $logo }}" alt="Trepstom"></td>
            <td class="meta">
                <span class="strong" style="color: #1F1416;">Propuesta {{ $document['number'] }}</span><br>
                {{ $document['clientBusiness'] }}
            </td>
        </tr>
    </table>
</div>
