@extends('layouts.app')

@section('title', __('messages.page_titles.contact') . ' | Núcleo Dental')

@section('content')
<main>
    <x-Contact.ContactForm />
    <x-contact-map /> 
</main>


@endsection