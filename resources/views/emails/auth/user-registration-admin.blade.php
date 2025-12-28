@extends('emails.template')

@section('title', 'User Registration')

@section('content')

    <h1>User Registration:</h1>
    Dear Admin, <br>
    
    Online user registration request received, please verify and create customer in M3. <br>

    Customer name: {{ $customer->sur_name }} {{ $customer->name }} <br>
    Region: {{ $customer->address->region->description??'' }} <br>
    City: {{ $customer->address->city->description??'' }} <br>
    Telephone: {{ $customer->phone }} <br>

@endsection