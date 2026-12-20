@props(['visible' => false])
{{-- overflow-hidden wajib agar truncate bekerja di dalam table-fixed.
     Pakai :visible="true" untuk sel yang berisi dropdown non-teleport agar tidak terpotong. --}}
<td {{ $attributes->class(['px-4 py-4 align-middle', $visible ? 'overflow-visible' : 'overflow-hidden']) }}>{{ $slot }}</td>