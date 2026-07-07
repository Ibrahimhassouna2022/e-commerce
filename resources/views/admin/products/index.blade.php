@extends('admin.master')
@section('title', 'page all products')
 
@section('style')
<style>
    .table td ,
    .tabele th{
        vartical-align:middel
    }
</style>
@stop

@section('content')
    <h2>All Categories</h2>
 @if(session('msg'))
 <div class="alert alert-{{session('type')}}">
    {{session('msg')}}
 </div>
 @endif
     
 <table class="table table-border table-hover ">
<thead class="table-dark text-align='center'">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Image</th>
        <th>Content</th>
        <th>quantity</th>
        <th>price</th>
         <th>sale_price</th>
        <th>user_id</th>
       
        <th>category_id</th>
        <th>Action</th>
    </tr>
</thead>
@foreach ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->trans_name }}</td>
        <td><img src="{{ asset('storage/uploads/products/'. $product->image) }}"width=70 alt=""></td>
        <td>{{ $product->trans_content }}</td>trans_content
        <td>{{ $product->quantity }}</td>
        <td>{{ $product->price }}</td>
        <td>{{ $product->sale_price }}</td>
        <td>{{ $product->user->name}}</td>
        <td>{{ $product->category->trans_name }}</td>
        <td><a href="{{ route('admin.products.edit', $product->id) }}">
                <i class="fas fa-edit"></i></a>

            <form class="d-inline" action="{{ route('admin.products.destroy', $product->id) }}" method="post">
                @csrf
                @method('delete')
                <button onclick="return confirm('Are you confirm this opration?!!')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
            </form>
        </td>

    </tr>
@endforeach

</table>
{{$products->links()}}
@endsection
