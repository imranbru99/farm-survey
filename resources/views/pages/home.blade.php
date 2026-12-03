@extends('layouts.app')
@section('title', 'Driftpost')
@section('meta_description', 'In Istanbul, Driftpost runs Farm Survey as the daily book of the farm, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Agriculture</p>
<h1>Farm Survey</h1>
<p>In Istanbul, Driftpost runs Farm Survey as the daily book of the farm, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Survey</h3><p>Field, Crop or herd, Field note, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Survey</h3><p>Account, Contact, Account note, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftpost</h3><p>Money record, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Person, Shift, Phone, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Survey</h3><p>Supplier, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftpost</h3><p>Entry, Time, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
