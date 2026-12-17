@extends('layouts.app', ['title' => 'Sayfa bulunamadı | ' . config('site.name'), 'navLight' => true])

@section('content')
<section class="err">
    <div>
        @include('partials.wheel', ['class' => 'wheel--err'])
        <h1>404</h1>
        <p>Bu yol bir yere çıkmıyor. Aradığınız sayfa taşınmış ya da hiç olmamış olabilir.</p>
        <a class="btn btn--light" href="{{ route('home') }}">Ana sayfaya dön</a>
    </div>
</section>
@endsection
