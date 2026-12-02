@extends('layouts.app')

@section('title', 'Recoverlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Recoverlog</h1>
        <p>Recoverlog marks soreness, sleep, and whether you should train or rest.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Recovery</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Recovery Tracker record.</li><li><strong>Soreness</strong> — stored on each Recovery Tracker record.</li><li><strong>Slept</strong> — stored on each Recovery Tracker record.</li><li><strong>Train today</strong> — stored on each Recovery Tracker record.</li><li><strong>Note</strong> — stored on each Recovery Tracker record.</li></ul>
    </div>
</section>
@endsection
