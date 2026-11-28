@extends('layouts.app')

@section('title', 'Fieldember Patch')
@section('meta_description', 'Pick-your-own pumpkins, hayrides, and fall festival weekends near Circleville — field rows, wagon slots, and school groups tracked from booking to checkout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fieldember<br>Patch</h1>
        <p>Pick-your-own pumpkins, hayrides, and fall festival weekends near Circleville — field rows, wagon slots, and school groups tracked from booking to checkout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a fall visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View patch activities</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fieldember runs pick-your-own pumpkins, hayrides, corn maze weekends, school field trips, photo props, and pie-pumpkin crates across central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['pick-your-own','Pick-Your-Own','Labeled jack-o\'-lantern, pie, and mini rows.','https://images.unsplash.com/photo-1506919258185-6078bba55d2a?auto=format&fit=crop&w=1600&q=80'],
                ['hayride','Hayride','Timed wagon loops on fall weekends.','https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1600&q=80'],
                ['school-field-trip','School Field Trip','Weekday groups with wagon + pumpkin bundles.','https://images.unsplash.com/photo-1567306301408-9b74779a11af?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why families pick Fieldember</h2>
        <p class="lede">Growers who rotate varieties, keep wagons on schedule, and price pumpkins by honest size bands.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Variety rows</h3>
                <p>Jack-o\'-lantern, pie, and mini pumpkins labeled so kids know what they are carrying.</p>
            </div>
            <div class="panel">
                <h3>Wagon timing</h3>
                <p>Hayride slots and school groups stay on one schedule.</p>
            </div>
            <div class="panel">
                <h3>ERP checkout</h3>
                <p>Admission bundles, pumpkins, and props sync to inventory.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fieldember ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Weekend bookings</div>
                    <div class="metric"><strong>$74k</strong> Season pipeline</div>
                    <div class="metric"><strong>3.4k</strong> Pumpkins tagged</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
