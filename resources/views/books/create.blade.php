@extends('layout')

@section('content')
    <h1>Новая книга</h1>
    <p><a href="{{ route('books.index') }}">← К списку</a></p>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        @include('books._form')
        <button type="submit">Сохранить</button>
    </form>
@endsection
