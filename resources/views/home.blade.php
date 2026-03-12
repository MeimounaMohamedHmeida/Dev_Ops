@extends('layouts.app')

@section('content')

<div class="relative h-screen">
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover">
        <source src="{{ asset('img/medical.MOV') }}" type="video/mp4">
    </video>

    <nav class="fixed top-0 left-0 w-full z-50 bg-medicalBlue/80 backdrop-blur-md shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <h1 class="text-white font-bold text-lg leading-none">AL HIMMA MEDICAL</h1>
                        <p class="text-gray-200 text-xs">Votre santé, notre priorité</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-4">
                    <a href="#accueil" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium">Accueil</a>
                    <a href="#apropos" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium">À propos</a>
                    <a href="#produits" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium">Nos produits</a>
                    <a href="#contact" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                    <a href="{{ route('admin.index') }}" class="bg-medicalRed text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-700">
                        Admin
                    </a>
                </div>

                <button id="menu-btn" class="md:hidden text-white text-3xl">
                    <box-icon name="menu" color="white"></box-icon>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-medicalBlue px-4 pb-4">
            <a href="#accueil" class="block text-white py-2 border-b border-white/10">Accueil</a>
            <a href="#apropos" class="block text-white py-2 border-b border-white/10">À propos</a>
            <a href="#produits" class="block text-white py-2 border-b border-white/10">Nos produits</a>
            <a href="#contact" class="block text-white py-2 border-b border-white/10">Contact</a>

        </div>
    </nav>

    <section id="accueil" class="relative h-screen flex items-center justify-center text-center">
        <div class="absolute inset-0 hero-overlay"></div>

        <div class="relative z-10 px-6 max-w-4xl fade-in">
            <h2 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                Découvrez vos équipements médicaux en toute confiance
            </h2>

            <a href="#produits"
                class="inline-block bg-medicalRed hover:bg-red-700 text-white px-8 py-4 rounded-full text-lg font-semibold shadow-lg transition">
                Voir nos produits
            </a>
        </div>
    </section>
</div>

<section id="apropos" class="py-20 bg-medicalLight">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="fade-in">
            <img src="{{ asset('img/medical-team-of-three-doctors.jpg') }}" alt="Équipe médicale"
                class="w-full h-[400px] object-cover rounded-2xl shadow-xl">
        </div>

        <div class="fade-in">
            <span class="text-medicalRed font-bold uppercase tracking-widest">À propos</span>
            <h3 class="text-3xl md:text-4xl font-extrabold text-medicalBlue mt-2 mb-6">
                Une plateforme moderne dédiée au matériel médical
            </h3>
            <p class="text-gray-700 leading-8 mb-4">
                AL HIMMA MEDICAL est une plateforme spécialisée dans la vente d’équipements médicaux fiables et accessibles.
            </p>
            <p class="text-gray-700 leading-8 mb-4">
                Notre objectif est de faciliter l’accès à des produits de qualité pour les professionnels de santé,
                les cliniques et les particuliers.
            </p>
            <p class="text-gray-700 leading-8">
                Nous combinons technologie, simplicité et confiance pour offrir une expérience moderne.
            </p>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <span class="text-medicalRed font-bold uppercase">Pourquoi nous choisir</span>
            <h3 class="text-3xl md:text-4xl font-extrabold text-medicalBlue mt-2">
                Une expérience médicale simple et professionnelle
            </h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:-translate-y-2 transition">
                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-medicalLight">
                    <box-icon name="shield-plus" color="#0F4C81" size="md"></box-icon>
                </div>
                <h4 class="text-xl font-bold text-medicalBlue mb-3">Produits fiables</h4>
                <p class="text-gray-600">
                    Des équipements médicaux utiles, fiables et adaptés à différents besoins.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:-translate-y-2 transition">
                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-medicalLight">
                    <box-icon name="time-five" color="#0F4C81" size="md"></box-icon>
                </div>
                <h4 class="text-xl font-bold text-medicalBlue mb-3">Commande rapide</h4>
                <p class="text-gray-600">
                    Une navigation simple et une présentation claire des équipements.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center hover:-translate-y-2 transition">
                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full bg-medicalLight">
                    <box-icon name="support" color="#0F4C81" size="md"></box-icon>
                </div>
                <h4 class="text-xl font-bold text-medicalBlue mb-3">Support disponible</h4>
                <p class="text-gray-600">
                    Un accompagnement pour mieux répondre aux besoins des utilisateurs.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="produits" class="py-20 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="text-medicalRed font-bold uppercase tracking-widest">Nos produits</span>
            <h3 class="text-3xl md:text-4xl font-extrabold text-medicalBlue mt-2 mb-3">
                Découvrez nos équipements médicaux
            </h3>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Une présentation moderne sous forme de slide automatique.
            </p>
        </div>

        <div class="relative overflow-hidden">
            <div id="productTrack" class="product-slider-track flex">

                @php
                    $slides = $products->chunk(3);
                @endphp

                @foreach($slides as $slide)
                    <div class="min-w-full px-2">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            @foreach($slide as $product)
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition">
                                   <img src="{{ asset('storage/'.$product->image) }}"
