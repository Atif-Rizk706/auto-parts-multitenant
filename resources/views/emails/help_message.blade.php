@component('mail::message')
#  مرحبًا يوجد رسالة مساعدة جديدة من قبل {{ $name }}

. هذه تفاصيل الرسالة:
> {{ $messageContent }}



{{ config('app.name') }}
@endcomponent