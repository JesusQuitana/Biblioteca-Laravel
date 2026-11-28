@extends('index')
@section('content')
    <section class="md:container d-flex flex-column gap-4">
        <h2 class="text-center">Add Category</h2>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                        <div class="alert theme-primary align-items-center" role="alert">
                        <p>{{$error}}</p>
                    </div>
                @endforeach
            @endif
        <form action="{{route('categories.update', $category)}}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Name</label>
                <input type="text" class="form-control" id="title" aria-describedby="title" name="name" value="{{old('name', $category->name)}}">
            </div>
            <button type="submit" class="btn-solid theme-primary">Submit</button>
            <a href="{{route('categories.index')}}" class="btn-solid theme-warning">Volver</a>
        </form>
    </section>
@endsection
