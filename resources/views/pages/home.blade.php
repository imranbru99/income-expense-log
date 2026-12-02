@extends('layouts.app')

@section('title', 'Flowbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Flowbook</h1>
        <p>Flowbook is a line that is either income or an expense, with a source and a date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Flow</a>
        </div>
        <ul><li><strong>Kind</strong> — stored on each Income Expense Log record.</li><li><strong>Label</strong> — stored on each Income Expense Log record.</li><li><strong>Amount</strong> — stored on each Income Expense Log record.</li><li><strong>Date</strong> — stored on each Income Expense Log record.</li><li><strong>Source</strong> — stored on each Income Expense Log record.</li></ul>
    </div>
</section>
@endsection
