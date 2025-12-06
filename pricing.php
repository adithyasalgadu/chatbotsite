<!DOCTYPE html>
<html lang="en">

<?php include 'header.php'; ?>

<body class="bg-gray-50 ">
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
    <div class="tab-content active" id="pricing-page">
        <section class="py-20 bg-gradient-to-b from-blue-50 to-white">
            <div class="container mx-auto px-4 text-center max-w-4xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Choose the Right Plan for Your Business</h1>
                <p class="text-xl text-gray-600 mb-12">Get access to our powerful AI chatbot platform with flexible pricing options designed to scale with your needs.</p>
                <div class="flex justify-center mb-12">
                    <div class="bg-white p-1 rounded-full shadow-sm inline-flex">
                        <button id="monthly-btn" class="px-6 py-2 rounded-full bg-primary text-white font-medium !rounded-button whitespace-nowrap">Monthly</button>
                        <button id="annual-btn" class="px-6 py-2 rounded-full text-gray-700 font-medium !rounded-button whitespace-nowrap">Annual (Save 20%)</button>
                    </div>
                </div>
            </div>
            <div class="container mx-auto px-4">
                <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <!-- Basic Plan -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100 transition-transform hover:scale-105">
                        <div class="p-8">
                            <h3 class="text-xl font-bold mb-4">Basic</h3>
                            <div class="flex items-end mb-6">
                                <span class="text-4xl font-bold">$29</span>
                                <span class="text-gray-500 ml-2">/month</span>
                            </div>
                            <p class="text-gray-600 mb-6">Perfect for small businesses just getting started with AI chatbots.</p>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>1 chatbot</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>5,000 messages/month</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Basic analytics</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Email support</span>
                                </li>
                            </ul>
                            <button class="w-full bg-white text-primary border border-primary py-3 !rounded-button font-medium hover:bg-primary/5 transition-colors whitespace-nowrap">Get Started</button>
                        </div>
                    </div>
                    <!-- Professional Plan -->
                    <div class="bg-white rounded-lg shadow-xl overflow-hidden border-2 border-primary relative transform scale-105">
                        <div class="absolute top-0 right-0 bg-primary text-white px-4 py-1 text-sm font-medium">Most Popular</div>
                        <div class="p-8">
                            <h3 class="text-xl font-bold mb-4">Professional</h3>
                            <div class="flex items-end mb-6">
                                <span class="text-4xl font-bold">$89</span>
                                <span class="text-gray-500 ml-2">/month</span>
                            </div>
                            <p class="text-gray-600 mb-6">Ideal for growing businesses that need advanced AI capabilities.</p>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>5 chatbots</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>25,000 messages/month</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Advanced analytics</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Priority support</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Custom chatbot training</span>
                                </li>
                            </ul>
                            <button class="w-full bg-primary text-white py-3 !rounded-button font-medium hover:bg-primary/90 transition-colors whitespace-nowrap">Get Started</button>
                        </div>
                    </div>
                    <!-- Enterprise Plan -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100 transition-transform hover:scale-105">
                        <div class="p-8">
                            <h3 class="text-xl font-bold mb-4">Enterprise</h3>
                            <div class="flex items-end mb-6">
                                <span class="text-4xl font-bold">$249</span>
                                <span class="text-gray-500 ml-2">/month</span>
                            </div>
                            <p class="text-gray-600 mb-6">For large organizations requiring maximum customization and scale.</p>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Unlimited chatbots</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>100,000 messages/month</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Enterprise analytics</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>24/7 dedicated support</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>Custom integrations</span>
                                </li>
                                <li class="flex items-start">
                                    <div class="w-5 h-5 flex items-center justify-center text-primary mr-2 mt-0.5">
                                        <i class="ri-check-line"></i>
                                    </div>
                                    <span>SLA guarantees</span>
                                </li>
                            </ul>
                            <button class="w-full bg-white text-primary border border-primary py-3 !rounded-button font-medium hover:bg-primary/5 transition-colors whitespace-nowrap">Contact Sales</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Feature Comparison</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-lg">
                        <thead>
                            <tr class="bg-gray-50 text-left">
                                <th class="py-4 px-6 font-medium">Features</th>
                                <th class="py-4 px-6 font-medium text-center">Basic</th>
                                <th class="py-4 px-6 font-medium text-center">Professional</th>
                                <th class="py-4 px-6 font-medium text-center">Enterprise</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t border-gray-100">
                                <td class="py-4 px-6">Number of chatbots</td>
                                <td class="py-4 px-6 text-center">1</td>
                                <td class="py-4 px-6 text-center">5</td>
                                <td class="py-4 px-6 text-center">Unlimited</td>
                            </tr>
                            <tr class="border-t border-gray-100 bg-gray-50">
                                <td class="py-4 px-6">Monthly messages</td>
                                <td class="py-4 px-6 text-center">5,000</td>
                                <td class="py-4 px-6 text-center">25,000</td>
                                <td class="py-4 px-6 text-center">100,000</td>
                            </tr>
                            <tr class="border-t border-gray-100">
                                <td class="py-4 px-6">AI model customization</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-gray-400">
                                        <i class="ri-close-line"></i>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-primary">
                                        <i class="ri-check-line"></i>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-primary">
                                        <i class="ri-check-line"></i>
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-t border-gray-100 bg-gray-50">
                                <td class="py-4 px-6">Multilingual support</td>
                                <td class="py-4 px-6 text-center">3 languages</td>
                                <td class="py-4 px-6 text-center">10 languages</td>
                                <td class="py-4 px-6 text-center">All languages</td>
                            </tr>
                            <tr class="border-t border-gray-100">
                                <td class="py-4 px-6">Analytics dashboard</td>
                                <td class="py-4 px-6 text-center">Basic</td>
                                <td class="py-4 px-6 text-center">Advanced</td>
                                <td class="py-4 px-6 text-center">Enterprise</td>
                            </tr>
                            <tr class="border-t border-gray-100 bg-gray-50">
                                <td class="py-4 px-6">Custom integrations</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-gray-400">
                                        <i class="ri-close-line"></i>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">3 integrations</td>
                                <td class="py-4 px-6 text-center">Unlimited</td>
                            </tr>
                            <tr class="border-t border-gray-100">
                                <td class="py-4 px-6">Support</td>
                                <td class="py-4 px-6 text-center">Email</td>
                                <td class="py-4 px-6 text-center">Priority</td>
                                <td class="py-4 px-6 text-center">24/7 Dedicated</td>
                            </tr>
                            <tr class="border-t border-gray-100 bg-gray-50">
                                <td class="py-4 px-6">SLA guarantees</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-gray-400">
                                        <i class="ri-close-line"></i>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-gray-400">
                                        <i class="ri-close-line"></i>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="w-5 h-5 mx-auto flex items-center justify-center text-primary">
                                        <i class="ri-check-line"></i>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-4 max-w-4xl">
                <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-medium mb-2">Can I switch plans at any time?</h3>
                        <p class="text-gray-600">Yes, you can upgrade or downgrade your plan at any time. When upgrading, the new features will be available immediately. When downgrading, changes will take effect at the start of your next billing cycle.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-medium mb-2">How do you count messages?</h3>
                        <p class="text-gray-600">A message is counted each time your chatbot responds to a user query. Multiple back-and-forth exchanges with a single user count as separate messages. System notifications and status updates are not counted toward your monthly limit.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-medium mb-2">Do you offer custom pricing for larger organizations?</h3>
                        <p class="text-gray-600">Yes, for organizations with specific needs beyond our Enterprise plan, we offer custom pricing. Please contact our sales team to discuss your requirements and we'll create a tailored solution for your business.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-medium mb-2">Is there a free trial available?</h3>
                        <p class="text-gray-600">We offer a 14-day free trial on all plans so you can test our platform before committing. No credit card is required to start your trial, and you can upgrade to a paid plan at any time.</p>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h3 class="text-lg font-medium mb-2">What payment methods do you accept?</h3>
                        <p class="text-gray-600">We accept all major credit cards (Visa, Mastercard, American Express), PayPal, and bank transfers for annual plans. Enterprise customers can also arrange for invoicing with net-30 payment terms.</p>
                    </div>
                </div>
                <div class="mt-12 text-center">
                    <p class="text-gray-600 mb-6">Still have questions? We're here to help.</p>
                    <a href="#" class="inline-flex items-center text-primary font-medium hover:underline">
                        Contact our sales team
                        <i class="ri-arrow-right-line ml-2"></i>
                    </a>
                </div>
            </div>
        </section>
        <section class="bg-primary text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-6">Ready to transform your customer experience?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">Join thousands of businesses using our AI chatbots to deliver exceptional customer service 24/7.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="bg-white text-primary px-8 py-3 !rounded-button font-medium hover:bg-gray-100 transition-colors whitespace-nowrap">Start Free Trial</button>
                    <button class="bg-transparent border border-white text-white px-8 py-3 !rounded-button font-medium hover:bg-white/10 transition-colors whitespace-nowrap">Schedule Demo</button>
                </div>
            </div>
        </section>
    </div>

    <?php include 'footer.php'; ?>

    <!-- Chat Widget -->
    <div class="fixed bottom-6 right-6 z-50">
        <button id="chat-toggle" class="w-14 h-14 rounded-full bg-primary text-white shadow-lg flex items-center justify-center hover:bg-primary/90 transition-colors">
            <i class="ri-message-3-line text-xl"></i>
        </button>
    </div>
    
    <script id="pricing-toggle-script">
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyBtn = document.getElementById('monthly-btn');
            const annualBtn = document.getElementById('annual-btn');
            monthlyBtn.addEventListener('click', function() {
                monthlyBtn.classList.add('bg-primary', 'text-white');
                monthlyBtn.classList.remove('text-gray-700');
                annualBtn.classList.remove('bg-primary', 'text-white');
                annualBtn.classList.add('text-gray-700');
            });
            annualBtn.addEventListener('click', function() {
                annualBtn.classList.add('bg-primary', 'text-white');
                annualBtn.classList.remove('text-gray-700');
                monthlyBtn.classList.remove('bg-primary', 'text-white');
                monthlyBtn.classList.add('text-gray-700');
            });
        });
    </script>
    <script id="page-switcher-script">
        document.addEventListener('DOMContentLoaded', function() {
            const pricingPage = document.getElementById('pricing-page');
            const contactPage = document.getElementById('contact-page');
            const showPricingBtn = document.getElementById('show-pricing');
            const showContactBtn = document.getElementById('show-contact');
            const navContactLink = document.getElementById('nav-contact');
            const switchToContact = function() {
                contactPage.classList.add('active');
                pricingPage.classList.remove('active');
                showContactBtn.classList.add('bg-primary', 'text-white');
                showContactBtn.classList.remove('bg-gray-200', 'text-gray-700');
                showPricingBtn.classList.add('bg-gray-200', 'text-gray-700');
                showPricingBtn.classList.remove('bg-primary', 'text-white');
            };
            const switchToPricing = function() {
                pricingPage.classList.add('active');
                contactPage.classList.remove('active');
                showPricingBtn.classList.add('bg-primary', 'text-white');
                showPricingBtn.classList.remove('bg-gray-200', 'text-gray-700');
                showContactBtn.classList.add('bg-gray-200', 'text-gray-700');
                showContactBtn.classList.remove('bg-primary', 'text-white');
            };
            showPricingBtn.addEventListener('click', switchToPricing);
            showContactBtn.addEventListener('click', switchToContact);
            navContactLink.addEventListener('click', function(e) {
                e.preventDefault();
                switchToContact();
            });
        });
    </script>
    <script id="chat-widget-script">
        document.addEventListener('DOMContentLoaded', function() {
            const chatToggle = document.getElementById('chat-toggle');
            chatToggle.addEventListener('click', function() {
                alert('Chat widget would open here in a real implementation');
            });
        });
    </script>
</body>

</html>