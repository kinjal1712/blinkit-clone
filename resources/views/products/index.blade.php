@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>
        Products
    </h3>

    <a href="{{ route('product.create') }}"
       class="btn btn-success">

        Add Product

    </a>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead class="table-success">

                <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Sku</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Brand</th>
                    <th>Variants</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th width="180">Action</th>

                </tr>

            </thead>


            <tbody>

                @foreach($products as $product)

                <tr>

                    <td>
                        {{ $product->id }}
                    </td>

                    <td>

                        @if($product->image)

                        <img src="{{ asset('products/'.$product->image) }}"
                             width="70"
                             height="70"
                             style="object-fit:cover;">

                        @endif

                    </td>

                    <td>
                        {{ $product->name }}
                    </td>

                    <td>
                        {{ $product->sku }}
                    </td>

                    <td>
                        {{ $product->category->name }}
                    </td>

                    <td>
                        {{ $product->Subcategory?->name }}
                    </td>

                    <td>
                        {{ $product->brand }}
                    </td>

                    <td>
                        @foreach($product->variants as $variant)
                        <span class="badge bg-light text-dark border mb-1">
                            {{ $variant->label }} 
                        </span>
                        @endforeach
                    </td>

                    <td>
                        ₹ {{ $product->variants->min('price') ?? 0 }}
                    </td>

                    <td>

                        @if($product->variants->sum('stock') >0)

                        <span class="badge bg-success">

                            In Stock

                        </span>

                        @else

                        <span class="badge bg-danger">

                            Out Of Stock

                        </span>

                        @endif

                    </td>

                    <td>
                        @if($product->status==1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Draft</span>
                        @endif
                    </td>

                    <td>

                        <a href="{{ route('product.edit',$product->id) }}"
                           class="btn btn-primary btn-sm">

                            Edit

                        </a>

                        <form id="delete-form-{{ $product->id }}"
                              action="{{ route('product.destroy',$product->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="button"
                                    onclick="confirmDelete(
                                    'delete-form-{{ $product->id }}'
                                    )"
                                    class="btn btn-danger btn-sm">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection