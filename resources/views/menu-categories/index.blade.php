@extends('layouts.app')

@section('title', 'Kategori Menu')

@section('content')
    @include('category-list', [
        'heading' => 'Kategori Menu',
        'routePrefix' => 'menu-categories',
    ])
@endsection