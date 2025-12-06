<!DOCTYPE html>
<html lang="en">

<?php include 'header.php'; ?>

<body class="bg-gray-50">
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

    <div class="tab-content" id="contact-page">
        <section class="py-12 md:py-20 bg-gradient-to-b from-blue-50 to-white">
            <div class="container mx-auto px-4">
                <div class="max-w-7xl mx-auto">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 text-center">Get in Touch</h1>
                    <p class="text-xl text-gray-600 mb-12 text-center max-w-3xl mx-auto">Have questions about our AI chatbot platform? Our team is here to help you find the perfect solution for your business.</p>
                    <div class="grid md:grid-cols-2 gap-12">
                        <!-- Contact Form -->
                        <div class="bg-white rounded-lg shadow-lg p-8">
                            <h2 class="text-2xl font-bold mb-6">Send Us a Message</h2>
                            <form>
                                <div class="mb-6">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input type="text" id="name" class="w-full px-4 py-3 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none transition" placeholder="Your name">
                                </div>
                                <div class="mb-6">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="email" class="w-full px-4 py-3 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none transition" placeholder="your.email@example.com">
                                </div>
                                <div class="mb-6">
                                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <div class="relative">
                                        <select id="subject" class="w-full px-4 py-3 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none transition appearance-none pr-8">
                                            <option value="" disabled selected>Select a subject</option>
                                            <option value="sales">Sales Inquiry</option>
                                            <option value="support">Technical Support</option>
                                            <option value="billing">Billing Question</option>
                                            <option value="partnership">Partnership Opportunity</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                            <i class="ri-arrow-down-s-line text-gray-400"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea id="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded focus:ring-2 focus:ring-primary focus:border-primary outline-none transition" placeholder="How can we help you?"></textarea>
                                </div>
                                <div class="mb-6">
                                    <label class="custom-checkbox">
                                        <input type="checkbox">
                                        <span class="checkmark"></span>
                                        <span class="text-sm text-gray-700">I agree to receive communications from your company</span>
                                    </label>
                                </div>
                                <button type="submit" class="w-full bg-primary text-white py-3 !rounded-button font-medium hover:bg-primary/90 transition-colors whitespace-nowrap">Send Message</button>
                            </form>
                        </div>
                        <!-- Contact Information -->
                        <div>
                            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                                <h2 class="text-2xl font-bold mb-6">Contact Information</h2>
                                <div class="space-y-6">
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary mr-4">
                                            <i class="ri-map-pin-line"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium">Office Address</h3>
                                            <p class="text-gray-600">123 Innovation Drive, Suite 400<br>San Francisco, CA 94103</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary mr-4">
                                            <i class="ri-mail-line"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium">Email Us</h3>
                                            <p class="text-gray-600">info@chatbotcompany.com<br>support@chatbotcompany.com</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary mr-4">
                                            <i class="ri-phone-line"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium">Call Us</h3>
                                            <p class="text-gray-600">+1 (415) 555-1234<br>+1 (800) 555-5678 (Toll-free)</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary mr-4">
                                            <i class="ri-time-line"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium">Business Hours</h3>
                                            <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM PST<br>Saturday - Sunday: Closed</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-8">
                                    <h3 class="font-medium mb-4">Connect With Us</h3>
                                    <div class="flex space-x-4">
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-colors">
                                            <i class="ri-twitter-x-line"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-colors">
                                            <i class="ri-linkedin-line"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-colors">
                                            <i class="ri-facebook-line"></i>
                                        </a>
                                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-colors">
                                            <i class="ri-instagram-line"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white rounded-lg shadow-lg overflow-hidden h-64">
                                <div class="h-full w-full bg-cover bg-center" style="background-image: url('https://public.readdy.ai/gen_page/map_placeholder_1280x720.png')"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12">Frequently Asked Questions</h2>
                <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-2">What is the typical response time?</h3>
                        <p class="text-gray-600">We aim to respond to all inquiries within 24 hours during business days. For urgent matters, please call our support line for immediate assistance.</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-2">Do you offer product demos?</h3>
                        <p class="text-gray-600">Yes, we offer personalized product demos for businesses interested in our Professional and Enterprise plans. You can schedule a demo through our website or by contacting our sales team.</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-2">How can I get technical support?</h3>
                        <p class="text-gray-600">Existing customers can access our support portal using their account credentials. For urgent issues, please email support@chatbotcompany.com with "URGENT" in the subject line.</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-2">Do you have international offices?</h3>
                        <p class="text-gray-600">While our headquarters is in San Francisco, we have satellite offices in London, Singapore, and Sydney to better serve our global customers.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="bg-primary text-white py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-6">Ready to get started?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">Transform your customer experience with our AI-powered chatbot platform.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button class="bg-white text-primary px-8 py-3 !rounded-button font-medium hover:bg-gray-100 transition-colors whitespace-nowrap">Start Free Trial</button>
                    <button class="bg-transparent border border-white text-white px-8 py-3 !rounded-button font-medium hover:bg-white/10 transition-colors whitespace-nowrap">View Pricing</button>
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
                document.querySelectorAll('nav a').forEach(link => {
                    link.classList.remove('text-primary', 'border-b-2', 'border-primary', 'pb-1');
                });
                navContactLink.classList.add('text-primary', 'border-b-2', 'border-primary', 'pb-1');
            };
            const switchToPricing = function() {
                pricingPage.classList.add('active');
                contactPage.classList.remove('active');
                showPricingBtn.classList.add('bg-primary', 'text-white');
                showPricingBtn.classList.remove('bg-gray-200', 'text-gray-700');
                showContactBtn.classList.add('bg-gray-200', 'text-gray-700');
                showContactBtn.classList.remove('bg-primary', 'text-white');
                document.querySelectorAll('nav a').forEach(link => {
                    link.classList.remove('text-primary', 'border-b-2', 'border-primary', 'pb-1');
                });
                document.querySelector('nav a[href="#"]:nth-child(3)').classList.add('text-primary', 'border-b-2', 'border-primary', 'pb-1');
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