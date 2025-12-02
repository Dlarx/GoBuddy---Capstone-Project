@extends('layouts.app')

@section('content')
<div class="about-page">

    <!-- Hero Section -->
    <section id="discover" class="min-h-[80vh] flex flex-col justify-center items-center text-center bg-white text-gray-900 px-6 py-20">
        <h1 class="text-4xl md:text-5xl font-bold mb-8">
            Discover Lipa – rich history, vibrant culture, and warm-hearted people
        </h1>
        <a href="{{ route('home') }}"
           class="bg-[#800000] text-white px-10 py-3 rounded-full font-semibold text-lg hover:bg-[#a00000] transition duration-300">
           Discover
        </a>
        <div class="mt-10">
            <img src="{{ asset('images/tagline.jpg') }}" 
                 alt="#EatPrayLoveLipa" 
                 class="w-full max-w-[450px] mx-auto">
        </div>
    </section>

    <!-- Tourism Office -->
    <section id="tourism" class="min-h-screen flex flex-col md:flex-row items-center justify-center gap-10 bg-[#800000] text-white px-6 py-16">
        <!-- Left: Text -->
        <div class="md:w-1/2 text-center md:text-left max-w-2xl">
            <h2 class="text-4xl font-bold mb-6">Lipa City Culture Arts and Tourism</h2>
            <p class="text-lg leading-relaxed">
                Dedicated to preserving the city’s rich and diverse culture, heritage, arts, history, and promoting
                Lipa’s vibrant tourism scene. The city tourism office conducts programs, partnerships, and initiatives
                that showcase the best of Lipa City — from its cultural heritage and arts & crafts to its warm-hearted
                people and creative community.
            </p>
        </div>

        <!-- Right: Image -->
        <div class="md:w-1/2 flex justify-center">
            <img src="{{ asset('images/tourism.png') }}" 
                alt="Lipa City Tourism Culture and Arts Office" 
                class="rounded-xl shadow-2xl w-full max-w-[620px] bg-white p-4 transition-transform duration-300 hover:scale-105">
        </div>
    </section>

    <!-- Partnerships -->
    <section id="partnerships" class="min-h-screen flex flex-col md:flex-row justify-center items-center gap-10 bg-white text-gray-800 px-6 py-16">
        <!-- Left: Image -->
        <div class="md:w-1/2 flex justify-center order-2 md:order-1">
            <img src="{{ asset('images/partnership.jpg') }}" 
                 alt="Partnerships" 
                 class="rounded-xl shadow-2xl w-full max-w-[620px] transition-transform duration-300 hover:scale-105">
        </div>

        <!-- Right: Text -->
        <div class="md:w-1/2 text-center md:text-left max-w-2xl order-1 md:order-2">
            <h2 class="text-4xl font-bold mb-6">Partnership with Lipa City Culture Arts and Tourism</h2>
            <p class="text-lg leading-relaxed">
                GoBuddy was designed to promote the beauty and culture of Lipa City. 
                Through partnerships with the local government and the Tourism Office, 
                the platform aims to strengthen local businesses, increase visitor engagement, 
                and showcase the heart of Lipa’s culture to the world.
            </p>
        </div>
    </section>

<!-- Team -->
<section id="team" class="min-h-screen bg-[#800000] text-white px-6 py-20 flex flex-col items-center">
    <section id="team" class="min-h-screen bg-[#800000] text-white px-6 py-20">
        <!-- Header Row -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-16 px-4 md:px-12">
            <h2 class="text-3xl md:text-4xl font-bold">Our Team</h2>
            <p class="text-base md:text-lg text-gray-200 mt-2 md:mt-0">Get to know the individuals behind GoBuddy</p>
        </div>

        <!-- Team Strip -->
        <div class="flex flex-wrap justify-center gap-12 px-4 md:px-12">
            <!-- Gerald -->
            <div class="w-64 text-center">
                <img src="{{ asset('images/gerald.jpg') }}" 
                    alt="Gerald Diasanta" 
                    class="rounded-lg shadow-lg mb-4 w-full h-[400px] object-center object-cover hover:scale-105 transition-transform duration-300">
                <h3 class="font-semibold text-lg">Gerald Diasanta</h3>
                <p class="text-sm text-gray-200">Developer</p>
            </div>

            <!-- Lei -->
            <div class="w-64 text-center">
                <img src="{{ asset('images/lei.jpg') }}" 
                    alt="Lei Charles Doria" 
                    class="rounded-lg shadow-lg mb-4 w-full h-[400px] object-center object-cover hover:scale-105 transition-transform duration-300">
                <h3 class="font-semibold text-lg">Lei Charles Doria</h3>
                <p class="text-sm text-gray-200">Project Documenter</p>
            </div>

            <!-- Zaki -->
            <div class="w-64 text-center">
                <img src="{{ asset('images/zaki.jpg') }}" 
                    alt="Ivan Zaki Ilana" 
                    class="rounded-lg shadow-lg mb-4 w-full h-[400px] object-center object-cover hover:scale-105 transition-transform duration-300">
                <h3 class="font-semibold text-lg">Ivan Zaki Ilana</h3>
                <p class="text-sm text-gray-200">UI/UX Designer</p>
            </div>
        </div>
    </section>
</section>    
</div>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function(e) {
            e.preventDefault();
            const targetId = this.getAttribute("href");
            const target = document.querySelector(targetId);
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 70,
                    behavior: "smooth"
                });
            }
        });
    });
    </script>
@endsection
