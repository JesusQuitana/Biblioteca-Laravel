@extends('../index')
@section('content')

    <section class="md:container d-flex flex-column align-center align-items-center gap-4" style="max-width: 90%; margin-top: 20px">
        <h2>Virtual Library</h2>
        <div class="card" style="max-width: 320px">
            <img src="{{asset('img/lbrary.webp')}}" class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title text-center">Wacht Books</h4>
                    <p class="card-text text-center">Browse our extensive catalog of books here</p>
                    <a href="{{route('books.index')}}" class="btn-solid theme-accent">Lets fun a book!</a>
                </div>
        </div>
    </section>

@endsection
