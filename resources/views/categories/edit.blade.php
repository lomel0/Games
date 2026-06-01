@extends('layouts.app')

@section('content')

    <h2>Edit Category</h2>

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
        action="{{ route('categories.update',$category) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Name</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                class="form-control"
                required
            >

        </div>

        <button class="btn btn-red">
            Update
        </button>

    </form>

@endsection
