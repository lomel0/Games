@extends('layouts.app')

@section('content')

    <h2>Games Catalog</h2>

    @auth
        <div class="mb-3">

            <a href="{{ route('products.create') }}"
               class="btn btn-red">
                Add Game
            </a>

        </div>
    @endauth

    <form method="GET" class="row mb-4">

        <div class="col-md-4">

            <select
                name="category_id"
                class="form-select"
            >

                <option value="">
                    All Categories
                </option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-2">

            <button class="btn btn-red">
                Filter
            </button>

        </div>

    </form>

    <table class="table table-bordered">

        <thead>

        <tr>

            <th>Title</th>
            <th>Description</th>
            <th>Price</th>
            <th>Date Added</th>
            <th>Category</th>
            <th>Actions</th>

        </tr>

        </thead>

        <tbody>

        @forelse($products as $product)

            <tr>

                <td>{{ $product->title }}</td>

                <td>{{ $product->description }}</td>

                <td>${{ number_format($product->price, 2) }}</td>

                <td>{{ $product->date_added }}</td>

                <td>{{ $product->category->name }}</td>

                <td>

                    @auth

                        <a
                            href="{{ route('products.edit',$product) }}"
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <form
                            action="{{ route('products.destroy',$product) }}"
                            method="POST"
                            class="d-inline"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this game?')"
                            >
                                Delete
                            </button>

                        </form>

                    @else

                        <span class="text-muted">
                        Login to manage
                    </span>

                    @endauth

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" class="text-center">
                    No games found.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

@endsection
