@extends('layouts.app')

@section('content')

    <h2>Edit Game</h2>

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('products.update',$product) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Game Title</label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $product->title) }}"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="4"
                required
            >{{ old('description', $product->description) }}</textarea>

        </div>

        <div class="mb-3">

            <label>Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                value="{{ old('price', $product->price) }}"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Date Added</label>

            <input
                type="date"
                name="date_added"
                value="{{ old('date_added', $product->date_added) }}"
                class="form-control"
                required
            >

        </div>

        <div class="mb-3">

            <label>Category</label>

            <select
                name="category_id"
                class="form-select"
            >

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

        </div>

        <button class="btn btn-red">
            Update Game
        </button>

    </form>

@endsection
