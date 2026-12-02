@extends('layouts.app')

@section('title', 'Blockday')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Blockday</h1>
        <p>Blockday paints a block on a date with a start, an end, and the one job inside it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Blocks</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Time Block Planner record.</li><li><strong>Start</strong> — stored on each Time Block Planner record.</li><li><strong>End</strong> — stored on each Time Block Planner record.</li><li><strong>Job</strong> — stored on each Time Block Planner record.</li></ul>
    </div>
</section>
@endsection
