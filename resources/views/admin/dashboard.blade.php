@extends('layouts.app')

@section('title', 'Admin Dashboard · Student Book Exchange')

@section('content')
<section class="hero">
    <h1>Admin Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}. Admin tools will appear here.</p>
</section>
@endsection