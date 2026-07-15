{{--
    Full-page fallback for the bag. Most visitors will never land here —
    the "Bag" trigger in the header opens this same content in a modal
    instead (see bag/_content.blade.php + layouts/app.blade.php). This
    page exists for direct navigation to /bag, no-JS visitors, and as the
    source the modal fetches over AJAX.
--}}
@extends('layouts.app')

@section('title', 'Your bag')

@section('content')
    @include('bag._content', ['cart' => $cart])
@endsection
