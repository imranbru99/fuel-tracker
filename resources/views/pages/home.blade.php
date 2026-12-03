@extends('layouts.app')
@section('title', 'Fieldline')
@section('meta_description', 'In Manila, Fieldline runs Fuel Tracker as the daily book of the fleet, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Transport</p>
<h1>Fuel Tracker</h1>
<p>In Manila, Fieldline runs Fuel Tracker as the daily book of the fleet, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldline keeps</h2>
<p class="lede">These six books are the operating record for Fuel Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Fuel Tracker</h3><p>Unit, Plate, Delivered, Run note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Fuel Tracker</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldline</h3><p>Money record, Payer, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Person, Role title, Shift, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Fuel Tracker</h3><p>Supplier, Item, Supplier SKU, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldline</h3><p>Entry, Happened, Owner, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@fuel-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@fuel-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
