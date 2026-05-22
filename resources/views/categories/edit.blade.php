@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-body">

        <h3 class="mb-4">
            Edit Category
        </h3>

        <form action="{{ route('category.update',$category->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>
                    Category Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $category->name }}">

            </div>

            <div class="mb-3">

                <label>
                    New Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control">

            </div>

            @if($category->image)

            <img src="{{ asset('categories/'.$category->image) }}"
                 width="100"
                 class="mb-3">

            @endif
            <br>
            <button class="btn btn-success">

                Update Category

            </button>

        </form>

    </div>

</div>

@endsection