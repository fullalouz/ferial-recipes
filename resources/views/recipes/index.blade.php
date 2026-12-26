
@extends('layouts.app')

@section('title', 'الوصفات')

@section('content')
    <h1 class="mb-4">وصفاتنا</h1>

    <div class="row">
        @forelse($recipes as $recipe)
            <div class="col-md-4 mb-4">
                <div class="card h-100 {{ $loop->first ? 'border-dark' : '' }}">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ $loop->iteration }}. {{ $recipe['name'] }}
                            @if($recipe['price'] < 50)
                                <span class="badge bg-success">عرض خاص</span>
                            @endif
                        </h5>
                        <p class="card-text text-muted">{{ $recipe['category'] }} &middot; {{ $recipe['time'] }} دقيقة</p>
                        <p class="card-text">{{ $recipe['description'] }}</p>
                        <a href="{{ route('recipes.show', $recipe['id']) }}" class="btn btn-outline-dark">التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <p>لا يوجد عناصر حالياً</p>
        @endforelse
    </div>
@endsection