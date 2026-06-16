@extends('layout')

@section('content')
    <h1>Редактирование: {{ $book->title }}</h1>
    <p><a href="{{ route('books.index') }}">← К списку</a></p>

    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books._form', ['book' => $book])
        <button type="submit">Сохранить</button>
    </form>
@endsection
