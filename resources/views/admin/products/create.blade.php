@extends('admin.master')
@section('title', 'page all products')

@section('style')
    <style>
        .table td,
        .tabele th {
            vartical-align: middel
        }
    </style>
@stop
{{-- content
quantity
price
sale_price
user_id
        <td>{{ $product->category->name }}</td>
 --}}
@section('content')
    <h2>Create Product</h2>
    <form class="form "enctype='multipart/form-data' action="{{ route('admin.products.store') }}"method="POST">
        @csrf
        @include('admin.error')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>English Name</label>
                    <input type="text" name="name_en" placeholder="English Name" class ="form-control">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Arapic Name</label>
                    <input type="text" name="name_ar" placeholder="arapic Name" class ="form-control">
                </div>
            </div>
        </div>

            
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>English content</label>
                    <textarea  placeholder="English content" name="content_en" class ="form-control" cols="30" rows="10"></textarea>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Arapic content</label>
                         <textarea  placeholder="arapic content" name="content_ar" class ="form-control" cols="30" rows="10"></textarea>
                    {{-- <textarea   name="content_ar" placeholder="arapic content" class ="form-control"> --}}
                </div>
            </div>
        
        </div>
        
   
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class ="form-control">
        </div>

        <div class="mb-3">
            <label>quantity</label>
            <input type="number" name="quantity" class ="form-control">
        </div>

        <div class="mb-3">
            <label>price</label>
            <input type="number" name="price" class ="form-control">
        </div>
        <div class="mb-3">
            <label>sale_price</label>
            <input type="number" name="sale_price" class ="form-control">
        </div>
        <div class="mb-3">
            <label>Categories</label><br>
            <select name="category_id" class="form-control">
                <option value="">---select category---</option>
                @foreach ($categories as $caetegory)
                    <option value="{{ $caetegory->id }}">{{ $caetegory->trans_name }}</option>
                @endforeach
            </select>
        </div>
                
         <div class="mb-3">
            <label>User-Name</label><br>
            <select name="user_id" class="form-control">
                <option value="">---select category---</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success w-25">Add</button>
    </form>

@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea[name="content_en"]',
            plugins: 'advlist autolink lists link image charmap preview anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media table emoticons template help',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullscreen | forecolor backcolor emoticons',
            menubar: 'file edit view insert format tools table help',
            height: 400,
        });

        tinymce.init({
            selector: 'textarea[name="content_ar"]',
            directionality: 'rtl',
            plugins: 'advlist autolink lists link image charmap preview anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media table emoticons template help',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullscreen | forecolor backcolor emoticons',
            menubar: 'file edit view insert format tools table help',
            height: 400,
        });
    </script>
@endsection

