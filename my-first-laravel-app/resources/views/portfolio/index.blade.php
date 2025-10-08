@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

>
<section class="hero-section text-center py-5">
    <div class="container">
        <img src="{{ asset($portfolio['profile_image']) }}" alt="{{ $portfolio['name'] }}" class="profile-img mb-3" style="width:150px; height:150px; border-radius:50%; object-fit:cover;">
        <h1 class="display-4 mb-2">{{ $portfolio['name'] }}</h1>
        <h3 class="mb-3">{{ $portfolio['title'] }}</h3>
        <p class="lead">{{ $portfolio['bio'] }}</p>
    </div>
</section>


<section id="about" class="section py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">About Me</h2>
        <h5>1. Professional and Confident</h5>
        <p>Our computer products are built with high-quality components to deliver outstanding performance, durability, and efficiency for every user.</p>

        <h5>2. Student-Friendly and Simple</h5>
        <p>These computer products offer reliable speed and smooth performance, perfect for studying, gaming, and everyday tasks.</p>

        <h5>3. Marketing Style</h5>
        <p>Experience top-quality computer products designed for power, precision, and productivity  made to keep up with your digital lifestyle.</p>

        <h5>4. Technical and Informative</h5>
        <p>Each computer product is carefully tested to ensure excellent speed, cooling, and energy efficiency, giving you the best performance for work or play.</p>
    </div>
</section>


<section id="contact-info" class="section bg-light py-5 text-center">
    <div class="container">
        <h2 class="section-title mb-4">Contact</h2>
        <h5>📞 No: 09944006183</h5>
        <h5>💬 Facebook: Rhency Manansala</h5>
        <h5>Located: Longos Malabon city</h5>
    </div>
</section>


>
<section id="product" class="section py-5">
    <div class="container text-center">
        <h2 class="section-title mb-4">Computer Products</h2>
        <p class="mb-5">Explore some of the top-quality computer products I recommend for work, gaming, and creativity.</p>

        <div class="row justify-content-center g-4">
            <!-- Product 1 -->
            <div class="col-md-4">
                <div class="card project-card shadow-sm">
                    <img src="img/laptop.jpg" alt="Laptop" class="card-img-top" style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">High-Performance Laptop</h5>
                        <p class="card-text">Ideal for programming, gaming, and multitasking with speed.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card project-card shadow-sm">
                    <img src="img/pc.jpg" alt="Custom Desktop PC" class="card-img-top" style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">Custom Desktop PC</h5>
                        <p class="card-text">Built for high performance and smooth productivity.</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card project-card shadow-sm">
                    <img src="img/com.jpg" alt="Computer Accessories" class="card-img-top" style="height:250px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title">Computer Accessories</h5>
                        <p class="card-text">Includes keyboard, mouse, and monitor for a complete setup.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section id="contact" class="section py-5 text-center">
    <div class="container">
        <h2 class="section-title"copyright 2025@</h2>
        <p>@copyright 2025</p>
    </div>
</section>

@endsection
