{!! !empty($atas) ? e($atas) : '&nbsp;' !!}
<br>{{ $pejabat->jabatan }}
<br><br><br><br><br>
{{ $pejabat->nama }}
<br>NIP {{ $pejabat->nip ?: '-' }}