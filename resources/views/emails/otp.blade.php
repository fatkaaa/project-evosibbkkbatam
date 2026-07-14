<x-mail::message>
# Halo, {{ $voterName }}

Terima kasih telah berpartisipasi dalam e-Voting.
Gunakan kode OTP berikut untuk memverifikasi email Anda dan melanjutkan voting:

<x-mail::panel>
# {{ $otp }}
</x-mail::panel>

Kode OTP ini bersifat rahasia. **Jangan berikan kode ini kepada siapa pun.**

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
