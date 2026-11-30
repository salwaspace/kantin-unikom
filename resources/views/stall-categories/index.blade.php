@extends('layouts.app')

@section('title', 'Kategori Stan')

@section('content')
    @include('category-list', [
        'heading' => 'Kategori Stan',
        'routePrefix' => 'stall-categories',
    ])
@endsection