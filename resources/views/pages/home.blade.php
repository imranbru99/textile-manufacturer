@extends('layouts.app')

@section('title', 'Loomwright Textiles')
@section('meta_description', 'Upstate textile mill for knits, wovens, dye, and finish — yarn lots, shade approvals, and cut tickets live on one ops job from sample to bolt.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Loomwright<br>Textiles</h1>
        <p>Upstate textile mill for knits, wovens, dye, and finish — yarn lots, shade approvals, and cut tickets live on one ops job from sample to bolt.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a mill quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse textile lines</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomwright manufactures knit fabrics, woven goods, custom dye lots, finishing & soft hand, cut-ticket prep, and sample yardage for Upstate South Carolina apparel brands.</p>
        <div class="grid-3">
            @foreach([
                ['knit-fabric','Knit Fabric','Jersey and rib with yarn lot notes.','https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80'],
                ['custom-dye-lots','Custom Dye Lots','Lab dips before bulk shade.','https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=1600&q=80'],
                ['finishing-soft-hand','Finishing','Recipes that travel with the bolt.','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Upstate apparel calls Loomwright</h2>
        <p class="lede">Mill teams who treat yarn genealogy, shade labs, and finishing recipes as one documented system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shade before bulk</h3>
                <p>Lab dips get signed before the dye house commits volume.</p>
            </div>
            <div class="panel">
                <h3>Yarn lots logged</h3>
                <p>Fiber and dye lots stay attached to the ERP job.</p>
            </div>
            <div class="panel">
                <h3>Cut-ready bolts</h3>
                <p>Finish and roll notes hand off cleanly to cut-and-sew.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Loomwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Open mill jobs</div>
                    <div class="metric"><strong>$275k</strong> Textile pipeline</div>
                    <div class="metric"><strong>48</strong> Yarn SKUs</div>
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
