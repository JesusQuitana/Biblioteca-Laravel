@extends('index')
@section('content')
    <section class="md:container d-flex flex-column gap-4">
        <h2 class="text-center">Books</h2>

        <div class="d-flex gap-12">
            <a class="btn-solid theme-success flex-fill" href="{{route('books.create')}}">Add Book</a>

            <div class="input-group mb-3">
                <label class="input-group-text" for="filter">Select option to filter</label>
                <select class="form-control filter" id="filter">
                    <option value="0">--Select--</option>
                    @foreach ($categories as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <table class="table table-striped table-hover align-middle text-center table-bordered">
            <thead>
                <tr>
                <th scope="col">ID</th>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">Description</th>
                <th scope="col">Year</th>
                <th scope="col">Category</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody id="booksTable">
                @foreach ($books as $book)
                    <tr data-category-id="{{ $book->category_id }}">
                    <th scope="row">{{$book->id}}</th>
                    <td>{{$book->title}}</td>
                    <td>{{$book->author}}</td>
                    <td>{{$book->description}}</td>
                    <td>{{$book->published_year}}</td>
                    <td>{{$book->category->name ?? ''}}</td>
                    <td>
                        <div class="d-flex flex-column gap-4">
                            <a class="btn-solid theme-warning" href="{{route('books.edit', $book)}}">Edit Book</a>
                            <form action="{{route('books.destroy', $book)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn-solid theme-danger">Delete Book</button>
                            </form>
                        </div>
                    </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection

<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('filter');
    const rows = document.querySelectorAll('#booksTable tr[data-category-id]');

    if (!select) return;

    select.addEventListener('change', (e) => {
        const selectCategory = e.target.value;

        rows.forEach((row) => {
            const bookCategory = row.dataset.categoryId;

            if (selectCategory === '0' || selectCategory === '') {
                row.style.display = '';
            } else {
                row.style.display = bookCategory === selectCategory ? '' : 'none';
            }
        });
    });
});
</script>
