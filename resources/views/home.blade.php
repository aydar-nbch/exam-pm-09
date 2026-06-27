@extends('layouts.app')

@section('title', 'Главная')

@section('content')

<section class="slider-section">
    <div class="container">
        <h2 class="section-title">Добро пожаловать.</h2>
        <div class="slider-container">
            <div class="slides">
                <div class="slide active"><img src="{{ asset('img/slider-1.jpg') }}" alt="Слайд 1"></div>
                <div class="slide"><img src="{{ asset('img/slider-2.jpg') }}" alt="Слайд 2"></div>
                <div class="slide"><img src="{{ asset('img/slider-3.jpg') }}" alt="Слайд 3"></div>
            </div>
            <button class="slider-btn prev" onclick="moveSlide(-1)">❮</button>
            <button class="slider-btn next" onclick="moveSlide(1)">❯</button>
        </div>
    </div>
</section>


<script>
    let currentSlide = 0;
    function moveSlide(n) {
        const slides = document.querySelectorAll('.slide');
        if(slides.length === 0) return;
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + n + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    setInterval(() => moveSlide(1), 5000);
</script>
@endsection

