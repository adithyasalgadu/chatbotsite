<!DOCTYPE html>
<html lang="en">

<?php include 'header.php'; ?>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="#" class="text-2xl font-['Pacifico'] text-primary">logo</a>
                    <div class="hidden md:ml-10 md:flex md:space-x-8">
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Home</a>
                        <a href="https://chatbot.ai/home/6280f06b-5b9a-4939-8fd5-e174bf82569c/7a3830d1-8323-4245-8eb3-e9bffc8eb1eb" data-readdy="true" class="border-b-2 border-primary text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">Products</a>
                        <a href="https://chatbot.ai/home/6280f06b-5b9a-4939-8fd5-e174bf82569c/48cebe53-245d-4d79-8d16-ad3ec4e47059" data-readdy="true" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Pricing</a>
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Features</a>
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Contact</a>
                    </div>
                </div>
                <div class="flex items-center">
                    <button class="ml-4 px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Get Started</button>
                    <div class="ml-4 md:hidden flex items-center">
                        <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-menu-line ri-lg"></i>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- Breadcrumbs -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-1 text-sm">
                    <li class="breadcrumb-item">
                        <a href="#" class="text-gray-500 hover:text-gray-700">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="text-gray-900 font-medium">Products</span>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Hero Section -->
    <section class="bg-white py-12 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">AI-Powered Chatbot Solutions</h1>
                <p class="text-xl text-gray-600 mb-8">Discover our comprehensive suite of intelligent chatbots designed to transform your business operations and customer experience.</p>
                <div class="flex justify-center gap-4">
                    <button class="px-6 py-3 text-base font-medium text-white bg-primary hover:bg-primary/90 shadow-md !rounded-button whitespace-nowrap">Explore Products</button>
                    <button class="px-6 py-3 text-base font-medium text-primary bg-white border border-primary hover:bg-gray-50 !rounded-button whitespace-nowrap">Schedule Demo</button>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Categories Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Chatbot Categories</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Specialized AI solutions for every business need</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <div class="w-8 h-8 flex items-center justify-center">
                            <i class="ri-customer-service-2-line text-blue-600"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">Customer Service Bots</h3>
                    <p class="text-gray-600 text-center mb-6">Automate support, answer FAQs, and resolve customer issues 24/7 with intelligent conversational AI.</p>
                    <div class="text-center">
                        <button class="px-4 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Learn More</button>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <div class="w-8 h-8 flex items-center justify-center">
                            <i class="ri-line-chart-line text-purple-600"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">Sales & Marketing Bots</h3>
                    <p class="text-gray-600 text-center mb-6">Generate leads, qualify prospects, and guide customers through the sales funnel with conversational marketing.</p>
                    <div class="text-center">
                        <button class="px-4 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Learn More</button>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <div class="w-8 h-8 flex items-center justify-center">
                            <i class="ri-team-line text-green-600"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">HR & Internal Bots</h3>
                    <p class="text-gray-600 text-center mb-6">Streamline employee onboarding, answer HR questions, and automate internal processes with AI assistants.</p>
                    <div class="text-center">
                        <button class="px-4 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Products Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Featured Products</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Our flagship AI chatbot solutions</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=modern%2520customer%2520service%2520chatbot%2520interface%2520on%2520computer%2520screen%2520with%2520clean%2520design%2C%2520showing%2520conversation%2520flow%2520with%2520customer%2C%2520professional%2520UI%2C%2520blue%2520color%2520scheme%2C%2520high%2520quality%2C%2520photorealistic%2C%2520product%2520showcase&width=600&height=400&seq=product1&orientation=landscape" alt="CustomerBot Pro" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900">CustomerBot Pro</h3>
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Customer Service</span>
                        </div>
                        <ul class="mb-6 space-y-2">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">24/7 automated customer support</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Multi-language support (40+ languages)</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Seamless CRM integration</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Advanced analytics dashboard</span>
                            </li>
                        </ul>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-900 font-medium">From $79/month</span>
                            <div class="flex space-x-2">
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-slack-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-microsoft-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-whatsapp-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Get Started</button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=modern%2520sales%2520chatbot%2520interface%2520on%2520tablet%2520showing%2520lead%2520generation%2520conversation%2C%2520product%2520recommendations%2C%2520clean%2520design%2C%2520purple%2520color%2520scheme%2C%2520high%2520quality%2C%2520photorealistic%2C%2520product%2520showcase&width=600&height=400&seq=product2&orientation=landscape" alt="SalesBot AI" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900">SalesBot AI</h3>
                            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Sales & Marketing</span>
                        </div>
                        <ul class="mb-6 space-y-2">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Lead qualification & scoring</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Product recommendations</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Appointment scheduling</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Sales pipeline integration</span>
                            </li>
                        </ul>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-900 font-medium">From $99/month</span>
                            <div class="flex space-x-2">
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-salesforce-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-facebook-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-instagram-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Get Started</button>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=modern%2520HR%2520chatbot%2520interface%2520on%2520laptop%2520showing%2520employee%2520onboarding%2520conversation%2C%2520clean%2520design%2C%2520green%2520color%2520scheme%2C%2520high%2520quality%2C%2520photorealistic%2C%2520product%2520showcase&width=600&height=400&seq=product3&orientation=landscape" alt="WorkplaceBot" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900">WorkplaceBot</h3>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">HR & Internal</span>
                        </div>
                        <ul class="mb-6 space-y-2">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Employee onboarding automation</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">HR policy Q&A</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">IT help desk automation</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-5 h-5 text-green-500 mt-0.5">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="ml-2 text-gray-600">Employee satisfaction tracking</span>
                            </li>
                        </ul>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-900 font-medium">From $89/month</span>
                            <div class="flex space-x-2">
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-microsoft-teams-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-slack-fill"></i>
                                </div>
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500">
                                    <i class="ri-google-fill"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-sm font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Get Started</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-12 text-center">
                <a href="#" class="inline-flex items-center text-primary font-medium">
                    View all products
                    <div class="ml-2 w-5 h-5 flex items-center justify-center">
                        <i class="ri-arrow-right-line"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <!-- Comparison Table Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Product Comparison</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Find the perfect AI chatbot solution for your business needs</p>
            </div>
            <div class="mb-6 flex justify-center items-center">
                <span class="text-sm text-gray-600 mr-3">Monthly</span>
                <label class="toggle-switch">
                    <input type="checkbox" id="pricingToggle">
                    <span class="toggle-slider"></span>
                </label>
                <span class="text-sm text-gray-600 ml-3">Annual <span class="text-green-600 font-medium">(Save 20%)</span></span>
            </div>
            <div class="overflow-x-auto bg-white rounded-xl shadow-md">
                <table class="w-full comparison-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider border-b">Features</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider border-b">Basic</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider border-b relative">
                                <span class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-primary text-white text-xs py-1 px-3 rounded-full">Popular</span>
                                Professional
                            </th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider border-b">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Monthly Price</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">$49</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">$99</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">$199</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Monthly Conversations</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">5,000</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">20,000</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">Unlimited</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">AI Language Model</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">Standard</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">Advanced</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">Enterprise-grade</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Multi-language Support</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">5 languages</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">20 languages</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">40+ languages</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Custom Training</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Basic</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Advanced</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Enterprise</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Analytics Dashboard</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Basic</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Advanced</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Enterprise</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Integrations</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">5 integrations</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">20+ integrations</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                                <span class="text-xs text-gray-500">Unlimited + API</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Support</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">Email</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">Email & Chat</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">24/7 Priority</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 border-b">Custom Development</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-red-500">
                                    <i class="ri-close-line"></i>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b bg-indigo-50">
                                <div class="w-5 h-5 mx-auto text-red-500">
                                    <i class="ri-close-line"></i>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 border-b">
                                <div class="w-5 h-5 mx-auto text-green-500">
                                    <i class="ri-check-line"></i>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"></td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900">
                                <button class="w-full px-4 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Choose Basic</button>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900 bg-indigo-50">
                                <button class="w-full px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Choose Professional</button>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-900">
                                <button class="w-full px-4 py-2 text-sm font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Choose Enterprise</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <!-- Use Cases Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Industry Use Cases</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Real-world applications of our AI chatbots across different industries</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-shopping-bag-line text-blue-600"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">E-commerce</h3>
                    </div>
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Challenge:</h4>
                        <p class="text-gray-600 mb-4">A leading online retailer was struggling with high cart abandonment rates and customer support backlogs during peak shopping seasons.</p>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Solution:</h4>
                        <p class="text-gray-600">Implemented CustomerBot Pro to provide 24/7 product recommendations, order tracking, and instant support for common customer inquiries.</p>
                    </div>
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Cart Abandonment</span>
                                <p class="text-lg font-semibold text-green-600">-35%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Customer Satisfaction</span>
                                <p class="text-lg font-semibold text-green-600">+42%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Support Tickets</span>
                                <p class="text-lg font-semibold text-green-600">-65%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-hospital-line text-green-600"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Healthcare</h3>
                    </div>
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Challenge:</h4>
                        <p class="text-gray-600 mb-4">A healthcare provider needed to streamline appointment scheduling and reduce the burden on front desk staff for routine patient inquiries.</p>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Solution:</h4>
                        <p class="text-gray-600">Deployed a customized healthcare chatbot to handle appointment scheduling, insurance verification, and common medical questions.</p>
                    </div>
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Staff Efficiency</span>
                                <p class="text-lg font-semibold text-green-600">+45%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Appointment No-shows</span>
                                <p class="text-lg font-semibold text-green-600">-30%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Patient Satisfaction</span>
                                <p class="text-lg font-semibold text-green-600">+38%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-bank-line text-purple-600"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Financial Services</h3>
                    </div>
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Challenge:</h4>
                        <p class="text-gray-600 mb-4">A mid-sized bank was experiencing high call volumes for basic account inquiries and transaction support, leading to long wait times.</p>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Solution:</h4>
                        <p class="text-gray-600">Implemented a secure financial chatbot to handle account balance checks, transaction history, and basic financial advice.</p>
                    </div>
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Call Volume</span>
                                <p class="text-lg font-semibold text-green-600">-55%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Customer Wait Time</span>
                                <p class="text-lg font-semibold text-green-600">-70%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Digital Engagement</span>
                                <p class="text-lg font-semibold text-green-600">+60%</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-hotel-line text-orange-600"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">Hospitality</h3>
                    </div>
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Challenge:</h4>
                        <p class="text-gray-600 mb-4">A hotel chain wanted to improve guest experiences by providing faster responses to inquiries and streamlining the booking process.</p>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Solution:</h4>
                        <p class="text-gray-600">Deployed a multilingual hospitality chatbot to handle reservations, answer property questions, and provide local recommendations.</p>
                    </div>
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex flex-wrap gap-4">
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Direct Bookings</span>
                                <p class="text-lg font-semibold text-green-600">+40%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Response Time</span>
                                <p class="text-lg font-semibold text-green-600">-85%</p>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-lg">
                                <span class="text-sm text-gray-500">Guest Satisfaction</span>
                                <p class="text-lg font-semibold text-green-600">+48%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Integration Options Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Integration Options</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Seamlessly connect our AI chatbots with your existing tools and platforms</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-slack-fill text-4xl text-[#4A154B]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Slack</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Easy Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Connect in minutes with our one-click Slack integration.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-microsoft-fill text-4xl text-[#00A4EF]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Microsoft Teams</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Easy Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Integrate directly with Microsoft Teams for seamless collaboration.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-salesforce-fill text-4xl text-[#00A1E0]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Salesforce</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Medium Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Connect with Salesforce CRM for enhanced customer data integration.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-whatsapp-fill text-4xl text-[#25D366]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">WhatsApp</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Easy Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Deploy your chatbot on WhatsApp for direct customer engagement.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-facebook-messenger-fill text-4xl text-[#0084FF]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Messenger</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Easy Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Connect with Facebook Messenger for social media engagement.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-shopping-cart-2-fill text-4xl text-[#96588A]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">WooCommerce</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Medium Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Integrate with your WooCommerce store for enhanced shopping experiences.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-shopify-fill text-4xl text-[#7AB55C]"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Shopify</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Easy Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Connect with Shopify for automated e-commerce support and sales.</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                        <i class="ri-code-s-slash-line text-4xl text-gray-800"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Custom API</h3>
                    <div class="flex justify-center items-center mb-3">
                        <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Advanced Setup</span>
                    </div>
                    <p class="text-sm text-gray-600">Build custom integrations with our comprehensive API documentation.</p>
                </div>
            </div>
            <div class="mt-12 text-center">
                <a href="#" class="inline-flex items-center text-primary font-medium">
                    View integration documentation
                    <div class="ml-2 w-5 h-5 flex items-center justify-center">
                        <i class="ri-arrow-right-line"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <!-- Performance Metrics Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Performance Metrics</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Real results from businesses using our AI chatbot solutions</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Customer Satisfaction Improvement</h3>
                    <div id="satisfactionChart" class="w-full h-80"></div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Response Time Reduction</h3>
                    <div id="responseTimeChart" class="w-full h-80"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Cost Savings</h3>
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-money-dollar-circle-line text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-2">65%</div>
                    <p class="text-sm text-gray-600">Average reduction in customer support costs after implementing our AI chatbots</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Resolution Rate</h3>
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-check-double-line text-green-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-2">92%</div>
                    <p class="text-sm text-gray-600">First-contact resolution rate for common customer inquiries</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Conversion Lift</h3>
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-shopping-cart-line text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 mb-2">35%</div>
                    <p class="text-sm text-gray-600">Average increase in conversion rates for e-commerce businesses</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Call to Action Section -->
    <section class="py-16 bg-gradient-to-r from-primary to-purple-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Transform Your Business with AI?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Join thousands of businesses already using our AI chatbots to provide exceptional customer experiences and drive growth.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button class="px-6 py-3 text-base font-medium text-primary bg-white hover:bg-gray-100 shadow-md !rounded-button whitespace-nowrap">Get Started Today</button>
                <button class="px-6 py-3 text-base font-medium text-white bg-transparent border border-white hover:bg-white/10 !rounded-button whitespace-nowrap">Schedule a Demo</button>
            </div>
            <p class="mt-6 text-sm text-white/80">No credit card required. 14-day free trial available on all plans.</p>
        </div>
    </section>
    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script id="pricingToggleScript">
        document.addEventListener('DOMContentLoaded', function() {
            const pricingToggle = document.getElementById('pricingToggle');
            if (!pricingToggle) return;
            pricingToggle.addEventListener('change', function() {
                const monthlyPrices = ['$49', '$99', '$199'];
                const annualPrices = ['$39', '$79', '$159'];
                const priceElements = document.querySelectorAll('tr:nth-child(1) td:not(:first-child)');
                if (this.checked) {
                    // Annual pricing
                    priceElements.forEach((el, index) => {
                        el.textContent = annualPrices[index];
                    });
                } else {
                    // Monthly pricing
                    priceElements.forEach((el, index) => {
                        el.textContent = monthlyPrices[index];
                    });
                }
            });
        });
    </script>
    <script id="chartsScript">
        document.addEventListener('DOMContentLoaded', function() {
            // Customer Satisfaction Chart
            const satisfactionChart = document.getElementById('satisfactionChart');
            if (satisfactionChart) {
                const chart = echarts.init(satisfactionChart);
                const option = {
                    animation: false,
                    tooltip: {
                        trigger: 'axis',
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        textStyle: {
                            color: '#1f2937'
                        }
                    },
                    grid: {
                        top: 30,
                        right: 20,
                        bottom: 30,
                        left: 60
                    },
                    xAxis: {
                        type: 'category',
                        data: ['Pre-Implementation', 'Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6'],
                        axisLine: {
                            lineStyle: {
                                color: '#e5e7eb'
                            }
                        },
                        axisLabel: {
                            color: '#1f2937'
                        }
                    },
                    yAxis: {
                        type: 'value',
                        name: 'CSAT Score',
                        min: 60,
                        max: 100,
                        axisLine: {
                            lineStyle: {
                                color: '#e5e7eb'
                            }
                        },
                        axisLabel: {
                            color: '#1f2937',
                            formatter: '{value}%'
                        },
                        splitLine: {
                            lineStyle: {
                                color: '#f3f4f6'
                            }
                        }
                    },
                    series: [{
                        name: 'CSAT Score',
                        type: 'line',
                        data: [72, 78, 83, 87, 90, 92, 94],
                        smooth: true,
                        symbol: 'none',
                        lineStyle: {
                            width: 3,
                            color: 'rgba(87, 181, 231, 1)'
                        },
                        areaStyle: {
                            color: {
                                type: 'linear',
                                x: 0,
                                y: 0,
                                x2: 0,
                                y2: 1,
                                colorStops: [{
                                    offset: 0,
                                    color: 'rgba(87, 181, 231, 0.2)'
                                }, {
                                    offset: 1,
                                    color: 'rgba(87, 181, 231, 0.05)'
                                }]
                            }
                        }
                    }]
                };
                chart.setOption(option);
                window.addEventListener('resize', function() {
                    chart.resize();
                });
            }
            // Response Time Chart
            const responseTimeChart = document.getElementById('responseTimeChart');
            if (responseTimeChart) {
                const chart = echarts.init(responseTimeChart);
                const option = {
                    animation: false,
                    tooltip: {
                        trigger: 'axis',
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        textStyle: {
                            color: '#1f2937'
                        }
                    },
                    grid: {
                        top: 30,
                        right: 20,
                        bottom: 30,
                        left: 60
                    },
                    xAxis: {
                        type: 'category',
                        data: ['Pre-Implementation', 'Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6'],
                        axisLine: {
                            lineStyle: {
                                color: '#e5e7eb'
                            }
                        },
                        axisLabel: {
                            color: '#1f2937'
                        }
                    },
                    yAxis: {
                        type: 'value',
                        name: 'Minutes',
                        axisLine: {
                            lineStyle: {
                                color: '#e5e7eb'
                            }
                        },
                        axisLabel: {
                            color: '#1f2937'
                        },
                        splitLine: {
                            lineStyle: {
                                color: '#f3f4f6'
                            }
                        }
                    },
                    series: [{
                        name: 'Average Response Time',
                        type: 'bar',
                        data: [24, 8, 4, 2, 1.5, 1, 0.5],
                        barWidth: '40%',
                        itemStyle: {
                            color: 'rgba(141, 211, 199, 1)',
                            borderRadius: [4, 4, 0, 0]
                        }
                    }]
                };
                chart.setOption(option);
                window.addEventListener('resize', function() {
                    chart.resize();
                });
            }
        });
    </script>
</body>

</html>