@extends('admin.master')
@section('title', 'page all categories')


@section('content')
    <h2>Create Categorie</h2>
    <form class="form "enctype='multipart/form-data'
     action="{{ route('admin.categories.update', $category->id) }}"method="POST">
        @csrf
        @method('patch')
        @include('admin.error')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>English Name</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $category->name_en) }}" class ="form-control">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Arapic Name</label>
                    <input type="text" value="{{ old('name_ar',$category->name_ar) }}" name="name_ar"
                        class ="form-control">
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class ="form-control">
            <img src="{{ asset('storage/uploads/categories/' . $category->image) }}"width=70 alt="">
        </div>
        <div class="mb-3">
            <label>Parent</label><br>
            <select name="parent_id" class="form-control">
                <option value="" {{ is_null($category->parent_id) ? 'selected' : '' }}>
                    -- No Parent (Main Category) --
                </option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                {{ $parent->trans_name ?? 'No Name' }}
                    </option>
                @endforeach

            </select>
        </div>
        <button class="btn btn-success w-25">Update</button>

    </form>

@endsection
