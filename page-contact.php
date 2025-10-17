<?php
/**
 * Template Name: Contact
 */

get_header(); ?>

<main class="min-h-screen bg-slate-900 text-white">
    <!-- Hero Section -->
    <section class="hero-gradient py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl lg:text-7xl font-bold mb-8">Contact Us</h1>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                Ready to take the next step? Let's discuss how we can help you succeed.
            </p>
        </div>
    </section>
    
    <!-- Contact Information -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="card">
                    <h2 class="text-3xl font-bold mb-6">Get In Touch</h2>
                    <form class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="firstName" class="block text-sm font-medium text-slate-300 mb-2">First Name</label>
                                <input type="text" id="firstName" name="firstName" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-medium text-slate-300 mb-2">Last Name</label>
                                <input type="text" id="lastName" name="lastName" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="company" class="block text-sm font-medium text-slate-300 mb-2">Company</label>
                            <input type="text" id="company" name="company" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="service" class="block text-sm font-medium text-slate-300 mb-2">Service Interest</label>
                            <select id="service" name="service" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select a service</option>
                                <option value="it-specialties">IT Specialties</option>
                                <option value="digital-marketing">Digital Marketing</option>
                                <option value="career-opportunities">Career Opportunities</option>
                                <option value="general">General Inquiry</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Message</label>
                            <textarea id="message" name="message" rows="4" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Tell us about your needs..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary w-full">
                            Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="space-y-8">
                    <div class="card">
                        <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-map-marker-alt text-blue-400 text-xl mt-1"></i>
                                <div>
                                    <p class="font-semibold">Address</p>
                                    <p class="text-slate-300">5787 West Sunrise Blvd<br>Plantation, FL 33313</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-envelope text-blue-400 text-xl mt-1"></i>
                                <div>
                                    <p class="font-semibold">Email</p>
                                    <p class="text-slate-300">info@venturetechsolutions.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-phone text-blue-400 text-xl mt-1"></i>
                                <div>
                                    <p class="font-semibold">Phone</p>
                                    <p class="text-slate-300">(954) 555-0123</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3 class="text-2xl font-bold mb-6">Business Hours</h3>
                        <div class="space-y-2 text-slate-300">
                            <div class="flex justify-between">
                                <span>Monday - Friday</span>
                                <span>8:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday</span>
                                <span>9:00 AM - 2:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sunday</span>
                                <span>Closed</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3 class="text-2xl font-bold mb-6">Why Choose Us?</h3>
                        <ul class="space-y-3 text-slate-300">
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-400 mr-3"></i>
                                30+ years of recruitment experience
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-400 mr-3"></i>
                                Personalized approach to every placement
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-400 mr-3"></i>
                                Extensive network of top-tier candidates
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-400 mr-3"></i>
                                Proven track record of success
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Call to Action -->
    <section class="py-20 bg-slate-800">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-slate-300 mb-8 max-w-3xl mx-auto">
                Whether you're looking for your next career opportunity or seeking to fill a key position, 
                we're here to help you succeed.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#" class="btn-primary">Find Your Next Job</a>
                <a href="#" class="bg-transparent border-2 border-blue-400 text-blue-400 px-6 py-3 rounded-lg font-semibold hover:bg-blue-400 hover:text-white transition-colors">
                    Post a Position
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
