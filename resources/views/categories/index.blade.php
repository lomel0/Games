@extends('layouts.app')

@section('content')

    <h2>Categories</h2>

    @auth
        <a href="{{ route('categories.create') }}"
           class="btn btn-red mb-3">
            Add Category
        </a>
    @endauth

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

                    @auth

                        <a href="{{ route('categories.edit',$category) }}"
                           class="btn btn-warning btn-sm">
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
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Deleting this category will also delete all games in it. Continue?')"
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

        @endforeach

    </table>

@endsection
