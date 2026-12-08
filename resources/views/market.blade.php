@extends('layout')
@section('content')
@php
$heading = request('q') ? 'Results for '.request('q') : ($category ?: ($feed ? ucfirst($feed) : 'All listings'));
if ($city !== null) { $heading .= ' in '.$city; }
$selected = request()->only('q','sort');
$filtered = fn($c,$k) => \App\MarketplaceUrl::browse($c,$k,$feed,$selected);
@endphp
@section('title',request()->routeIs('home') ? 'Local marketplace' : $heading)
@if(request()->routeIs('home'))
<section class="hero"><div class="hero-copy"><span class="eyebrow"><i></i> YOUR LOCAL MARKETPLACE</span><h1>Great finds,<br><em>closer to home.</em></h1><p>Buy, sell, and discover products and services near you.</p>
<form class="search" action="{{ \App\MarketplaceUrl::browse($city,$category,$feed) }}">@foreach(request()->only('sort') as $key=>$value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
@include('icon',['icon'=>'search'])<input name="q" value="{{ request('q') }}" placeholder="What are you looking for?" aria-label="Search listings"><button>Search</button></form></div>
<div class="collage" aria-hidden="true"><span class="orb"></span><span class="spark">✳</span><div class="print print-a"><div class="tape"></div><img src="{{ asset('images/chair.jpg') }}" alt=""><span>Furniture</span></div><div class="print print-b"><div class="tape"></div><img src="{{ asset('images/camera.jpg') }}" alt=""><span>Cameras</span></div><i class="doodle"></i></div></section>
@else
<form class="search" action="{{ \App\MarketplaceUrl::browse($city,$category,$feed) }}">@if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif
@include('icon',['icon'=>'search'])<input name="q" value="{{ request('q') }}" placeholder="Search listings" aria-label="Search listings"><button>Search</button></form>
@endif
<section class="categories"><h2>Browse categories</h2><div class="catrail">
@foreach(config('market') as $label=>$subs)<a class="cat {{ $category===$label?'active':'' }}" href="{{ $filtered($city,$label) }}"><span class="cat-icon tone-{{ $loop->index }}">@include('icon',['icon'=>$label])</span>{{ $label }}</a>@endforeach
</div></section>
<section id="listings"><div class="sectionhead"><div>@if(request()->routeIs('home'))<h2>Fresh listings</h2>@else<h1 class="browse-heading">{{ $heading }}</h1>@endif</div><div class="tools">
<label class="filter-select"><span>City</span>@include('icon',['icon'=>'pin'])<select onchange="location.href=this.value"><option value="{{ $filtered(null,$category) }}" @selected(!$city)>All cities</option>@foreach($cities as $place)<option value="{{ $filtered($place,$category) }}" @selected($city===$place)>{{ $place }}</option>@endforeach</select></label>
<form>@foreach(request()->only('q') as $key=>$v)<input type="hidden" name="{{ $key }}" value="{{ $v }}">@endforeach<label class="filter-select"><span>Sort by</span>@include('icon',['icon'=>'sort'])<select name="sort" onchange="this.form.submit()">@foreach(['latest'=>'Newest first','low'=>'Price: low to high','high'=>'Price: high to low'] as $k=>$v)<option value="{{ $k }}" @selected($sort===$k)>{{ $v }}</option>@endforeach</select></label></form></div></div>
<div class="filterrow"><div class="tabs">@foreach([''=>'All listings','products'=>'Products','services'=>'Services'] as $key=>$tab)<a class="{{ ($feed??'')===$key?'on':'' }}" href="{{ \App\MarketplaceUrl::browse($city,$category,$key,$selected) }}">{{ $tab }}</a>@endforeach</div>@if($category || $city || request('q'))<a href="{{ route('listings.index') }}">Clear filters</a>@endif</div>
<div class="cards">@forelse($listings as $item)<a class="card" href="{{ \App\MarketplaceUrl::listing($item) }}"><div class="cardpic">@if($item->image)<img src="{{ asset($item->image) }}" alt="{{ $item->name }}">@else@include('icon',['icon'=>$item->category])@endif<span class="type">{{ $item->type }}</span></div><div class="cardbody"><div class="overline">{{ $item->category }}</div><h3>{{ $item->name }}</h3><strong>₹{{ number_format($item->price,fmod((float)$item->price,1.0)?2:0) }}</strong><div class="meta">@include('icon',['icon'=>'pin']) {{ $item->area }}, {{ $item->city }}</div></div></a>@empty<p class="empty">No listings match your selection. <a href="{{ route('listings.index') }}">Browse all listings</a></p>@endforelse</div>
<div class="pages">@if($listings->previousPageUrl())<a href="{{ $listings->previousPageUrl() }}">Previous</a>@endif @if($listings->nextPageUrl())<a href="{{ $listings->nextPageUrl() }}">Next</a>@endif</div></section>@endsection
