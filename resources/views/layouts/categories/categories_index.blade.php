@extends('index')
@section('content')
    <section class="lg:container d-flex flex-column gap-4">
        <h2 class="text-center">Categories</h2>

        <a class="btn-solid theme-success" href="{{route('categories.create')}}">Add Category</a>

        <table class="table table-striped table-hover align-middle text-center table-bordered" style="table-layout: fixed">
            <thead>
                <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                    <th scope="row">{{$category->id}}</th>
                    <td>{{$category->name}}</td>
                    <td>
                        <div class="d-flex flex-row gap-4">
                            <a class="btn-solid theme-warning" href="{{route('categories.edit', $category)}}">Edit Book</a>
                            <form action="{{route('categories.destroy', $category)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn-solid theme-danger">Delete Category</button>
                            </form>
                        </div>
                    </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
