<x-mail::message>
# Halo, {{ $user->name }}

Akun Anda baru saja dipakai untuk login ke **{{ config('app.name') }}**.

**Waktu login:** {{ $waktu }}<br>
**Alamat IP:** {{ $ip }}

<x-mail::button :url="route('dashboard')">
Buka Dashboard
</x-mail::button>

Jika ini bukan Anda, segera amankan akun Google Anda.

Salam,<br>
**Tim {{ config('app.name') }}**
</x-mail::message>
