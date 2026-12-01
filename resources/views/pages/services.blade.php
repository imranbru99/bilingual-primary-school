@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Duolane offers Dual-Language Admissions, Spanish-English Literacy Block, Biliteracy Assessment, Parent Translation Desk, Heritage Language Club, Summer Bilingual Bridge across Miami, Coral Gables, Brickell, Coconut Grove & Miami-Dade.</p>
        <div class="grid-3">
            @foreach([
                ['dual-admissions','Dual-Language Admissions','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['dual-literacy','Spanish-English Literacy Block','https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80'],
                ['biliteracy-assess','Biliteracy Assessment','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['parent-translation','Parent Translation Desk','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['heritage-club','Heritage Language Club','https://images.unsplash.com/photo-1523249283034-e62a2b8f3458?auto=format&fit=crop&w=1600&q=80'],
                ['bilingual-summer','Summer Bilingual Bridge','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
