@extends('layouts.master')

@section('titolo')
    Laravel comics
@endsection

@php
    $comics = config('comics');
    // dd($comics);
@endphp

@section('contenuto')
    <div class="container">
        <div class="row row-cols-3">
            @foreach ($comics as $comic)
                <div class="col p-3">
                    <div class="card h-100">
                        <div class="card-title">
                            <h3 class="d-flex justify-content-center mt-2">{{ $comic['title'] }}</h3>
                        </div>
                        <div class="card-body">
                            <div class="container">
                                <img src="{{ $comic['thumb'] }}" alt="{{ $comic['title'] }}">
                            </div>
                            <p id="description" class="m-3">{{ $comic['description'] }}</p>
                            <div class="d-flex gap-2">
                                <p class="fw-bold">Writers:</p>
                                <p>{{ implode(', ', array_slice($comic['writers'], 0, 3)) }}</p>
                            </div>


                            <div class="d-flex justify-content-center">
                                <h2>{{ $comic['price'] }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
