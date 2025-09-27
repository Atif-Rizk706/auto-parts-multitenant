@component('mail::message')
# مرحبًا {{ $name }}

شكرًا لتواصلك معنا. هذه تفاصيل رسالتك:
> {{ $messageContent }}

وهذا هو ردنا على رسالتك:
> {{ $responseMessage }}

إذا كان لديك أي استفسارات إضافية، لا تتردد في التواصل معنا.

شكرًا لك،

{{ config('app.name') }}
@endcomponent