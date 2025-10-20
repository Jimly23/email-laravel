<x-mail::message>
@component('mail::message')
# Selamat Datang di {{ config('app.name') }} 🎉

Halo **{{ $user->name ?? 'Pengguna' }}**,  
Terima kasih telah mendaftar!  
Sebelum kamu bisa menggunakan akunmu, mohon verifikasi email dengan menekan tombol di bawah ini:

@component('mail::button', ['url' => $url])
Verifikasi Email Saya
@endcomponent

> Tombol tidak berfungsi? Salin dan tempel tautan berikut di browsermu:  
> {{ $url }}

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
</x-mail::message>
