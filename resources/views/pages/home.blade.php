@extends('layouts.app')
@section('title', 'Silverworks')
@section('meta_description', 'Silverworks in Riyadh: For retail in Riyadh, Silverworks uses Store Rating Manager instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Retail</p>
<h1>Store Rating Manager</h1>
<p>Silverworks in Riyadh: For retail in Riyadh, Silverworks uses Store Rating Manager instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverworks keeps</h2>
<p class="lede">These six books are the operating record for Store Rating Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Store Rating Manager</h3><p>Counter, SKU, Aisle, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Store Rating Manager</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverworks</h3><p>Money record, Issued, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Person, Shift, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Store Rating Manager</h3><p>Supplier, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverworks</h3><p>Entry, Owner, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@store-rating-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@store-rating-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
