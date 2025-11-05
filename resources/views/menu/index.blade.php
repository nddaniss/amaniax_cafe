@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8b8d3;
        font-family: 'Poppins', sans-serif;
    }

    .hero-section {
        text-align: center;
        padding: 60px 20px;
        background-color: #f8b8d3;
    }

    .hero-section h1 {
        color: #5D4037;
        font-weight: 700;
        font-size: 2rem;
    }

    .hero-section p {
        color: #7B7B7B;
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    .category-btns {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 50px;
    }

    .category-btns button {
        background-color: #FFF8E1;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        color: #5D4037;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .category-btns button:hover {
        background-color: #F9C6D0;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        justify-items: center;
    }

    .menu-card {
        background-color: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        text-align: center;
        width: 250px;
        transition: transform 0.3s ease;
    }

    .menu-card:hover {
        transform: translateY(-8px);
    }

    .menu-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .menu-card h5 {
        color: #5D4037;
        font-weight: 700;
        margin-top: 10px;
    }

    .menu-card p {
        color: #7B7B7B;
        margin-bottom: 10px;
    }

    .btn-detail {
        background-color: #E75480;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .btn-detail:hover {
        background-color: #D14D74;
    }
</style>

<div class="hero-section">
    <h1>Choose Your Happiness, One Bite at a Time!</h1>
    <p>Find your perfect treat from our delicious selection ✨</p>
    <div class="category-btns">
        <button>Our Recommendations</button>
        <button>Sweet Treats</button>
        <button>Savory Bites</button>
        <button>Beverages</button>
        <button>Specials</button>
    </div>

    <div class="menu-grid">
        <div class="menu-card">
            <img src="{{ asset('images/croissant.jpg') }}" alt="Croissant">
            <h5>Croissant</h5>
            <p>Rp28.000</p>
            <button class="btn-detail">See Detail</button>
        </div>

        <div class="menu-card">
            <img src="{{ asset('images/coffee.jpg') }}" alt="Coffee">
            <h5>Cappuccino</h5>
            <p>Rp25.000</p>
            <button class="btn-detail">See Detail</button>
        </div>

        <div class="menu-card">
            <img src="{{ asset('images/spaghetti.jpg') }}" alt="Spaghetti">
            <h5>Spaghetti Bolognese</h5>
            <p>Rp35.000</p>
            <button class="btn-detail">See Detail</button>
        </div>

        <div class="menu-card">
            <img src="{{ asset('images/cheesecake.jpg') }}" alt="Cheesecake">
            <h5>Fruity Cheesecake</h5>
            <p>Rp30.000</p>
            <button class="btn-detail">See Detail</button>
        </div>
    </div>
</div>
@endsection
