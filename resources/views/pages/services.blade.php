@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Loomwright manufactures knit fabrics, woven goods, custom dye lots, finishing & soft hand, cut-ticket prep, and sample yardage for Upstate South Carolina apparel brands.</p>
        <div class="grid-3">
            @foreach([
                ['knit-fabric','Knit Fabric','https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80'],
                ['woven-goods','Woven Goods','https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=1600&q=80'],
                ['custom-dye-lots','Custom Dye Lots','https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1600&q=80'],
                ['finishing-soft-hand','Finishing & Soft Hand','https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80'],
                ['cut-ticket-prep','Cut-Ticket Prep','https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1600&q=80'],
                ['sample-yardage','Sample Yardage','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=80'],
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
