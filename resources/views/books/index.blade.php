@extends('layout')

@section('content')
    <h1>Книги</h1>
    <p><a href="{{ route('books.create') }}">Добавить книгу</a></p>

    @if ($books->isEmpty())
        <p>Книг пока нет.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Год</th>
                    <th>Описание</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ $book->year }}</td>
                        <td>{{ Str::limit($book->description, 80) }}</td>
                        <td class="actions">
                            <a href="{{ route('books.edit', $book) }}">Изменить</a>
                            <form class="inline" method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
