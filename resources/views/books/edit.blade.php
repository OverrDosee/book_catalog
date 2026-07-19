@extends('layout')

@section('content')

<h2>Редактирование книги</h2>

<form method="POST" action="/books/{{ $book->id }}">

@csrf
@method('PUT')

Название

<input
type="text"
name="title"
value="{{ $book->title }}">

<br><br>

Автор

<input
type="text"
name="author"
value="{{ $book->author }}">

<br><br>

Год

<input
type="number"
name="year"
value="{{ $book->year }}">

<br><br>

Описание

<textarea name="description">{{ $book->description }}</textarea>

<br><br>

<button>Сохранить</button>

</form>

@endsection