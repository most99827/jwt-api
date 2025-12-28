@extends('emails.template')

@section('title', 'User Registration')

@section('content')

    <h1>User Registration:</h1>
    Dear {{ $customer->sur_name }} {{ $customer->name }}, <br>
    
    Congratulations! We are thrilled to welcome you to the Zahid. <br>

    Your account has been successfully created, and you can now enjoy all the benefits and features our platform has to offer. <br>
    To get started, simply log in to your account at {{ config('website.url') }} using the email address you provided during registration. <br>

    If you have any questions or need assistance, our friendly customer support team is here to help. You can reach us at {{ config('m3.zahid_email')}} or {{ config('m3.zahid_mobile')}}. <br>
    We're excited to have you on board and look forward to providing you with a top-notch service. <br>

@endsection