@component('mail::message')

<h3 style="text-align:center;color:black;font-size:26px;">Hello {{ $user->name }}</h3>
<p style="text-align:center;">Please click on the button below to reset the password.</p>

@component('mail::button', ['url' => url('reset/' .$user->remember_token)])
Reset Password
@endcomponent

<p style="text-align:center;">In case of any issues recovering password, please contact us.</p>

<div class="appname-mail" style="text-align:center;">
{{ config('app.name') }}
</div>
@endcomponent