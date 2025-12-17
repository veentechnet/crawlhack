<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <style type="text/css">
        body {
            font-family: "Inter", sans-serif;
        }
        .bg-footer {
            background-image: url('{{ asset('assets/images/Frame 2.svg') }}');
        }

        @media (max-width: 768px) {
            .bg-footer {
                background-image: url('{{ asset('assets/images/Frame 21.svg') }}');
            }
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primer: #860086;
            --color-silver: #FCFDFD;
            --color-forest: #34C759;
        }
    </style>
</head>

<body class="bg-white relative">
    <a href="#"
        class="z-20 btn bg-primer py-3 hidden md:w-[30%] lg:w-[20%] 2xl:w-[13%] text-white text-center font-semibold fixed bottom-10 right-10 rounded-full md:flex items-center justify-center gap-x-2"><img
            src="{{ asset('assets/images/material-symbols_star-shine.svg') }}" class="h-6" alt="Crawlhack Logo" />
        Let’s
        Start the Project</a>
    @php
        $seo_services = [
            'Technical SEO Audit',
            'Google Integration',
            'SEO Strategy & Roadmap',
            'Content Production',
            'Onpage Optimization',
            'Technical SEO Improvement',
            'Local SEO',
            'Dedicated Project Manager',
            'Monthly Report',
            'Cancel or Pause Anytime',
        ];
        $web_services = [
            'Custom Web Design (UI/UX)',
            'Responsive & Mobile First',
            'Content Production',
            'Google Integration',
            'SEO Implementation',
            'CMS Integration',
            '3rd Party Integration',
            'Dedicated Project Manager',
            'Monthly Report',
            'Cancel or Pause Anytime',
        ];
        $strategy_call = ['Schedule a strategy call with our team to discuss your goals, challenges, and timeline.'];
        $our_services_seo = [
            'In-depth keyword & market research',
            'Technical SEO audits & optimization',
            'On-page & off-page strategies',
            'Continuous performance tracking',
        ];
        $our_services_web = [
            'Modern, responsive design',
            'Optimized UX/UI for conversions',
            'Integrations with business tools & payment gateways',
            'Scalable, easy-to-manage platforms',
        ];
    @endphp
    <nav class="bg-white shadow fixed w-full z-20 top-0 start-0">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-end lg:justify-center mx-auto p-4">
            {{-- <a href="{{ url('/') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Crawlhack Logo" />
            </a> --}}
            <button data-collapse-toggle="navbar-default" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
                aria-controls="navbar-default" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
            <div class="hidden w-full lg:block lg:w-auto" id="navbar-default">
                <ul
                    class="font-medium flex flex-col p-4 lg:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 lg:flex-row lg:space-x-8 rtl:space-x-reverse lg:mt-0 lg:border-0 lg:bg-white">
                    <li>
                        <a href="{{ url('/') }}" class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0"
                            aria-current="page">Home</a>
                    </li>
                    <li>
                        <a href="{{ url('/#pricing') }}"
                            class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">Pricing</a>
                    </li>
                    <li>
                        <a href="{{ url('/#about-us') }}" class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">About
                            Us</a>
                    </li>
                    <li>
                        <a href="{{ url('/#services') }}"
                            class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">Services</a>
                    </li>
                    <li>
                        <a href="{{ url('/#why-us') }}" class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">Why
                            Us</a>
                    </li>
                    <li>
                        <a href="{{ url('/#our-framework') }}"
                            class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">Our Framework</a>
                    </li>
                    <li>
                        <a href="{{ url('/#recent-work') }}"
                            class="block py-2 px-3 text-gray-900 rounded-sm lg:p-0">Recent Work</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="container mx-auto px-5 2xl:px-0 py-20 pt-28 max-w-screen-xl">
            <h1 class="text-4xl font-bold text-center text-gray-900">The Most Successful Brands</h1>
            <h1 class="text-4xl font-bold text-center text-gray-900">Do One Thing Differently Online.</h1>
            <h2 class="text-base lg:text-2xl font-normal text-center text-gray-900 lg:w-[50%] mx-auto mt-5">We’ll help
                you
                build a journey
                that attracts, ranks,
                and converts, where design and keywords align seamlessly.</h2>
            <div class="mt-5 flex flex-col md:flex-row justify-center items-center gap-5">
                <div class="flex justify-between items-center gap-2 text-sm font-medium text-gray-900">
                    <svg class="w-6 h-6 text-primer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    Unlimited strategy tweaks
                </div>
                <div class="flex justify-between items-center gap-2 text-sm font-medium text-gray-900">
                    <svg class="w-6 h-6 text-primer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    Unlimited task requests
                </div>
                <div class="flex justify-between items-center gap-2 text-sm font-medium text-gray-900">
                    <svg class="w-6 h-6 text-primer" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    Pause or cancel anytime
                </div>
            </div>
            <div class="flex justify-center items-center mt-10">
                <a href="#"
                    class="btn bg-primer py-3 w-full md:w-[40%] lg:w-[20%] text-white text-center rounded-lg font-semibold">Start
                    Your Project</a>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-xl" id="pricing">
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 w-[80%] mx-auto md:w-full">Small budgets. Big impact.</h1>
            <h2 class="text-base lg:text-2xl font-normal text-center text-gray-900 lg:w-[55%] mx-auto my-5 mb-8">You don’t
                need a massive budget to make a real impact online.
                We focus on delivering powerful results while minimizing expenses</h2>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-[#FF8D2833] w-full">
                    <img src="{{ asset('assets/images/cib_launchpad.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Launchpad</p>
                    <ul role="list" class="mb-8 space-y-2 text-left h-full">
                        @foreach ($seo_services as $service)
                            <li class="flex space-x-3">
                                <!-- Icon -->
                                <svg class="flex-shrink-0 w-5 h-5 text-forest mt-1" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $service }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">$2,000</a>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-[#00C8B333] w-full">
                    <img src="{{ asset('assets/images/design 1.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Core Build</p>
                    <ul role="list" class="mb-8 space-y-2 text-left h-full">
                        @foreach ($web_services as $service)
                            <li class="flex space-x-3">
                                <!-- Icon -->
                                <svg class="flex-shrink-0 w-5 h-5 text-forest mt-1" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $service }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">$4,000</a>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-[#FFCC0033] w-full">
                    <img src="{{ asset('assets/images/Group.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Custom Plan</p>
                    <ul role="list" class="mb-8 space-y-2 text-left h-full">
                        @foreach ($strategy_call as $service)
                            <li class="flex space-x-3">
                                <!-- Icon -->
                                <svg class="flex-shrink-0 w-5 h-5 text-forest mt-1" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $service }}</span>
                            </li>
                        @endforeach
                    </ul>
                    {{-- <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">$2,000</a> --}}
                </div>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-xl" id="about-us">
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">The Story Behind Crawlhack</h1>
            <div class="relative">
                <img src="{{ asset('assets/images/Frame 94.svg') }}" class="hidden md:block md:-mt-20 lg:-mt-24" alt="Crawlhack Logo" />
                <img src="{{ asset('assets/images/Group 18554.svg') }}" class="block md:hidden -mt-18" alt="Crawlhack Logo" />
                {{-- <div class="flex items-center gap-4 rounded-2xl shadow-xl border-0 p-4 md:p-8 max-w-xl bg-white">
                    <img src="{{ asset('assets/images/Vector.svg') }}" class="w-12 h-12 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="text-base md:text-lg text-gray-900">
                        Founded in 2013, Crawlhack started with a simple question:
                    </p>
                </div>
                <div class="absolute -bottom-20 right-0 mt-0">
                    <div class="flex items-center gap-4 rounded-2xl shadow-xl border-0 p-4 md:p-8 max-w-lg bg-white">
                        <img src="{{ asset('assets/images/Vector (1).svg') }}" class="w-12 h-12 mx-auto"
                            alt="CrawlHack Launchpad" />
                        <p class="text-base text-gray-900 sm:text-lg">
                            What if websites and SEO strategies could do more than just exist online?
                        </p>
                    </div>
                </div> --}}
            </div>
            <div class="mx-auto max-w-xl -mt-16 md:-mt-28 lg:-mt-48">
                <div class="flex flex-col lg:flex-row gap-4 gap-y-2">
                    <img src="{{ asset('assets/images/star-fall-minimalistic 1.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <div class="text-base md:text-lg">
                        <p class="text-gray-900">Over the years, we've helped hundreds of brands globally unlock their
                            potential and build lasting digital foundations. We've enabled them to dominate markets
                            through powerful SEO and high-performance websites.</p>
                        <p class="text-gray-900 mt-4">We don’t just follow trends, we hack through the noise to create
                            clarity, strategy, and sustainable growth.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-md" id="services">
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">Our Services</h1>
            <div class="space-y-8 md:grid md:grid-cols-2 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full">
                    <img src="{{ asset('assets/images/seo 1.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">SEO</p>
                    <p class="font-semibold text-base mb-5">Your audience is searching — are you
                        showing up?</p>
                    <p class="mb-3">We identify opportunities, build authority,
                        and place your brand at the top of search
                        results.</p>
                    <ul role="list" class="space-y-2 text-left h-full">
                        @foreach ($our_services_seo as $service)
                            <li class="flex space-x-3">
                                <!-- Icon -->
                                <svg class="flex-shrink-0 w-5 h-5 text-forest mt-1" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $service }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full">
                    <img src="{{ asset('assets/images/code 1.svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">WEB DEVELOPMENT</p>
                    <p class="font-semibold text-base mb-5">Most websites just look good. We build ones that perform.
                    </p>
                    <p class="mb-3">We design websites that deliver speed and fluid experiences, converting visitors
                        into dedicated customers.</p>
                    <ul role="list" class="space-y-2 text-left h-full">
                        @foreach ($our_services_web as $service)
                            <li class="flex space-x-3">
                                <!-- Icon -->
                                <svg class="flex-shrink-0 w-5 h-5 text-forest mt-1" fill="currentColor"
                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $service }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-xl" id="why-us">
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">Why Choose Us?</h1>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/Group (2).svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Data-Driven Strategy</p>
                    <p align="center">We don’t guess. We research, analyze, and craft strategies backed by real
                        insights.</p>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/Vector (2).svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Your Digital Partner</p>
                    <p align="center">We grow with you, offering ongoing support and long-term strategy.</p>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/Group (1).svg') }}" class="w-24 h-24 mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center mb-5 mt-3">Fast & Transparent Process</p>
                    <p align="center">Every step is clear, executed with precise timeline, and shows tangible progress.
                    </p>
                </div>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-2xl relative" id="our-framework">
            <img src="{{ asset('assets/images/Line 1.svg') }}" class="hidden lg:block absolute top-36 left-[18%]"
                alt="CrawlHack Launchpad" />
            <img src="{{ asset('assets/images/Line 3.svg') }}" class="hidden lg:block absolute top-40 left-[44%]"
                alt="CrawlHack Launchpad" />
            <img src="{{ asset('assets/images/Line 2.svg') }}" class="hidden lg:block absolute top-36 right-[18%]"
                alt="CrawlHack Launchpad" />
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">Our Framework</h1>
            <div class="space-y-8 md:grid md:grid-cols-2 lg:grid-cols-4 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div class="flex flex-col justify-center items-center gap-y-1">
                    <div
                        class="mx-auto w-10 h-10 md:h-12 flex items-center justify-center rounded-full bg-primer text-white font-semibold text-xl">
                        1
                    </div>
                    <div class="p-4 mx-auto shadow-md rounded-xl bg-white w-full h-full">
                        <p class="font-semibold text-lg md:text-xl text-center my-3">Discover</p>
                        <p align="center">Before we build, we listen. Through audits, research, and
                            strategic questioning, we dig deep to understand your business, audience, and growth
                            potential.</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-y-1">
                    <div
                        class="mx-auto w-10 h-10 md:h-12 flex items-center justify-center rounded-full bg-primer text-white font-semibold text-xl">
                        2
                    </div>
                    <div class="p-4 mx-auto shadow-md rounded-xl bg-white w-full h-full">
                        <p class="font-semibold text-lg md:text-xl text-center my-3">Strategize</p>
                        <p align="center">We don’t just set goals — we design the roadmap. Here, we
                            craft data-driven SEO strategies and web
                            development blueprints tailored to your objectives.</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-y-1">
                    <div
                        class="mx-auto w-10 h-10 md:h-12 flex items-center justify-center rounded-full bg-primer text-white font-semibold text-xl">
                        3
                    </div>
                    <div class="p-4 mx-auto shadow-md rounded-xl bg-white w-full h-full">
                        <p class="font-semibold text-lg md:text-xl text-center my-3">Build & Optimize</p>
                        <p align="center">This is where strategy meets action. Our team develops fast,
                            responsive websites and implements SEO strategies with technical precision — optimizing at
                            every step.</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-y-1">
                    <div
                        class="mx-auto w-10 h-10 md:h-12 flex items-center justify-center rounded-full bg-primer text-white font-semibold text-xl">
                        4
                    </div>
                    <div class="p-4 mx-auto shadow-md rounded-xl bg-white w-full h-full">
                        <p class="font-semibold text-lg md:text-xl text-center my-3">Launch & Grow</p>
                        <p align="center">Once live, we track performance, refine
                            strategies, and identify new opportunities to scale — ensuring your digital presence keeps
                            evolving.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="container mx-auto px-5 2xl:px-0 py-20 max-w-screen-xl" id="recent-work">
            <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">Recent Works</h1>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/data 1.svg') }}" class="mx-auto" alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center my-5">TeamTand</p>
                    <p class="font-semibold text-base mb-5">Services: Web Development & SEO</p>
                    <p class="mb-8 h-full">Provided a website redesign focused on user experience, clear service pages,
                        and
                        seamless booking integration. In parallel, a targeted SEO strategy was implemented, including
                        keyword optimization for local searches, technical SEO, and structured content to capture
                        patient queries.</p>
                    <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">View
                        Detail</a>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/data 1 (1).svg') }}" class="mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center my-5">Merrion Square Dental</p>
                    <p class="font-semibold text-base mb-5">Services: Web Development & SEO</p>
                    <p class="mb-8 h-full">A multi-location dental clinic in Denmark (Greve, Hundige, and Ballerup),
                        wanted
                        to strengthen
                        its online presence, build patient trust, and increase new appointment bookings through its
                        website.</p>
                    <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">View
                        Detail</a>
                </div>
                <div class="flex flex-col p-8 mx-auto shadow-md rounded-xl bg-silver w-full h-full">
                    <img src="{{ asset('assets/images/data 1 (2).svg') }}" class="mx-auto"
                        alt="CrawlHack Launchpad" />
                    <p class="font-semibold text-lg md:text-xl text-center my-5">Amber Valley Dental Practice
                    </p>
                    <p class="font-semibold text-base mb-5">Services: Web Development & SEO</p>
                    <p class="mb-8 h-full">Amber Valley Dental Practice, a family-friendly clinic in Swanwick,
                        Alfreton,
                        turned to
                        strengthen its digital presence, build trust among patients, and increase appointment bookings
                        via its website.
                    </p>
                    <a href="#"
                        class="btn bg-primer py-3 w-full text-white text-center rounded-lg font-semibold">View
                        Detail</a>
                </div>
            </div>
        </section>

        <section class="bg-silver">
            <div class="container mx-auto px-5 2xl:px-0 py-20">
                <h1 class="text-3xl lg:text-4xl font-bold text-center text-gray-900 mb-5">FAQ</h1>
                <div class="space-y-8 lg:grid lg:grid-cols-2 gap-6 lg:space-y-0">
                    <img src="{{ asset('assets/images/Rectangle 10.svg') }}" class="mx-auto"
                        alt="CrawlHack Launchpad" />
                    <div>
                        <div id="faq_1" data-accordion="open"
                            data-active-classes="bg-white text-gray-900 border-b border-b-gray-200"
                            data-inactive-classes="bg-white text-gray-900">
                            <h2 id="faq_1-heading-1">
                                <button type="button"
                                    class="flex items-center justify-between w-full p-5 font-medium gap-3 bg-white border-0 rounded-t-xl"
                                    data-accordion-target="#faq_1-body-1" aria-expanded="true"
                                    aria-controls="faq_1-body-1">
                                    <span class="flex items-center text-left">1. What makes Crawlhack different from other
                                        digital
                                        agencies?</span>
                                    <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M9 5 5 1 1 5" />
                                    </svg>
                                </button>
                            </h2>
                            <div id="faq_1-body-1" class="hidden" aria-labelledby="faq_1-heading-1">
                                <div class="p-5 border-0 rounded-b-xl bg-white">
                                    <p>Most agencies focus on quick wins. We focus on long-term growth,
                                        combining technical expertise, data-driven strategy, and clear execution. Since
                                        2013, we’ve helped hundreds of brands build a strong online presence that lasts.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div id="faq_2" class="mt-5" data-accordion="open"
                            data-active-classes="bg-white text-gray-900 border-b border-b-gray-200"
                            data-inactive-classes="bg-white text-gray-900">
                            <h2 id="faq_2-heading-1">
                                <button type="button"
                                    class="flex items-center justify-between w-full p-5 font-medium gap-3 bg-white border-0 rounded-t-xl"
                                    data-accordion-target="#faq_2-body-1" aria-expanded="true"
                                    aria-controls="faq_2-body-1">
                                    <span class="flex items-center text-left">2. How long does it take to see SEO results?</span>
                                    <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M9 5 5 1 1 5" />
                                    </svg>
                                </button>
                            </h2>
                            <div id="faq_2-body-1" class="hidden" aria-labelledby="faq_2-heading-1">
                                <div class="p-5 border-0 rounded-b-xl bg-white">
                                    <p>Most say SEO is a long-term game — we call that a myth. At Crawlhack, we’ve
                                        developed a proven, data-driven formula that accelerates results within the
                                        first 30 days. By focusing on high-impact technical fixes, content optimization,
                                        and smart.
                                        Why Choose Us
                                        targeting, we maximize every dollar of your budget — delivering visible</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-cover bg-center bg-no-repeat bg-footer">
        <div class="container mx-auto px-5 2xl:px-0 py-20">
            <div class="lg:grid lg:grid-cols-2 lg:gap-6">
                <img src="{{ asset('assets/images/Icon Logo (White Version).svg') }}" class="w-32 mb-8" alt="Crawlhack Logo" />
                <div class="md:grid md:grid-cols-2 space-y-10 md:gap-12">
                    <div>
                        <p class="text-lg lg:text-xl font-semibold text-white mb-5">Contact Info</p>
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('assets/images/Vector (3).svg') }}" alt="CrawlHack Launchpad" />
                            <p class="text-white text-sm">Office</p>
                        </div>
                        <p class="text-white mt-1 mb-5">Ngentak Baturetno Banguntapan Bantul, Special Region of
                            Yogyakarta, Indonesia, 55197</p>
                        <div class="flex items-center gap-2 mb-1">
                            <img src="{{ asset('assets/images/logos_google-gmail.svg') }}"
                                alt="CrawlHack Launchpad" />
                            <p class="text-white text-sm">E-Mail</p>
                        </div>
                        <a href="mailto:agency@crawlhack.com" class="text-white mt-1">agency@crawlhack.com </a>
                    </div>
                    <div>
                        <p class="text-lg lg:text-xl font-semibold text-white mb-5">Menu</p>
                        <div class="flex flex-col gap-2 gap-y-4">
                            <a href="{{ url('/#pricing') }}" class="text-white">Pricing</a>
                            <a href="{{ url('/#about-us') }}" class="text-white">About Us</a>
                            <a href="{{ url('/#services') }}" class="text-white">Services</a>
                            <a href="{{ url('/#why-us') }}" class="text-white">Why Us</a>
                            <a href="{{ url('/#our-framework') }}" class="text-white">Our Framework</a>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-white mt-10">© {{ date('Y') }} Crawlhack Digital Agency. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>
