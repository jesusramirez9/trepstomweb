{{--
    Pie fijo a todo el ancho, pegado al borde inferior. En el PDF el número sale del contador de página
    de dompdf; en pantalla llega como $pageLabel ("02 / 05").
--}}
<div class="doc-footer">
    <table>
        <tr>
            <td class="item">{{ config('trepstom.remitente.address') }}</td>
            <td></td>
            <td class="item">{{ config('trepstom.whatsapp_visible') }}</td>
            <td></td>
            <td class="item">trepstom.com</td>
            <td></td>
            <td class="item right strong">
                @isset($pageLabel)
                    {{ $pageLabel }}
                @else
                    <span class="page-number"></span>
                @endisset
            </td>
        </tr>
    </table>
</div>
