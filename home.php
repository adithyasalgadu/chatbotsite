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
                        <a href="#" class="border-b-2 border-primary text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">Home</a>
                        <a href="https://readdy.ai/home/6280f06b-5b9a-4939-8fd5-e174bf82569c/d16e284d-c6e8-411b-a510-401057ab28f0" data-readdy="true" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Products</a>
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Pricing</a>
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
    <!-- Hero Section -->
    <section class="hero-section relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="w-full md:w-1/2 relative z-10">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">AI-Powered Chatbots for Your Business</h1>
                <p class="mt-6 text-xl text-gray-700 max-w-lg">Transform customer engagement with intelligent chatbots that understand, learn, and deliver exceptional service 24/7.</p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <button class="px-6 py-3 text-base font-medium text-white bg-primary hover:bg-primary/90 shadow-md !rounded-button whitespace-nowrap">Get Started</button>
                    <button class="px-6 py-3 text-base font-medium text-primary bg-white border border-primary hover:bg-gray-50 !rounded-button whitespace-nowrap">Watch Demo</button>
                </div>
                <div class="mt-8 flex items-center space-x-4">
                    <div class="flex -space-x-2">
                        <img class="h-10 w-10 rounded-full border-2 border-white" src="https://readdy.ai/api/search-image?query=professional%2520business%2520woman%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire&width=100&height=100&seq=user1&orientation=squarish" alt="User">
                        <img class="h-10 w-10 rounded-full border-2 border-white" src="https://readdy.ai/api/search-image?query=professional%2520business%2520man%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire&width=100&height=100&seq=user2&orientation=squarish" alt="User">
                        <img class="h-10 w-10 rounded-full border-2 border-white" src="https://readdy.ai/api/search-image?query=professional%2520business%2520woman%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire%2C%2520different%2520ethnicity&width=100&height=100&seq=user3&orientation=squarish" alt="User">
                    </div>
                    <p class="text-sm text-gray-600">Trusted by <span class="font-semibold">2,500+</span> businesses worldwide</p>
                </div>
            </div>
            <div class="hidden md:block absolute right-0 bottom-0 w-1/2 h-full">
                <!-- Animation will be handled by JS -->
                <div class="chat-animation absolute bottom-16 right-16 bg-white rounded-xl shadow-xl p-4 w-80">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                            <i class="ri-robot-line text-primary"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">AI Assistant</p>
                            <p class="text-xs text-gray-500">Online</p>
                        </div>
                    </div>
                    <div class="space-y-3 mb-4">
                        <div class="bg-gray-100 rounded-lg p-3 max-w-[80%]">
                            <p class="text-sm">Hello! How can I help you today?</p>
                        </div>
                        <div class="bg-primary/10 rounded-lg p-3 max-w-[80%] ml-auto">
                            <p class="text-sm">I need information about your pricing plans.</p>
                        </div>
                        <div class="bg-gray-100 rounded-lg p-3 max-w-[80%]">
                            <p class="text-sm">Of course! We offer three plans: Basic, Professional, and Enterprise. Would you like me to explain each one?</p>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="text" placeholder="Type your message..." class="w-full border border-gray-300 rounded-full py-2 pl-4 pr-10 text-sm">
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-primary">
                            <div class="w-6 h-6 flex items-center justify-center">
                                <i class="ri-send-plane-fill"></i>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Benefits Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Why Choose Our AI Chatbots?</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Our intelligent chatbots deliver measurable results for businesses of all sizes.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-customer-service-2-line text-primary"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">24/7 Support</h3>
                    <p class="text-gray-600">Provide instant responses to customer inquiries around the clock, ensuring no opportunity is missed regardless of time zone.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-money-dollar-circle-line text-primary"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Cost Reduction</h3>
                    <p class="text-gray-600">Reduce operational costs by automating routine inquiries and allowing your human agents to focus on complex issues.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
                        <div class="w-6 h-6 flex items-center justify-center">
                            <i class="ri-emotion-happy-line text-primary"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Customer Satisfaction</h3>
                    <p class="text-gray-600">Enhance customer experience with personalized interactions that learn from each conversation to deliver better service.</p>
                </div>
            </div>
            <div class="mt-16 text-center">
                <div class="flex flex-col md:flex-row items-center justify-center gap-6">
                    <div class="flex items-center space-x-6">
                        <div class="flex flex-col items-center">
                            <span class="text-4xl font-bold text-primary">98%</span>
                            <span class="text-sm text-gray-600">Resolution Rate</span>
                        </div>
                        <div class="h-12 w-px bg-gray-200"></div>
                        <div class="flex flex-col items-center">
                            <span class="text-4xl font-bold text-primary">65%</span>
                            <span class="text-sm text-gray-600">Cost Savings</span>
                        </div>
                        <div class="h-12 w-px bg-gray-200"></div>
                        <div class="flex flex-col items-center">
                            <span class="text-4xl font-bold text-primary">24/7</span>
                            <span class="text-sm text-gray-600">Availability</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Templates Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Featured Chatbot Templates</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Ready-to-use templates designed for various industries and use cases.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="template-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=professional%2520customer%2520service%2520chatbot%2520interface%2520on%2520laptop%2520screen%2C%2520clean%2520design%2C%2520blue%2520color%2520scheme%2C%2520showing%2520conversation%2520with%2520customer%2C%2520high%2520quality%2C%2520realistic&width=600&height=400&seq=template1&orientation=landscape" alt="Customer Service Template" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">Customer Service Pro</h3>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Retail</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Handle customer inquiries, process returns, and provide order status updates automatically.</p>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Purchase</button>
                        </div>
                    </div>
                </div>
                <div class="template-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=healthcare%2520medical%2520chatbot%2520interface%2520on%2520tablet%2520screen%2C%2520clean%2520design%2C%2520light%2520blue%2520and%2520white%2520color%2520scheme%2C%2520showing%2520appointment%2520scheduling%2C%2520high%2520quality%2C%2520realistic&width=600&height=400&seq=template2&orientation=landscape" alt="Healthcare Template" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">Healthcare Assistant</h3>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Healthcare</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Schedule appointments, answer FAQs, and provide basic medical information to patients.</p>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Purchase</button>
                        </div>
                    </div>
                </div>
                <div class="template-card bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="https://readdy.ai/api/search-image?query=financial%2520banking%2520chatbot%2520interface%2520on%2520smartphone%2520screen%2C%2520elegant%2520design%2C%2520dark%2520blue%2520and%2520white%2520color%2520scheme%2C%2520showing%2520account%2520balance%2520and%2520transaction%2520history%2C%2520high%2520quality%2C%2520realistic&width=600&height=400&seq=template3&orientation=landscape" alt="Finance Template" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">Financial Advisor</h3>
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Finance</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Provide account information, process transactions, and offer financial guidance to customers.</p>
                        <div class="flex space-x-3">
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-primary border border-primary hover:bg-primary/5 !rounded-button whitespace-nowrap">Try Demo</button>
                            <button class="flex-1 px-3 py-2 text-xs font-medium text-white bg-primary hover:bg-primary/90 !rounded-button whitespace-nowrap">Purchase</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-12 text-center">
                <a href="#" class="inline-flex items-center text-primary font-medium">
                    View all templates
                    <div class="ml-2 w-5 h-5 flex items-center justify-center">
                        <i class="ri-arrow-right-line"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <!-- Testimonials Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">What Our Clients Say</h2>
                <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">Hear from businesses that have transformed their customer engagement with our AI chatbots.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"Implementing this AI chatbot has transformed our customer service operations. We've seen a 45% reduction in response time and a significant increase in customer satisfaction scores."</p>
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full" src="https://readdy.ai/api/search-image?query=professional%2520business%2520woman%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire&width=100&height=100&seq=testimonial1&orientation=squarish" alt="User">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Rebecca Thompson</p>
                            <p class="text-xs text-gray-500">Customer Service Director, GlobalTech</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-half-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"The ROI on this chatbot solution has been incredible. We've reduced our support costs by 60% while handling 3x more inquiries. The AI's ability to learn from interactions is impressive."</p>
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full" src="https://readdy.ai/api/search-image?query=professional%2520business%2520man%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire&width=100&height=100&seq=testimonial2&orientation=squarish" alt="User">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Michael Chen</p>
                            <p class="text-xs text-gray-500">CTO, Nexus Innovations</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                        <div class="text-primary">
                            <div class="w-5 h-5 flex items-center justify-center">
                                <i class="ri-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"As a small business, we couldn't afford a 24/7 support team. This chatbot solution has been a game-changer, allowing us to provide instant support to customers around the clock."</p>
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full" src="https://readdy.ai/api/search-image?query=professional%2520business%2520woman%2520headshot%2520portrait%2520with%2520neutral%2520background%2C%2520high%2520quality%2C%2520realistic%2C%2520professional%2520attire%2C%2520different%2520ethnicity&width=100&height=100&seq=testimonial3&orientation=squarish" alt="User">
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">Sarah Johnson</p>
                            <p class="text-xs text-gray-500">Founder, Bloom Boutique</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-primary to-purple-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Transform Your Customer Experience?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Join thousands of businesses already using our AI chatbots to provide exceptional customer service.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button class="px-6 py-3 text-base font-medium text-primary bg-white hover:bg-gray-100 shadow-md !rounded-button whitespace-nowrap">Get Started</button>
                <button class="px-6 py-3 text-base font-medium text-white bg-transparent border border-white hover:bg-white/10 !rounded-button whitespace-nowrap">Schedule a Demo</button>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <script id="chatAnimation">
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = [{
                    type: 'bot',
                    text: 'Hello! How can I help you today?'
                },
                {
                    type: 'user',
                    text: 'I need information about your pricing plans.'
                },
                {
                    type: 'bot',
                    text: 'Of course! We offer three plans: Basic, Professional, and Enterprise. Would you like me to explain each one?'
                },
                {
                    type: 'user',
                    text: 'Yes, please tell me about the Professional plan.'
                },
                {
                    type: 'bot',
                    text: 'The Professional plan is $99/month and includes up to 10,000 conversations, advanced analytics, and priority support.'
                }
            ];
            const chatContainer = document.querySelector('.chat-animation');
            if (!chatContainer) return;
            const messagesContainer = chatContainer.querySelector('.space-y-3');
            let currentMessageIndex = 3;

            function addMessage() {
                if (currentMessageIndex >= chatMessages.length) return;
                const message = chatMessages[currentMessageIndex];
                const messageEl = document.createElement('div');
                messageEl.className = message.type === 'bot' ?
                    'bg-gray-100 rounded-lg p-3 max-w-[80%]' :
                    'bg-primary/10 rounded-lg p-3 max-w-[80%] ml-auto';
                messageEl.innerHTML = `<p class="text-sm">${message.text}</p>`;
                messageEl.style.opacity = '0';
                messageEl.style.transform = 'translateY(10px)';
                messageEl.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                messagesContainer.appendChild(messageEl);
                setTimeout(() => {
                    messageEl.style.opacity = '1';
                    messageEl.style.transform = 'translateY(0)';
                }, 100);
                currentMessageIndex++;
                if (currentMessageIndex < chatMessages.length) {
                    setTimeout(addMessage, 2000);
                }
            }
            setTimeout(addMessage, 3000);
        });
    </script>
</body>

</html>