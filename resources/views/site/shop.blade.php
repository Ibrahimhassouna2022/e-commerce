@extends('site.master')
@section('title','App | '.config('app.name'))
@section('content')


<section class="products section">
	<div class="container">
		<div class="row">
		 @foreach ($products as $product)
			 <div class="col-md-4">
				<div class="product-item">
					<div class="product-thumb">
						@if ($product->sale_price)
							<span class="bage">Sale</span>
						@endif
						<img class="img-responsive"
							src="{{ asset('storage/uploads/products/' . $product->image) }}"
							alt="product-img" />
					</div>
					<div class="product-content">
						<h4><a href="{{ route('site.product', $product->id) }}">{{ $product->trans_name }}</a></h4>
						@if ($product->sale_price)
							<del class="price">${{ $product->price }}</del>
							<p class="price">${{ $product->sale_price }}</p>
						@else
							<p class="price">${{ $product->price }}</p>
						@endif
					</div>
				</div>
			 </div>
		 @endforeach
		</div>
		<div class="row text-center">
			{{ $products->links() }}
		</div>
	</div>
</section>

@endsection