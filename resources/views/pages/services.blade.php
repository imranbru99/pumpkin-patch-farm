@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldember runs pick-your-own pumpkins, hayrides, corn maze weekends, school field trips, photo props, and pie-pumpkin crates across central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['pick-your-own','Pick-Your-Own Pumpkins','https://images.unsplash.com/photo-1506919258185-6078bba55d2a?auto=format&fit=crop&w=1600&q=80'],
                ['hayride','Hayride','https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1600&q=80'],
                ['corn-maze','Corn Maze Weekends','https://images.unsplash.com/photo-1567306301408-9b74779a11af?auto=format&fit=crop&w=1600&q=80'],
                ['school-field-trip','School Field Trip','https://images.unsplash.com/photo-1471193945509-9ad0617afabf?auto=format&fit=crop&w=1600&q=80'],
                ['photo-props','Photo Props','https://images.unsplash.com/photo-1444858291040-58f0b73f2fc7?auto=format&fit=crop&w=1600&q=80'],
                ['pie-pumpkin-crate','Pie Pumpkin Crate','https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
