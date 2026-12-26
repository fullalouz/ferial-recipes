@extends('layouts.app')

@section('title', $recipe['name'])

@section('content')
    <h1>{{ $recipe['name'] }}</h1>
    <p class="text-muted">{{ $recipe['category'] }} &middot; {{ $recipe['time'] }} دقيقة &middot; {{ $recipe['price'] }} شيكل</p>
    <p>{{ $recipe['description'] }}</p>

    <h4>المقادير</h4>
    <p>{{ $recipe['ingredients'] }}</p>

    <h4>طريقة التحضير</h4>
    <p>{{ $recipe['steps'] }}</p>

    <a href="{{ route('recipes.index') }}" class="btn btn-outline-dark">رجوع للقائمة</a>
@endsection
