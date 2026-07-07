@extends('admin.master')
@section('title', 'page all categories')
 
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
        <th>image</th>
        <th>Parent</th>
        <th>Action</th>
    </tr>
</thead>
@foreach ($products  as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td><img src="{{ asset('uploads/products/'.$product->image) }}"width=70 alt=""></td>
        <td>{{ $product->parent_id }}</td>
        <td><a href="{{ route('admin.products.restore', $product->id) }}">
                <i class="fas fa-edit"></i></a>

            <form class="d-inline" action="{{ route('admin.products.delete', $product->id) }}" method="post">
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
