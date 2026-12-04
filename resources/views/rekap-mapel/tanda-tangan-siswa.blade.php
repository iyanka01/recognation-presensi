@php
    $wali = $siswa->kelas?->waliKelas;
@endphp

<div class="signature-section detail-signatures" aria-label="Tanda tangan">
    <p class="signature-date">{{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
    <table role="presentation">
        <tr>
            <td><p>Siswa</p></td>
            <td><p>Mengetahui, Wali Kelas</p></td>
        </tr>
        <tr>
            <td colspan="2"><div class="sig-space"></div></td>
        </tr>
        <tr>
            <td><p class="signature-name">{{ $siswa->nama_lengkap }}</p></td>
            <td>
                <p class="signature-name">{{ $wali?->nama_lengkap }}</p>
                @if($wali?->nip)
                    <p class="signature-id">NRY/NIP {{ $wali->nip }}</p>
                @endif
            </td>
        </tr>
    </table>
</div>
