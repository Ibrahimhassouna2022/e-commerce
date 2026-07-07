@extends('admin.master')
@section('title', 'page all categories')

@section('style')
    <style>
        .table td,
        .tabele th {
            vartical-align: middel
        }
    </style>
@stop

@section('content')
    <h2>Create Categorie</h2>
    <form class="form "enctype='multipart/form-data' action="{{ route('admin.categories.store') }}"method="POST">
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

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class ="form-control">
        </div>
        <div class="mb-3">
            <label>Parent</label><br>
            <select name="parent_id" class="form-control">
                <option value="">---select parent---</option>
                @foreach($categories as $category)
                 <option value="{{$category->id}}">{{$category->trans_name}}</option>
                 @endforeach
            </select>
         </div>
         <button class="btn btn-success w-25">Add</button>
    </form>

@endsection
