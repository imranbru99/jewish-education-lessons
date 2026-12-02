@extends('layouts.app')

@section('title', 'Talmudhour')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Talmudhour</h1>
        <p>Talmudhour plans a class, the masechet or the parasha, the teacher, and the question left for next week.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Classes</a></div>
        <ul><li><strong>Class</strong> — recorded on each classes row.</li><li><strong>Text</strong> — recorded on each classes row.</li><li><strong>Teacher</strong> — recorded on each classes row.</li><li><strong>Taught</strong> — recorded on each classes row.</li><li><strong>Next question</strong> — recorded on each classes row.</li><li><strong>Ready</strong> — recorded on each classes row.</li><li><strong>Plan</strong> — recorded on each classes row.</li></ul>
    </div>
</section>
@endsection
