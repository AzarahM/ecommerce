<x-mylayouts.layout-default title="Culture Cart" :hideBanner="true">

    <style>
    /* Remove yellow template block */
    #home-section,
    #home-section .hero,
    #home-section .home-slider,
    #home-section .slider-item,
    #home-section .slider-text,
    #home-section .one-forth,
    #home-section .text,
    #home-section .horizontal,
    #home-section .overlay {
        background: transparent !important;
    }

    /* This removes the hidden yellow pseudo block */
    #home-section .one-forth::before,
    #home-section .one-forth::after,
    #home-section .text::before,
    #home-section .text::after,
    #home-section .horizontal::before,
    #home-section .horizontal::after {
        background: transparent !important;
        opacity: 0 !important;
        display: none !important;
        content: none !important;
    }

    /* Keep the image visible */
    #home-section .one-third {
        background-size: cover !important;
        background-position: center center !important;
        opacity: 1 !important;
    }

    /* Remove overlay wash */
    #home-section .overlay {
        opacity: 0 !important;
    }
</style>

    <section id="home-section" class="hero">
        <div class="home-slider js-fullheight owl-carousel">

            <div class="slider-item js-fullheight">
                <div class="overlay"></div>
                <div class="container-fluid p-0">
                    <div class="row d-md-flex no-gutters slider-text js-fullheight align-items-center justify-content-end">
                        <div class="one-third order-md-last img js-fullheight"
                            style="background-image:url('{{ asset('template_default/images/bg_1.png') }}');">
                        </div>

                        <div class="one-forth d-flex js-fullheight align-items-center ftco-animate">
                            <div class="text">
                                <span class="subheading">Culture Cart</span>

                                <div class="horizontal">
                                    <h3 class="vr">Global Culture Store</h3>

                                    <h1 class="mb-4 mt-3">
                                        Discover Global <br>
                                        <span>Culture Through Shopping</span>
                                    </h1>

                                    <p>
                                        Explore cultural products from Japan, Korea, Trinidad and Tobago, and more.
                                        Learn the story behind every product while earning points and badges.
                                    </p>

                                    <p>
                                        <a href="{{ route('store.index') }}" class="btn btn-primary px-5 py-3 mt-3">
                                            Shop Now
                                        </a>

                                        <a href="{{ route('countries.index') }}" class="btn btn-dark px-5 py-3 mt-3">
                                            Explore Countries
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="slider-item js-fullheight">
                <div class="overlay"></div>
                <div class="container-fluid p-0">
                    <div class="row d-flex no-gutters slider-text js-fullheight align-items-center justify-content-end">
                        <div class="one-third order-md-last img js-fullheight"
                            style="background-image:url('{{ asset('template_default/images/bg_2.jpg') }}');">
                        </div>

                        <div class="one-forth d-flex js-fullheight align-items-center ftco-animate">
                            <div class="text">
                                <span class="subheading">Cultural Shopping Experience</span>

                                <div class="horizontal">
                                    <h3 class="vr">Earn Rewards</h3>

                                    <h1 class="mb-4 mt-3">
                                        Shop, Learn <br>
                                        <span>& Earn Points</span>
                                    </h1>

                                    <p>
                                        Add products to your cart, collect points, unlock badges, and use the chatbot
                                        assistant to learn more about cultural items.
                                    </p>

                                    <p>
                                        <a href="{{ route('dashboard') }}" class="btn btn-primary px-5 py-3 mt-3">
                                            View Dashboard
                                        </a>

                                        <a href="{{ route('cart.index') }}" class="btn btn-dark px-5 py-3 mt-3">
                                            View Cart
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <section class="ftco-section ftco-no-pb ftco-no-pt bg-light">
        <div class="container">
            <div class="row">

                <div class="col-md-5 p-md-5 img img-2 d-flex justify-content-center align-items-center"
                    style="background-image: url('{{ asset('template_default/images/about.jpg') }}');">
                </div>

                <div class="col-md-7 py-5 wrap-about pb-md-5 ftco-animate">
                    <div class="heading-section-bold mb-4 mt-md-5">
                        <div class="ml-md-0">
                            <h2 class="mb-4">A Better Way to Explore Culture</h2>
                        </div>
                    </div>

                    <div class="pb-md-5">
                        <p>
                            Culture Cart is a multicultural e-commerce platform designed to make shopping more meaningful.
                            Instead of only buying products, users can explore cultural stories, traditions, and country-based stores.
                        </p>

                        <div class="row ftco-services">

                            <div class="col-lg-4 text-center d-flex align-self-stretch ftco-animate">
                                <div class="media block-6 services">
                                    <div class="icon d-flex justify-content-center align-items-center mb-4">
                                        <span class="flaticon-002-recommended"></span>
                                    </div>
                                    <div class="media-body">
                                        <h3 class="heading">Cultural Products</h3>
                                        <p>Browse items inspired by countries such as Japan, Korea, and Trinidad and Tobago.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 text-center d-flex align-self-stretch ftco-animate">
                                <div class="media block-6 services">
                                    <div class="icon d-flex justify-content-center align-items-center mb-4">
                                        <span class="flaticon-003-medal"></span>
                                    </div>
                                    <div class="media-body">
                                        <h3 class="heading">Points & Badges</h3>
                                        <p>Earn points when shopping and unlock badges through cultural exploration.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 text-center d-flex align-self-stretch ftco-animate">
                                <div class="media block-6 services">
                                    <div class="icon d-flex justify-content-center align-items-center mb-4">
                                        <span class="flaticon-001-box"></span>
                                    </div>
                                    <div class="media-body">
                                        <h3 class="heading">Smart Assistant</h3>
                                        <p>Use the chatbot mockup to learn about countries, products, points, and badges.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-4 pb-3">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2 class="mb-4">Explore by Country</h2>
                <p>Choose a cultural store and discover products linked to different traditions.</p>
            </div>
        </div>

        <div class="row">
            @foreach($countries as $country)
                <div class="col-md-4 mb-4 ftco-animate">
                    <div class="card h-100 shadow-sm border-0 text-center p-4">

                        @php
    $flagCodes = [
        'japan' => 'jp',
        'korea' => 'kr',
        'trinidad' => 'tt',
        'france' => 'fr',
        'italy' => 'it',
        'india' => 'in',
    ];

    $flagCode = $flagCodes[$country->slug] ?? null;
@endphp

@if($flagCode)
    <img
        src="https://flagcdn.com/w160/{{ $flagCode }}.png"
        alt="{{ $country->name }} flag"
        style="width: 100px; height: 65px; object-fit: cover; border-radius: 8px; margin-bottom: 25px;"
    >
@else
    <div style="font-size: 60px; margin-bottom: 20px;">🌍</div>
@endif

                        <h3>{{ $country->name }}</h3>

                        <p>{{ $country->description }}</p>

                        <a href="{{ route('store.show', $country->id) }}" class="btn btn-dark">
                            View {{ $country->name }} Store
                        </a>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


    <section class="ftco-section ftco-counter img" id="section-counter"
        style="background-image: url('{{ asset('template_default/images/bg_4.jpg') }}');">
        <div class="container">
            <div class="row justify-content-center py-5">
                <div class="col-md-10">
                    <div class="row">

                        <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18 text-center">
                                <div class="text">
                                    <strong class="number" data-number="12">0</strong>
                                    <span>Products</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18 text-center">
                                <div class="text">
                                    <strong class="number" data-number="6">0</strong>
                                    <span>Countries</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18 text-center">
                                <div class="text">
                                    <strong class="number" data-number="3">0</strong>
                                    <span>Badges</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18 text-center">
                                <div class="text">
                                    <strong class="number" data-number="1">0</strong>
                                    <span>Chatbot</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center mb-4 pb-3">
                <div class="col-md-12 heading-section text-center ftco-animate">
                    <h2 class="mb-4">Start Exploring Culture Cart</h2>
                    <p>
                        Browse products, save favourites, add items to your cart, and track your progress on the dashboard.
                    </p>

                    <a href="{{ route('store.index') }}" class="btn btn-primary px-5 py-3 mt-3">
                        Visit Store
                    </a>

                    <a href="{{ route('wishlist.index') }}" class="btn btn-dark px-5 py-3 mt-3">
                        View Wishlist
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-mylayouts.layout-default>
