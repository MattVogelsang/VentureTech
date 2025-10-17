<?php
/**
 * Template Name: Homepage
 */

get_header(); ?>

<main class="min-h-screen bg-slate-900 text-white">
    <!-- Hero Section -->
    <section class="hero-gradient py-20 lg:py-32">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <h1 class="text-5xl lg:text-7xl font-bold font-sans leading-tight">
                        Excellence Excels.
                    </h1>
                    
                    <div class="space-y-6 text-lg text-slate-300">
                        <p>
                            VentureTech Solutions is a full-service recruitment firm specializing in 
                            Customer Service, Sales, Marketing, IT, Operations, and Finance.
                        </p>
                        <p>
                            We connect top talent with leading companies, ensuring the perfect match 
                            for both candidates and employers.
                        </p>
                    </div>
                    
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="card">
                            <div class="text-2xl font-bold text-white">100+</div>
                            <div class="text-slate-300">sites managed</div>
                        </div>
                        <div class="card">
                            <div class="text-2xl font-bold text-white">145%</div>
                            <div class="text-slate-300">increase in leads</div>
                        </div>
                        <div class="card">
                            <div class="text-2xl font-bold text-white">30</div>
                            <div class="text-slate-300">years of service</div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Content - Hero Image -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl p-8 h-96 lg:h-[500px] flex items-center justify-center">
                        <div class="text-center">
                            <i class="fas fa-hand-pointing-up text-6xl text-white mb-4"></i>
                            <div class="text-white text-lg font-semibold">Guiding Your Success</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services Section -->
    <section class="py-20 bg-slate-800">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl lg:text-6xl font-bold mb-16 text-center">
                / Services
            </h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- IT Specialties Card -->
                <div class="card group hover:bg-slate-700 transition-colors">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-microchip text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">IT Specialties</h3>
                        <p class="text-slate-300 mb-6">
                            Expert recruitment for technology roles including software development, 
                            cybersecurity, and IT infrastructure.
                        </p>
                        <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">
                            Learn More →
                        </a>
                    </div>
                </div>
                
                <!-- Digital Marketing Card -->
                <div class="card group hover:bg-slate-700 transition-colors">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-chart-line text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Digital Marketing</h3>
                        <p class="text-slate-300 mb-6">
                            Connect with top digital marketing professionals to grow your brand 
                            and drive online success.
                        </p>
                        <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">
                            Learn More →
                        </a>
                    </div>
                </div>
                
                <!-- Career Opportunities Card -->
                <div class="card group hover:bg-slate-700 transition-colors">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-briefcase text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Career Opportunities</h3>
                        <p class="text-slate-300 mb-6">
                            Discover exciting career opportunities with leading companies 
                            across various industries.
                        </p>
                        <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">
                            Learn More →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
