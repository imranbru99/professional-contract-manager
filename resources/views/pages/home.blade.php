@extends('layouts.app')
@section('title', 'Clearfield')
@section('meta_description', 'In Nairobi, Clearfield runs Professional Contract Manager as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Professional services</p>
<h1>Professional Contract Manager</h1>
<p>In Nairobi, Clearfield runs Professional Contract Manager as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Clearfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Clearfield keeps</h2>
<p class="lede">These six books are the operating record for Professional Contract Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Contract Manager</h3><p>Matter, Opened, Hours, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Contract Manager</h3><p>Account, Contact, Owner, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Clearfield</h3><p>Payer, Issued, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Role title, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Contract Manager</h3><p>Item, Pack quantity, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Clearfield</h3><p>Owner, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Clearfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-contract-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-contract-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
