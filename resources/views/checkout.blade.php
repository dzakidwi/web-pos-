@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Checkout</h2>

    @foreach($cart as $item)
        <div>
            {{ $item['name'] }} - Rp {{ number_format($item['price']) }}
        </div>
    @endforeach

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <button type="submit">Bayar Sekarang</button>
    </form>
</div>
@endsection