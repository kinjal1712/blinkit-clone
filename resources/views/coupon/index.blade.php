@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h3>
        Coupons
    </h3>

    <button class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#couponModal">

        Add Coupon

    </button>

</div>

<div class="content-card">

    <table class="table align-middle">

        <thead>

            <tr>

                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Minimum</th>
                <th>Expiry</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($coupons as $coupon)

            <tr>

                <td>

                    <strong>
                        {{ $coupon->code }}
                    </strong>

                </td>

                <td>
                    {{ $coupon->type }}
                </td>

                <td>
                    {{ $coupon->value }}
                </td>

                <td>
                    ₹{{ $coupon->min_amount }}
                </td>

                <td>

                    {{ $coupon->expiry_date }}

                </td>

                <td>

                    @if($coupon->status)

                    <span class="badge bg-success">

                        Active

                    </span>

                    @else

                    <span class="badge bg-danger">

                        Inactive

                    </span>

                    @endif

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

<div class="modal fade"
     id="couponModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="{{ route('coupon.store') }}"
                  method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        Create Coupon

                    </h5>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>
                            Coupon Code
                        </label>

                        <input type="text"
                               name="code"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>
                            Type
                        </label>

                        <select name="type"
                                class="form-control">

                            <option value="fixed">

                                Fixed

                            </option>

                            <option value="percent">

                                Percentage

                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>
                            Value
                        </label>

                        <input type="number"
                               name="value"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>
                            Minimum Amount
                        </label>

                        <input type="number"
                               name="min_amount"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>
                            Expiry Date
                        </label>

                        <input type="date"
                               name="expiry_date"
                               class="form-control">

                    </div>

                    <div class="form-check">

                        <input type="checkbox"
                               name="status"
                               class="form-check-input"
                               checked>

                        <label class="form-check-label">

                            Active

                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">

                        Save Coupon

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection