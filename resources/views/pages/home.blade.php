@extends('layouts.app')
@section('title', 'Fieldpoint')
@section('meta_description', 'Education Extra at Fieldpoint is how a Addis Ababa desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Local business</p>
<h1>Education Extra</h1>
<p>Education Extra at Fieldpoint is how a Addis Ababa desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldpoint keeps</h2>
<p class="lede">These six books are the operating record for Education Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Extra</h3><p>Job title, Booked for, Charge, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Extra</h3><p>Account, Phone, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldpoint</h3><p>Reference, Chase on, Currency, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Station, Skill, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Extra</h3><p>Supplier contact, Minimum order, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldpoint</h3><p>Entry, Happened, Time, Owner</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
