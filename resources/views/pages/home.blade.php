@extends('layouts.app')

@section('title', 'Stepvera Parkinson\'s Specialty Center')
@section('meta_description', 'Twin Cities gait labs, DBS follow windows, and therapy slots — so every Parkinson\'s file has an honest next step before medication or device changes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stepvera<br>Parkinson's Specialty</h1>
        <p>Twin Cities gait labs, DBS follow windows, and therapy slots — so every Parkinson\'s file has an honest next step before medication or device changes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a movement consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse Parkinson\'s services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stepvera runs movement-disorder consults, gait lab assessments, DBS programming follow-ups, medication titration clinics, physical/speech therapy coordination, and caregiver education across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['movement-disorder-consult','Movement Consult','Neurology with UPDRS notes.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80'],
                ['gait-lab-assessment','Gait Lab','Timed gait and FOG scoring.','https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=1600&q=80'],
                ['dbs-programming-follow-up','DBS Follow-up','Programming windows tracked.','https://images.unsplash.com/photo-1576091160550-2173dba07ef5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why the Twin Cities refers to Stepvera</h2>
        <p class="lede">A Parkinson\'s specialty center that treats gait scores, DBS notes, and therapy plans as one board — not three portals that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Gait boards that stick</h3>
                <p>Timed-up-and-go and FOG notes live on the assessment job.</p>
            </div>
            <div class="panel">
                <h3>DBS clinics tracked</h3>
                <p>Programming visits share one file with med titration notes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run movement ops</h3>
                <p>Referrals, inventory, invoices, and therapy slots stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stepvera ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Gait visits</div>
                    <div class="metric"><strong>$214k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> DBS checks</div>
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
