@extends('layouts.app')
@section('title', 'Fuel Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Manila, Fieldline runs Fuel Tracker as the daily book of the fleet, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Fuel Tracker</h3><p>Unit, Plate, Delivered, Run note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Fuel Tracker</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldline</h3><p>Money record, Payer, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Person, Role title, Shift, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Fuel Tracker</h3><p>Supplier, Item, Supplier SKU, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldline</h3><p>Entry, Happened, Owner, Closed</p></div></a></div>
</div></section>
@endsection
