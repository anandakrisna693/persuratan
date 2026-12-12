<x-mail::message>
    # {{ $subjek }}

    {{ $pesan }}

    <table role="presentation" cellspacing="0" cellpadding="0">
        <tr>
            <td bgcolor="#0d6efd" style="border-radius: 6px;">
                <a href="{{ $bukaSuratUrl }}"
                    style="display: inline-block; padding: 12px 24px; color: #ffffff; text-decoration: none; font-weight: bold;">
                    Buka Surat
                </a>
            </td>
        </tr>
    </table>

    Salam,

    {{ $namaPengirim }}

    @if (!empty($trackingUrl))
        <img src="{{ $trackingUrl }}" width="1" height="1" alt="">
    @endif
</x-mail::message>
