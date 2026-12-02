@extends('layouts.app')

@section('title', 'Integrations')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Integrations</h1>
        <p>Integrations lists a connected service, the status, and the last sync.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Integrations</a>
        </div>
        <ul><li><strong>Service</strong> — stored on each Integration Hub record.</li><li><strong>Status</strong> — stored on each Integration Hub record.</li><li><strong>Last sync</strong> — stored on each Integration Hub record.</li><li><strong>Note</strong> — stored on each Integration Hub record.</li></ul>
    </div>
</section>
@endsection
