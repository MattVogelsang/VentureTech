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
                    <div class="rounded-2xl overflow-hidden h-96 lg:h-[500px]">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/shutterstock_2437554181 1.png" 
                             alt="VentureTech Solutions - Excellence in Recruitment" 
                             class="w-full h-full object-cover">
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
                            We manage IT infrastructure and services for businesses, ensuring 
                            seamless technology operations and support.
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
                            We focus on creating responsive designs and increasing conversion 
                            rates through strategic digital marketing approaches.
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
                            Our recruitment methodology focuses on connecting professionals 
                            with companies through personalized matching processes.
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
