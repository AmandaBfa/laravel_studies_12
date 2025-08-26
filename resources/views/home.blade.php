@extends('layouts.main_layout')
@section('content')

    @can('create', App\Models\Post::class)
        <div class="container my-3">
            <div class="row">
                <div class="col">
                    <a href="{{ route('post_create') }}" class="btn btn-primary">Create Post</a>
                </div>
            </div>
        </div>
    @endcan

    @if ($posts->count() == 0)
        <div class="my-5 opacity-50">
            No posts found.
        </div>
    @else
        <div class="container">
            <div class="row">
                <div class="col">
                    @foreach ($posts as $post)
                        {{-- o cod dessa maneria consegue controlar o que pode ser apresentado e o que não pode --}}
                        {{-- o div so será reinderizado se o can devolver true --}}
                        @can('view', $post)
                            <x-post-component :post="$post" />
                            {{-- esses : serve para dizer ao Blade: “O que estou passando aqui é PHP, não uma string literal”. 
                            Aqui o Blade entende que você está passando a variável PHP $post para dentro da prop post do componente. --}}
                        @endcan
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
