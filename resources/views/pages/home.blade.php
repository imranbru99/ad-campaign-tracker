@extends('layouts.app')
@section('title', 'Brightfield')
@section('meta_description', 'Brightfield in Santiago: For professional services in Santiago, Brightfield uses Ad Campaign Tracker instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Professional services</p>
<h1>Ad Campaign Tracker</h1>
<p>Brightfield in Santiago: For professional services in Santiago, Brightfield uses Ad Campaign Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightfield keeps</h2>
<p class="lede">These six books are the operating record for Ad Campaign Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Ad Campaign Tracker</h3><p>Matter, Opened, Hours, Billable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Ad Campaign Tracker</h3><p>Account, Contact, Owner, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightfield</h3><p>Payer, Issued, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Role title, Shift, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Ad Campaign Tracker</h3><p>Item, Supplier SKU, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightfield</h3><p>Owner, Location, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@ad-campaign-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@ad-campaign-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
