@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-body">

        <h3 class="mb-4">
            Add Category
        </h3>

        <form action="{{ route('category.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>
                    Category Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}">
                    
                    @error('name')

                        <div class="text-danger">

                            {{ $message }}

                        </div>

                    @enderror

            </div>

            <div class="mb-3">

                <label>
                    Category Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       value="{{ old('image') }}">

                        @error('image')

                        <div class="text-danger">

                            {{ $message }}

                        </div>

                        @enderror

            </div>

            <button class="btn btn-success">

                Save Category

            </button>

        </form>

    </div>

</div>

@endsection