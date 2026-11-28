@extends('index')
@section('content')
    <section class="md:container d-flex flex-column gap-4">
        <h2 class="text-center">Add Books</h2>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                        <div class="alert theme-primary align-items-center" role="alert">
                        <p>{{$error}}</p>
                    </div>
                @endforeach
            @endif
        <form action="{{route('books.update', $book)}}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" aria-describedby="title" name="title" value="{{old('title', $book->title)}}">
            </div>
            <div class="mb-3">
                <label for="author" class="form-label">Author</label>
                <input type="text" class="form-control" id="author" aria-describedby="author" name="author" value="{{old('author', $book->author)}}">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" cols="30" rows="10" class="form-control" aria-describedby="description">{{old('description', $book->description)}}</textarea>
            </div>
            <div class="mb-3">
                <label for="published_year" class="form-label">Published Year</label>
                <input type="date" class="form-control" id="published_year" aria-describedby="published_year" name="published_year" value="{{old('published_year', $book->published_year)}}">
            </div>
            <div class="input-group mb-3" style="margin-top: 20px">
                <label class="input-group-text" for="inputGroupSelect01">Select a Category</label>
                <select class="form-control" id="inputGroupSelect01" name="category_id" value="{{old('categroy_id', $book->category_id)}}">
                    <option value="0">--Select--</option>
                    @foreach ($categories as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-solid theme-primary">Submit</button>
            <a href="{{route('books.index')}}" class="btn-solid theme-warning">Volver</a>
        </form>
    </section>
@endsection
