@extends('layouts.app')
@section('title', 'Ivoryhouse')
@section('meta_description', 'Delivery Tracker Manufacturing is the operating desk Ivoryhouse uses in Dhaka for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Manufacturing</p>
<h1>Delivery Tracker Manufacturing</h1>
<p>Delivery Tracker Manufacturing is the operating desk Ivoryhouse uses in Dhaka for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryhouse keeps</h2>
<p class="lede">These six books are the operating record for Delivery Tracker Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Delivery Tracker Manufacturing</h3><p>Stop, Route, Window start, Good quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Delivery Tracker Manufacturing</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryhouse</h3><p>Payer, Issued, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Role title, Shift, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Delivery Tracker Manufacturing</h3><p>Item, Supplier SKU, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryhouse</h3><p>Owner, Location, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@delivery-tracker-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@delivery-tracker-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
