@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div class="text-center bg-warning-subtle rounded-4 p-5 shadow-sm">
        <div style="font-size: 5rem;">🍲</div>
        <h1 class="fw-bold">أهلاً وسهلاً في وصفاتنا البيتية</h1>
        <p class="lead">أشهى الأكلات البيتية من مطبخنا لمطبخكم، بوصفات سهلة ومجرّبة.</p>
        <a href="{{ route('recipes.index') }}" class="btn btn-dark btn-lg">تصفح الوصفات</a>
    </div>
    @endsection
