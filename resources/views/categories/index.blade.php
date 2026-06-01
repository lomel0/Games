@extends('layouts.app')

@section('content')

    <h2>Categories</h2>

    <a href="{{ route('categories.create') }}"
       class="btn btn-red mb-3">
        Add Category
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>

        @foreach($categories as $category)

            <tr>

                <td>{{ $category->id }}</td>

                <td>{{ $category->name }}</td>

                <td>

                    <a href="{{ route('categories.edit',$category) }}"
                       class="btn btn-warning">
                        Edit
                    </a>

                    <form
                        action="{{ route('categories.destroy',$category) }}"
                        method="POST"
                        class="d-inline"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete this category?')"
                        >
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

    </table>

@endsection
