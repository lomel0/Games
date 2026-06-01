@extends('layouts.app')

@section('content')

    <h2>Add Category</h2>

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('categories.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                required
            >

        </div>

        <button class="btn btn-red">
            Save
        </button>

    </form>

@endsection
