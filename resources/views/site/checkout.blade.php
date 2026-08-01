@extends('site.master')
@section('title', 'App | ' . config('app.name'))
@section('content')

    <div class="page-wrapper">
        <div class="checkout shopping">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <script src="https://eu-test.oppwa.com/v1/paymentWidgets.js?checkoutId={{ $id }}" integrity="{integrity}"
                            crossorigin="anonymous"></script>
                        <form action="{{ route('site.payment') }}" class="paymentWidgets" data-brands="VISA MASTER AMEX">
                        </form>

                    </div>
                    <div class="col-md-4">
                        <div class="product-checkout-details">
                            <div class="block">
                                <h4 class="widget-title">Order Summary</h4>
                                @foreach (Auth::user()->carts as $cart)
                                    <div class="media product-card">
                                        <a class="pull-left" href="{{ route('site.product', $cart->product->id) }}">
                                            <img class="media-object"
                                                src="{{ asset('storage/uploads/products/' . $cart->product->image) }}"
                                                alt="Image" />
                                        </a>
                                        <div class="media-body">
                                            <h4 class="media-heading"><a
                                                    href="{{ route('site.product', $cart->product->id) }}">
                                                    {{ $cart->product->trans_name }}</a>
                                            </h4>
                                            <p class="price"> {{ $cart->quantity }} x ${{ $cart->price }}</p>
                                            <span class="remove"> <a
                                                    href="{{ route('site.remove', $cart->id) }}">Remove</a></span>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="discount-code">


                                    <!-- Discount -->
                                    <p>Have a discount? <a href="#">enter it here</a></p>
                                    <hr>
                                    <!-- Totals -->
                                    @php $subtotal = Auth::user()->carts->sum(fn($c) => $c->quantity * $c->price); @endphp
                                    <div class="d-flex justify-content-between">
                                        <span>Subtotal:</span> <span>${{ $subtotal }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Shipping:</span> <span>Free</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <strong>Total</strong> <strong>${{ $subtotal }}</strong>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="coupon-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Enter Coupon Code">
                        </div>
                        <button type="submit" class="btn btn-main">Apply Coupon</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
