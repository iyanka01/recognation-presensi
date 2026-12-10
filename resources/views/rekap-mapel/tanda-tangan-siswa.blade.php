<div class="signature-section detail-signatures" aria-label="Tanda tangan">
    <p class="signature-date">{{ filled($tempatTandaTangan ?? null) ? $tempatTandaTangan . ', ' : '' }}{{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
    <table role="presentation">
        <tr>
            <td><p>Siswa</p></td>
            <td><p>{{ $jabatanPenandatangan }}</p></td>
        </tr>
        <tr>
            <td colspan="2"><div class="sig-space"></div></td>
        </tr>
        <tr>
            <td><p class="signature-name">{{ ($tampilkanNamaSiswa ?? true) ? $siswa->nama_lengkap : '' }}</p></td>
            <td>
                <p class="signature-name">{{ $penandatangan?->nama_lengkap }}</p>
                @if($penandatangan?->nip)
                    <p class="signature-id">NRY/NIP {{ $penandatangan->nip }}</p>
                @endif
            </td>
        </tr>
    </table>
</div>
