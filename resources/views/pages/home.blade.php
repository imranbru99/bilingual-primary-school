@extends('layouts.app')

@section('title', 'Duolane Bilingual Primary')
@section('meta_description', 'Duolane connects Dual-Language Admissions, Spanish-English Literacy Block, Biliteracy Assessment, Parent Translation Desk, and Heritage Language Club on one ERP — so transcripts, placements, and teacher notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Duolane<br>Primary</h1>
        <p>Duolane connects Dual-Language Admissions, Spanish-English Literacy Block, Biliteracy Assessment, Parent Translation Desk, and Heritage Language Club on one ERP — so transcripts, placements, and teacher notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a dual-language orientation</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore bilingual primary tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Duolane offers Dual-Language Admissions, Spanish-English Literacy Block, Biliteracy Assessment, Parent Translation Desk, Heritage Language Club, Summer Bilingual Bridge across Miami, Coral Gables, Brickell, Coconut Grove & Miami-Dade.</p>
        <div class="grid-3">
            @foreach([
                ['dual-admissions','Dual-Language Admissions','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['dual-literacy','Spanish-English Literacy Block','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80'],
                ['heritage-club','Heritage Language Club','Enrollment teams can audit progress.','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Miami, Coral Gables, Brickell, Coconut Grove families choose Duolane</h2>
        <p class="lede">A bilingual primary school that treats admissions, homeroom placement, and parent updates as one enrollment — not scattered email threads.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Enrollment with visible milestones</h3>
                <p>Application checklists and document queues post to the guardian portal before homeroom review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to literacy maps</h3>
                <p>Teachers share the same progress map the front office uses for conferences.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready family services</h3>
                <p>Extended day, supplies, and specialty desk notes reference one pupil timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Duolane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>212</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$318k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>16</strong> Class seats open</div>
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
