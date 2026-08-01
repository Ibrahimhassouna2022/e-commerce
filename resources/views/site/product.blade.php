@extends('site.master')
@section('title', $product->trans_name . '|' . config('app.name'))
@section('styles')
    <style>
        /* Star Rating styling */
        .rate {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        .rate input[type="radio"] {
            display: none;
        }

        .rate label {
            font-size: 32px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.15s ease-in-out, transform 0.15s ease-in-out;
            margin: 0;
            line-height: 1;
        }

        .rate label:hover {
            transform: scale(1.2);
        }

        .rate input[type="radio"]:checked~label {
            color: #ffb400;
        }

        .rate:hover label {
            color: #ccc;
        }

        .rate label:hover,
        .rate label:hover~label {
            color: #ffcc00;
        }
    </style>
@endsection
@section('content')
    <section class="single-product">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <ol class="breadcrumb">
                        <li><a href="{{ route('site.index') }}">Home</a></li>
                        <li><a href="{{ route('site.shop') }}">Shop</a></li>
                        <li class="active">{{ $product->trans_name }}</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <ol class="product-pagination text-right">
                        @if (isset($next) && $next)
                            <li>
                                <a href="{{ route('site.product', $next->id) }}">
                                    <i class="tf-ion-ios-arrow-left"></i> Next
                                </a>
                            </li>
                        @endif
                        @if (isset($prev) && $prev)
                            <li>
                                <a href="{{ route('site.product', $prev->id) }}">
                                    Preview <i class="tf-ion-ios-arrow-right"></i>
                                </a>
                            </li>
                        @endif
                    </ol>
                </div>


            </div>
            <div class="row mt-20">
                <div class="col-md-5">
                    <img class="img-responsive" width="100%"
                        src="{{ asset('storage/uploads/products/' . $product->image) }}" alt="product-img" />
                    <div class="single-product-slider">
                        <div id='carousel-custom' class='carousel slide' data-ride='carousel'>
                            <div class='carousel-outer'>
                                <!-- me art lab slider -->
                                <div class='carousel-inner '>
                                    <div class='item active'>
                                        <img src='images/shop/single-products/product-1.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-1.jpg" />
                                    </div>
                                    <div class='item'>
                                        <img src='images/shop/single-products/product-2.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-2.jpg" />
                                    </div>

                                    <div class='item'>
                                        <img src='images/shop/single-products/product-3.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-3.jpg" />
                                    </div>
                                    <div class='item'>
                                        <img src='images/shop/single-products/product-4.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-4.jpg" />
                                    </div>
                                    <div class='item'>
                                        <img src='images/shop/single-products/product-5.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-5.jpg" />
                                    </div>
                                    <div class='item'>
                                        <img src='images/shop/single-products/product-6.jpg' alt=''
                                            data-zoom-image="images/shop/single-products/product-6.jpg" />
                                    </div>

                                </div>

                                <!-- sag sol -->
                                <a class='left carousel-control' href='#carousel-custom' data-slide='prev'>
                                    <i class="tf-ion-ios-arrow-left"></i>
                                </a>
                                <a class='right carousel-control' href='#carousel-custom' data-slide='next'>
                                    <i class="tf-ion-ios-arrow-right"></i>
                                </a>
                            </div>

                            <!-- thumb -->
                            <ol class='carousel-indicators mCustomScrollbar meartlab'>
                                <li data-target='#carousel-custom' data-slide-to='0' class='active'>
                                    <img src='images/shop/single-products/product-1.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='1'>
                                    <img src='images/shop/single-products/product-2.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='2'>
                                    <img src='images/shop/single-products/product-3.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='3'>
                                    <img src='images/shop/single-products/product-4.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='4'>
                                    <img src='images/shop/single-products/product-5.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='5'>
                                    <img src='images/shop/single-products/product-6.jpg' alt='' />
                                </li>
                                <li data-target='#carousel-custom' data-slide-to='6'>
                                    <img src='images/shop/single-products/product-7.jpg' alt='' />
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="single-product-details">
                        @if (session('msg'))
                            <div class="aler  alert-success">{{session('msg')}}</div>
                        @endif
                        <h2>{{ $product->trans_name }}</h2>
                        <p class="product-price">${{ $product->sale_price ? $product->sale_price : $product->price }}</p>

                        <p class="product-description mt-20">
                            {{ Str::words(strip_tags($product->trans_content), 30, '...') }}
                        </p>



                        {{-- <div class="color-swatches">
                            <span>color:</span>
                            <ul>
                                <li>
                                    <a href="#!" class="swatch-violet"></a>
                                </li>
                                <li>
                                    <a href="#!" class="swatch-black"></a>
                                </li>
                                <li>
                                    <a href="#!" class="swatch-cream"></a>
                                </li>
                            </ul>
                        </div>
                        <div class="product-size">
                            <span>Size:</span>
                            <select class="form-control">
                                <option>S</option>
                                <option>M</option>
                                <option>L</option>
                                <option>XL</option>
                            </select>
                        </div> --}}

                       @auth
                        <form action="{{route('site.add-to-cart',$product->id)}}"method="post">
                            @csrf
                                 <div class="product-category">
                            <span>Category:</span>
                            <ul>
                                <li><a href="{{route('site.category',$product->category_id)}}">{{ $product->category->trans_name }}</a></li>
                                <li><a href="product-single.html">Soap</a></li>
                            </ul>
                        </div>
                        <div class="product-quantity">
                            <span>Quantity:</span>
                            <div class="product-quantity-slider">
                                <input id="product-quantity" type="text" value="0" name="quantity">
                            </div>
                        </div>

                        <button class="btn btn-main mt-20">Add To Cart</button>
                        </form>
                        @endAuth
                   
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <div class="tabCommon mt-20">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#details" aria-expanded="true">Details</a>
                            </li>
                            <li class=""><a data-toggle="tab" href="#reviews" aria-expanded="false">Reviews
                                    {{ $product->reviews->count() }}</a></li>
                        </ul>
                        <div class="tab-content patternbg">
                            <div id="details" class="tab-pane fade active in">
                                <h4>Product Description</h4>
                                <p> {!! $product->trans_content !!}
                                </p>
                            </div>
                            <div id="reviews" class="tab-pane fade">
                                <div class="post-comments">
                                    <ul class="media-list comments-list m-bot-50 clearlist">
                                        @foreach ($product->reviews as $review)
                                            <li class="media">

                                                <a class="pull-left" href="#!">
                                                    <img class="media-object comment-avatar"
                                                        src="https://ui-avatars.com/api/?
												name={{ $review->user->name }}   alt=""
                                                        width="50" height="50" />
                                                </a>

                                                <div class="media-body">
                                                    <div class="comment-info">
                                                        <h4 class="comment-author">
                                                            <a href="#!">{{ $review->user->name }}</a>

                                                        </h4>
                                                        <time datetime="2013-04-06T13:53">
                                                            {{ $review->created_at->format('F d, Y') }},
                                                            at {{ $review->created_at->format('h:i a') }}
                                                        </time>
                                                        <a class="comment-button" href="#!"><i
                                                                class="tf-ion-star"></i>{{ $review->star }}</a>
                                                    </div>

                                                    <p>
                                                        {{ $review->comment }}
                                                    </p>
                                                </div>

                                            </li>
                                        @endforeach


                                    </ul>
                                    @if (Auth::check())
                                        <h4>Post New Review</h4>
                                        <form action="{{ route('site.review', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                                            <div class="form-group">
                                                <label style="font-weight: 600; display: block; margin-bottom: 5px;">Your
                                                    Rating</label>
                                                <div class="rate">
                                                    <input type="radio" id="star5" name="star"
                                                        value="5" />
                                                    <label for="star5" title="5 stars">★</label>
                                                    <input type="radio" id="star4" name="star"
                                                        value="4" />
                                                    <label for="star4" title="4 stars">★</label>
                                                    <input type="radio" id="star3" name="star"
                                                        value="3" />
                                                    <label for="star3" title="3 stars">★</label>
                                                    <input type="radio" id="star2" name="star"
                                                        value="2" />
                                                    <label for="star2" title="2 stars">★</label>
                                                    <input type="radio" id="star1" name="star"
                                                        value="1" />
                                                    <label for="star1" title="1 star">★</label>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <textarea name="comment" placeholder="Write review here..." class="form-control" cols="5" rows="5"
                                                    required></textarea>
                                            </div>
                                            <button class="btn btn-main">Submit</button>
                                        </form>
                                    @else
                                        <p>to able to add comment you should <a href="{{ route('login') }}">
                                                login</a></p>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="products related-products section">
        <div class="container">
            <div class="row">
                <div class="title text-center">
                    <h2>Related Products</h2>
                </div>
            </div>
            <div class="row">
                @foreach ($related as $rel_product)
                    <div class="col-md-3">
                        <div class="product-item">
                            <div class="product-thumb">
                                @if ($rel_product->sale_price)
                                    <span class="bage">Sale</span>
                                @endif
                                <img class="img-responsive"
                                    src="{{ asset('storage/uploads/products/' . $rel_product->image) }}"
                                    alt="product-img" />
                            </div>
                            <div class="product-content">
                                <h4><a
                                        href="{{ route('site.product', $rel_product->id) }}">{{ $rel_product->trans_name }}</a>
                                </h4>
                                @if ($rel_product->sale_price)
                                    <del class="price">${{ $rel_product->price }}</del>
                                    <p class="price">${{ $rel_product->sale_price }}</p>
                                @else
                                    <p class="price">${{ $rel_product->price }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@stop