alt="{{ $product->name }}"
class="w-full h-56 object-cover">
                                    <div class="p-6">
                                        <h4 class="text-xl font-bold text-medicalBlue mb-2">{{ $product->name }}</h4>
                                        <p class="text-sm text-gray-500 mb-2">{{ $product->category }}</p>
                                        <p class="text-gray-600 mb-4">{{ $product->description }}</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-medicalRed font-bold text-lg">
                                                {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                            </span>
                                            <button class="bg-medicalBlue text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition">
                                              <a href="{{route('admin.invoice',$product->id)}}">Ajouter </a>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center mt-8 gap-3">
                @foreach($slides as $index => $slide)
                    <span class="dot w-4 h-4 rounded-full {{ $index === 0 ? 'bg-medicalBlue' : 'bg-gray-300' }} cursor-pointer"
                          data-slide="{{ $index }}"></span>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-20 bg-medicalBlue">
    <div class="max-w-3xl mx-auto px-6">
        <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-10">
            <div class="text-center mb-8">
                <span class="text-medicalRed font-bold uppercase">Contact</span>
                <h3 class="text-3xl font-extrabold text-medicalBlue mt-2">Contactez-nous</h3>
                <p class="text-gray-600 mt-3">
                    Besoin d’informations sur nos produits ? Envoyez-nous un message.
                </p>
            </div>

            <form class="space-y-6">
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Nom complet</label>
                    <input type="text"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue"
                        placeholder="Entrez votre nom">
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Adresse email</label>
                    <input type="email"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue"
                        placeholder="Entrez votre email">
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Message</label>
                    <textarea rows="5"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-medicalBlue"
                        placeholder="Écrivez votre message"></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-medicalRed hover:bg-red-700 text-white font-semibold py-3 rounded-xl transition">
                    Envoyer le message
                </button>
            </form>
        </div>
    </div>
</section>

<footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div>
            <h4 class="text-xl font-bold mb-4">AL HIMMA MEDICAL</h4>
            <p class="text-gray-400 leading-7">
                Plateforme de vente d’équipements médicaux conçue pour offrir une expérience fiable, moderne et accessible.
            </p>
        </div>

        <div>
            <h4 class="text-xl font-bold mb-4">Liens utiles</h4>
            <ul class="space-y-2 text-gray-400">
                <li><a href="#accueil" class="hover:text-white">Accueil</a></li>
                <li><a href="#apropos" class="hover:text-white">À propos</a></li>
                <li><a href="#produits" class="hover:text-white">Nos produits</a></li>
                <li><a href="#contact" class="hover:text-white">Contact</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-xl font-bold mb-4">Informations</h4>
            <p class="text-gray-400 mb-2">Adresse : Dakar, Sénégal</p>
            <p class="text-gray-400 mb-2">Téléphone : +221 77 000 00 00</p>
            <p class="text-gray-400">Email : contact@alhimmamedical.com</p>
        </div>
    </div>

    <div class="text-center text-gray-500 mt-10 px-4">
        &copy; 2026 AL HIMMA MEDICAL - Tous droits réservés.
    </div>
</footer>

@endsection
