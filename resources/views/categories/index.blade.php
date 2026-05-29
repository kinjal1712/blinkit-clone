@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>
        Categories
    </h3>

    <a href="{{ route('category.create') }}"
       class="btn btn-success">

        Add Category

    </a>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#subcategoryModal" type="button">+ Add Subcategory</button>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle admin-table">

            <thead class="admin-table-head">

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Subcategory</th>
                    <th>
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($categories as $category)

                <tr>

                    <td>
                        {{ $category->id }}
                    </td>

                    <td>

                        @if($category->image)

                        <img src="{{ asset('categories/'.$category->image) }}"
                             width="80"
                             height="80"
                             style="object-fit:cover;">

                        @endif

                    </td>

                    <td>
                        {{ $category->name }}
                    </td>

                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $category->subcategories->count() }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            <a href="{{ route('category.edit',$category->id) }}"
                            class="btn btn-primary btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form id="delete-form-{{ $category->id }}"
                                action="{{ route('category.destroy',$category->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        onclick="confirmDelete(
                                        'delete-form-{{ $category->id }}'
                                        )"
                                        class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>
    </div>

</div>
<div class="modal fade"
     id="subcategoryModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    Add Subcategory

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">

                </button>

            </div>

            <form action="{{ route('subcategory.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">

                        <label>
                            Category
                        </label>

                        <select name="category_id"
                                class="form-control">

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}">

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>
                            Subcategory Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>
                            Image
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">

                        Save Subcategory

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection