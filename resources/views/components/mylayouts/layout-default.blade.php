<!DOCTYPE html>
<html lang="en">

<head>
    <title>Culture Cart</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('template_default/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('template_default/css/style.css') }}">
</head>

<body class="goto-here">

    <div class="py-1 bg-black">
        <div class="container">
            <div class="row no-gutters d-flex align-items-center">
                <div class="col-md pr-4 d-flex topper align-items-center">
                    <div class="icon mr-2 d-flex justify-content-center align-items-center">
                        <span class="icon-phone2"></span>
                    </div>
                    <span class="text">+1 868 000 0000</span>
                </div>

                <div class="col-md pr-4 d-flex topper align-items-center">
                    <div class="icon mr-2 d-flex justify-content-center align-items-center">
                        <span class="icon-paper-plane"></span>
                    </div>
                    <span class="text">culturecart@email.com</span>
                </div>

                <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
                    <span class="text">Explore cultural products from around the world</span>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home.index') }}">Culture Cart</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">

                    <li class="nav-item">
                        <a href="{{ route('home.index') }}" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('store.index') }}" class="nav-link">Store</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('countries.index') }}" class="nav-link">Countries</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <span class="icon-shopping_cart"></span> Cart
                        </a>
                    </li>

                     <li class="nav-item">
                         <a href="{{ route('wishlist.index') }}" class="nav-link">Wishlist</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endauth

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Login</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link">Register</a>
                        </li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    @isset($hideBanner)
        @empty($hideBanner)
            <div class="hero-wrap hero-bread" style="background-image: url('{{ asset('template_default/images/bg_6.jpg') }}');">
                <div class="container">
                    <div class="row no-gutters slider-text align-items-center justify-content-center">
                        <div class="col-md-9 ftco-animate text-center">
                            <p class="breadcrumbs">
                                <span class="mr-2"><a href="{{ route('home.index') }}">Home</a></span>
                                <span>Culture Cart</span>
                            </p>
                            <h1 class="mb-0 bread">{{ $title ?? 'Culture Cart' }}</h1>
                        </div>
                    </div>
                </div>
            </div>
        @endempty
    @else
        <div class="hero-wrap hero-bread" style="background-image: url('{{ asset('template_default/images/bg_6.jpg') }}');">
            <div class="container">
                <div class="row no-gutters slider-text align-items-center justify-content-center">
                    <div class="col-md-9 ftco-animate text-center">
                        <p class="breadcrumbs">
                            <span class="mr-2"><a href="{{ route('home.index') }}">Home</a></span>
                            <span>Culture Cart</span>
                        </p>
                        <h1 class="mb-0 bread">{{ $title ?? 'Culture Cart' }}</h1>
                    </div>
                </div>
            </div>
        </div>
    @endisset

    {{ $slot }}

    <footer class="ftco-footer ftco-section">
        <div class="container">
            <div class="row mb-5">

                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Culture Cart</h2>
                        <p>A multicultural e-commerce platform for exploring products, stories, and experiences from different countries.</p>
                    </div>
                </div>

                <div class="col-md">
                    <div class="ftco-footer-widget mb-4 ml-md-5">
                        <h2 class="ftco-heading-2">Menu</h2>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('store.index') }}" class="py-2 d-block">Store</a></li>
                            <li><a href="{{ route('countries.index') }}" class="py-2 d-block">Countries</a></li>
                            <li><a href="{{ route('cart.index') }}" class="py-2 d-block">Cart</a></li>
                            <li><a href="{{ route('home.index') }}" class="py-2 d-block">Home</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Features</h2>
                        <ul class="list-unstyled">
                            <li><span class="py-2 d-block">Cultural product browsing</span></li>
                            <li><span class="py-2 d-block">Shopping cart</span></li>
                            <li><span class="py-2 d-block">Gamification points and badges</span></li>
                            <li><span class="py-2 d-block">AI chatbot mockup</span></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Contact</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li>
                                    <span class="icon icon-map-marker"></span>
                                    <span class="text">Trinidad and Tobago</span>
                                </li>
                                <li>
                                    <span class="icon icon-envelope"></span>
                                    <span class="text">culturecart@email.com</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <p>
                        Copyright &copy;<script>document.write(new Date().getFullYear());</script>
                        Culture Cart. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10"
                stroke="#F96D00" />
        </svg>
    </div>

    <script src="{{ asset('template_default/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('template_default/js/popper.min.js') }}"></script>
    <script src="{{ asset('template_default/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('template_default/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('template_default/js/aos.js') }}"></script>
    <script src="{{ asset('template_default/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('template_default/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('template_default/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('template_default/js/main.js') }}"></script>

    <!-- Culture Cart Keyword Chatbot -->
<div id="chatbot-box">
    <div id="chatbot-header">
        Culture Cart Assistant 🤖
        <span onclick="toggleChatbot()" style="cursor:pointer;">×</span>
    </div>

    <div id="chatbot-messages">
        <div class="bot-message">
            Hi! I’m your Culture Cart assistant. Ask me about Japan, Korea, Trinidad, products, cart, points, or badges.
        </div>
    </div>

    <div id="chatbot-input-area">
        <input type="text" id="chatbot-input" placeholder="Type your question..." onkeydown="handleChatEnter(event)">
        <button onclick="sendChatMessage()">Send</button>
    </div>
</div>

<button id="chatbot-button" onclick="toggleChatbot()">Chat 🤖</button>

<style>
    #chatbot-button {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: #000;
        color: #fff;
        border: none;
        padding: 12px 18px;
        border-radius: 30px;
        cursor: pointer;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    #chatbot-box {
        display: none;
        position: fixed;
        bottom: 80px;
        right: 25px;
        width: 340px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        z-index: 9999;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }

    #chatbot-header {
        background: #000;
        color: #fff;
        padding: 12px;
        font-weight: bold;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    #chatbot-messages {
        padding: 12px;
        height: 230px;
        overflow-y: auto;
        font-size: 14px;
    }

    .bot-message {
        background: #f2f2f2;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 10px;
    }

    .user-message {
        background: #f96d00;
        color: #fff;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 10px;
        text-align: right;
    }

    #chatbot-input-area {
        display: flex;
        border-top: 1px solid #ddd;
    }

    #chatbot-input {
        flex: 1;
        border: none;
        padding: 12px;
        font-size: 14px;
        outline: none;
    }

    #chatbot-input-area button {
        background: #000;
        color: #fff;
        border: none;
        padding: 12px 15px;
        cursor: pointer;
    }
</style>

<script>
    function toggleChatbot() {
        const box = document.getElementById('chatbot-box');
        box.style.display = box.style.display === 'block' ? 'none' : 'block';
    }

    function handleChatEnter(event) {
        if (event.key === 'Enter') {
            sendChatMessage();
        }
    }

    function sendChatMessage() {
        const input = document.getElementById('chatbot-input');
        const messages = document.getElementById('chatbot-messages');

        const userText = input.value.trim();

        if (userText === '') {
            return;
        }

        messages.innerHTML += `<div class="user-message">${userText}</div>`;

        const reply = getBotReply(userText.toLowerCase());

        setTimeout(function () {
            messages.innerHTML += `<div class="bot-message">${reply}</div>`;
            messages.scrollTop = messages.scrollHeight;
        }, 400);

        input.value = '';
        messages.scrollTop = messages.scrollHeight;
    }

    function getBotReply(message) {
        if (message.includes('japan') || message.includes('kimono') || message.includes('sushi')) {
            return 'Japan is known for cultural products such as kimonos, sushi sets, traditional crafts, anime-inspired items, and minimalist design.';
        }

        if (message.includes('korea') || message.includes('korean') || message.includes('hanbok') || message.includes('skincare')) {
            return 'Korea is popular for Hanbok clothing, K-beauty skincare, Korean food, K-pop culture, and modern fashion trends.';
        }

        if (message.includes('trinidad') || message.includes('tobago') || message.includes('carnival') || message.includes('steelpan')) {
            return 'Trinidad and Tobago is known for Carnival, steelpan music, Caribbean food, colourful clothing, and vibrant cultural celebrations.';
        }

        if (message.includes('product') || message.includes('shop') || message.includes('store')) {
            return 'You can browse cultural products by clicking Store or choosing a country from the Countries page.';
        }

        if (message.includes('cart') || message.includes('basket')) {
            return 'You can add products to your cart from the Store page. The cart shows your items, quantity, subtotal, and total price.';
        }

        if (message.includes('point') || message.includes('points')) {
            return 'You earn 10 points each time you add a cultural product to your cart. Points help unlock badges on your dashboard.';
        }

        if (message.includes('badge') || message.includes('badges')) {
            return 'Badges are rewards for exploring Culture Cart. You can unlock Cultural Explorer, Global Shopper, and Culture Cart Champion.';
        }

        if (message.includes('help')) {
            return 'I can help with Japan, Korea, Trinidad and Tobago, products, cart, points, and badges.';
        }

        if (message.includes('hello') || message.includes('hi') || message.includes('hey')) {
            return 'Hello! Welcome to Culture Cart. Ask me about a country, products, points, or badges.';
        }

        return 'Sorry, I did not understand that yet. Try asking about Japan, Korea, Trinidad, products, cart, points, or badges.';
    }
</script>

</body>
</html>
