<?php
/**
 * Template Name: About
 */

get_header(); ?>

<main class="min-h-screen bg-slate-900 text-white">
    <!-- Hero Section -->
    <section class="hero-gradient py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl lg:text-7xl font-bold mb-8">About Us</h1>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                Three decades of excellence in connecting talent with opportunity
            </p>
        </div>
    </section>
    
    <!-- Company Story -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6">Our Story</h2>
                    <p class="text-lg text-slate-300 mb-6">
                        Founded in 1995, VentureTech Solutions has been at the forefront of 
                        recruitment excellence for over 30 years. We started as a small team 
                        with a big vision: to revolutionize how companies find talent and how 
                        professionals discover opportunities.
                    </p>
                    <p class="text-lg text-slate-300 mb-8">
                        Today, we're proud to have facilitated thousands of successful placements 
                        across diverse industries, helping both candidates and companies achieve 
                        their goals through strategic talent acquisition.
                    </p>
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">30+</div>
                            <div class="text-slate-300">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">1000+</div>
                            <div class="text-slate-300">Successful Placements</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-400">500+</div>
                            <div class="text-slate-300">Client Companies</div>
                        </div>
                    </div>
                </div>
                <div class="bg-vt-card rounded-2xl p-8">
                    <div class="text-center">
                        <i class="fas fa-award text-6xl text-blue-400 mb-6"></i>
                        <h3 class="text-2xl font-bold mb-4">Excellence in Recruitment</h3>
                        <p class="text-slate-300">
                            Our commitment to quality and personalized service has made us 
                            a trusted partner for companies and professionals alike.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Values Section -->
    <section class="py-20 bg-slate-800">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-6">Our Values</h2>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    The principles that guide everything we do
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="card text-center">
                    <i class="fas fa-heart text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">Integrity</h3>
                    <p class="text-slate-300">
                        We conduct business with honesty, transparency, and ethical practices 
                        in all our interactions.
                    </p>
                </div>
                
                <div class="card text-center">
                    <i class="fas fa-lightbulb text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">Innovation</h3>
                    <p class="text-slate-300">
                        We continuously evolve our methods and embrace new technologies 
                        to deliver better results.
                    </p>
                </div>
                
                <div class="card text-center">
                    <i class="fas fa-users text-4xl text-blue-400 mb-4"></i>
                    <h3 class="text-xl font-bold mb-4">Partnership</h3>
                    <p class="text-slate-300">
                        We build lasting relationships based on trust, mutual respect, 
                        and shared success.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Team Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-6">Meet Our Team</h2>
                <p class="text-xl text-slate-300 max-w-3xl mx-auto">
                    Experienced professionals dedicated to your success
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="card text-center">
                    <div class="w-24 h-24 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Sarah Johnson</h3>
                    <p class="text-blue-400 mb-4">CEO & Founder</p>
                    <p class="text-slate-300 text-sm">
                        30+ years in recruitment, specializing in executive placements 
                        and strategic talent acquisition.
                    </p>
                </div>
                
                <div class="card text-center">
                    <div class="w-24 h-24 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Michael Chen</h3>
                    <p class="text-blue-400 mb-4">IT Recruitment Director</p>
                    <p class="text-slate-300 text-sm">
                        Technology recruitment expert with deep knowledge of software 
                        development and IT infrastructure roles.
                    </p>
                </div>
                
                <div class="card text-center">
                    <div class="w-24 h-24 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Emily Rodriguez</h3>
                    <p class="text-blue-400 mb-4">Marketing Recruitment Specialist</p>
                    <p class="text-slate-300 text-sm">
                        Digital marketing recruitment specialist with expertise in 
                        connecting brands with top marketing talent.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
