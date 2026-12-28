@php
$blok = 'pages.admin.reports.partials.ttd-blok';
$kepsek = $penandatangan['kepala_sekolah'];
$waka = $penandatangan['waka_kesiswaan'];
$katu = $penandatangan['ka_tu'];
$tempatTanggal = $kota . ', ' . $tanggal;
$mengetahui = ($mengetahui ?? true) ? 'Mengetahui,' : null;
@endphp
<figure class="table-footer">
    <table>
        <tbody>
            @if ($bertingkat ?? false)
            <tr>
                <td>@include($blok, ['pejabat' => $waka, 'atas' => null])</td>
                <td>@include($blok, ['pejabat' => $katu, 'atas' => $tempatTanggal])</td>
            </tr>
            <tr>
                <td class="head" colspan="2">
                    <div>@include($blok, ['pejabat' => $kepsek, 'atas' => $mengetahui])</div>
                </td>
            </tr>
            @else
            <tr>
                <td>@include($blok, ['pejabat' => $kepsek, 'atas' => $mengetahui])</td>
                <td>@include($blok, ['pejabat' => $waka, 'atas' => null])</td>
                <td>@include($blok, ['pejabat' => $katu, 'atas' => $tempatTanggal])</td>
            </tr>
            @endif
        </tbody>
    </table>
</figure>