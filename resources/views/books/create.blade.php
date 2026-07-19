@extends('layout')

@section('content')

<h2>Добавить книгу</h2>

@if($errors->any())

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

@endif

<form method="POST" action="/books">

@csrf

Название

<input type="text" name="title">

<br><br>

Автор

<input type="text" name="author">

<br><br>

Год

<input type="number" name="year">

<br><br>

Описание

<textarea name="description"></textarea>

<br><br>

<button>Сохранить</button>

</form>

@endsection