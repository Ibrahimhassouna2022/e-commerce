@extends('site.master')
@section('title', 'App | ' . config('app.name'))
@section('content')

    <div class="page-wrapper">
        <div class="cart shopping">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2">
                        <div class="block">
                            <div class="product-list">
                                <form method="post" action="{{route('site.update_cart')}}">
                                  @csrf
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="">Item Name</th>
                                                <th class="">Item Quantity</th>
                                                <th class="">Item Price</th>
                                                <th class="">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $total = 0;
                                            @endphp
                                            @foreach (Auth::user()->carts as $cart)
                                                <tr class="">
                                                    <td class="">
                                                        <div class="product-info">
                                                            <img width="80"
                                                                src="{{ asset('storage/uploads/products/' . $cart->product->image) }}" />
                                                            <a
                                                                href="{{ route('site.product', $cart->product_id) }}">{{ $cart->product->trans_name }}</a>
                                                        </div>
                                                    </td>
                                                    <td class=""><input type="number" style="width:50px"
                                                            name="qyt[{{$cart->product_id}}]" value="{{ $cart->quantity }}" id="">
                                                    </td>
                                                    <td class="">${{ $cart->price }}</td>
                                                    <td class="">
                                                        <a class="product-remove" href="{{route('site.remove',$cart->id)}}">Remove</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            
                                                    @php
                                                    $total += $cart->quantity * $cart->price ;
                                                @endphp
                                        </tbody>
                                        <tfoot>
                                          <tr><th colspan="2">Total</th>
                                          <th colspan="2">{{$total}}</th></tr>
                                        </tfoot>
                                    </table>
                                    <button class="btn btn-main full-right">Update Cart</button>
                                    <a href="{{route('site.checkout')}}" class="btn btn-main pull-right">Checkout</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
