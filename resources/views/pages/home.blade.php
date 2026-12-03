@extends('layouts.app')
@section('title', 'Goldenloft')
@section('meta_description', 'Goldenloft keeps Review Manager Salon on one screen so a salon and wellness team in Johannesburg can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Salon and wellness</p>
<h1>Review Manager Salon</h1>
<p>Goldenloft keeps Review Manager Salon on one screen so a salon and wellness team in Johannesburg can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenloft keeps</h2>
<p class="lede">These six books are the operating record for Review Manager Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Review Manager Salon</h3><p>Service, Stylist, Retail added, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Review Manager Salon</h3><p>Account, Contact, Opened, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenloft</h3><p>Payer, Net, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Role title, Hired, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Review Manager Salon</h3><p>Item, Next delivery, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenloft</h3><p>Witness, File reference, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@review-manager-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@review-manager-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
