<?php
// JP IT Staffing - Testimonials Page
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$page_title = 'Client Testimonials';
$meta_description = 'Read what our clients say about JP IT Staffing. Discover success stories, case studies, and testimonials from companies across various industries.';
$meta_keywords = 'client testimonials, success stories, IT staffing reviews, client feedback, case studies, staffing agency reviews';

// Get all active testimonials
$testimonials = getActiveTestimonials();
?>

<!-- Hero Section -->
<section id="testimonials-hero" class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/testimonials-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Floating Quote Icons -->
    <div class="absolute inset-0 z-0">
        <div class="floating-quotes">
            <i class="fas fa-quote-left absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-quote-right absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-star absolute bottom-30 left-1/4 text-yellow-400/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-award absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-trophy absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
        </div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Client <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Testimonials</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Hear what our clients have to say about their experience with JP IT Staffing
            </p>
        </div>
    </div>
</section>

<!-- Stats Overview -->
<section id="testimonials-stats" class="py-16 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-counter text-4xl md:text-5xl font-bold text-electric-blue mb-2" data-target="98">0</div>
                <div class="text-gray-300 text-sm md:text-base">% Satisfaction</div>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-counter text-4xl md:text-5xl font-bold text-sky-accent mb-2" data-target="500">0</div>
                <div class="text-gray-300 text-sm md:text-base">Successful Placements</div>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-counter text-4xl md:text-5xl font-bold text-electric-blue mb-2" data-target="200">0</div>
                <div class="text-gray-300 text-sm md:text-base">Happy Clients</div>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-counter text-4xl md:text-5xl font-bold text-sky-accent mb-2" data-target="15">0</div>
                <div class="text-gray-300 text-sm md:text-base">Years Trust</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Testimonials -->
<section id="featured-testimonials" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Featured <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Success Stories</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Real experiences from real clients who have transformed their teams with our help
            </p>
        </div>
        
        <?php if (!empty($testimonials)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <div class="testimonial-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-2xl p-8 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20" 
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                        
                        <!-- Rating Stars -->
                        <div class="flex mb-6">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-yellow-400' : 'text-gray-600'; ?> text-xl mr-1"></i>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Testimonial Content -->
                        <blockquote class="text-xl text-gray-300 leading-relaxed mb-8 italic">
                            "<?php echo htmlspecialchars($testimonial['message']); ?>"
                        </blockquote>
                        
                        <!-- Client Information -->
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-electric-blue/20 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-user text-sky-accent text-2xl"></i>
                            </div>
                            <div>
                                <div class="text-white font-semibold text-lg"><?php echo htmlspecialchars($testimonial['client_name']); ?></div>
                                <div class="text-gray-400"><?php echo htmlspecialchars($testimonial['role']); ?></div>
                                <div class="text-sky-accent font-medium"><?php echo htmlspecialchars($testimonial['company']); ?></div>
                            </div>
                        </div>
                        
                        <!-- Company Logo Placeholder -->
                        <div class="mt-6 pt-6 border-t border-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="text-gray-500 text-sm">
                                    <?php echo format_date($testimonial['created_at']); ?>
                                </div>
                                <div class="w-24 h-12 bg-gray-700 rounded flex items-center justify-center">
                                    <span class="text-gray-500 text-xs">Logo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20" data-aos="fade-up">
                <div class="w-24 h-24 bg-electric-blue/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-comments text-sky-accent text-4xl"></i>
                </div>
                <h3 class="text-2xl font-semibold text-white mb-4">Testimonials Coming Soon</h3>
                <p class="text-gray-400 max-w-md mx-auto">
                    We're gathering success stories from our valued clients. Check back soon to see what they have to say about working with JP IT Staffing.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Case Studies -->
<section id="case-studies" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Success <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Case Studies</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Detailed examples of how we've helped companies overcome their staffing challenges
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Case Study 1 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="100"
                 onclick="showCaseStudy('healthcare')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-heartbeat text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">Healthcare IT Transformation</h3>
                <p class="text-gray-400 text-sm mb-4">
                    How a leading healthcare system scaled their IT team to support EHR implementation across 15 facilities.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 45+ Professionals</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 6 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">EHR</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Healthcare</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Full-time</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
            
            <!-- Case Study 2 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="200"
                 onclick="showCaseStudy('fintech')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-university text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">FinTech Startup Scaling</h3>
                <p class="text-gray-400 text-sm mb-4">
                    Rapid team expansion for a fintech startup preparing for Series B funding and product launch.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 25 Engineers</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 3 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">FinTech</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Blockchain</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Contract</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
            
            <!-- Case Study 3 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="300"
                 onclick="showCaseStudy('ecommerce')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-shopping-cart text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">E-Commerce Platform Migration</h3>
                <p class="text-gray-400 text-sm mb-4">
                    Complete team augmentation for enterprise e-commerce platform migration to cloud infrastructure.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 30 Specialists</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 9 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">E-Commerce</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Cloud</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Project</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
            
            <!-- Case Study 4 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="400"
                 onclick="showCaseStudy('manufacturing')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-industry text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">Smart Factory Implementation</h3>
                <p class="text-gray-400 text-sm mb-4">
                    IoT and automation specialists for manufacturing company's Industry 4.0 transformation.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 20 Experts</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 12 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">IoT</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Manufacturing</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Contract</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
            
            <!-- Case Study 5 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="500"
                 onclick="showCaseStudy('government')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-landmark text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">Government Cybersecurity</h3>
                <p class="text-gray-400 text-sm mb-4">
                    Security clearance professionals for federal agency's critical infrastructure protection project.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 15 Specialists</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 18 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Government</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Security</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Full-time</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
            
            <!-- Case Study 6 -->
            <div class="case-study-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="600"
                 onclick="showCaseStudy('edtech')">
                
                <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-graduation-cap text-sky-accent text-xl"></i>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-3">EdTech Platform Development</h3>
                <p class="text-gray-400 text-sm mb-4">
                    Full-stack development team for online learning platform serving 500K+ students globally.
                </p>
                
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-4 text-sm">
                        <span class="text-sky-accent"><i class="fas fa-users mr-1"></i> 18 Developers</span>
                        <span class="text-sky-accent"><i class="fas fa-clock mr-1"></i> 8 Months</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">EdTech</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Full-stack</span>
                    <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Contract</span>
                </div>
                
                <div class="flex items-center text-sky-accent text-sm font-medium hover:text-electric-blue transition-colors">
                    Read Case Study <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Client Logos -->
<section id="client-logos" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Trusted by <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Industry Leaders</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                We're proud to partner with innovative companies across various industries
            </p>
        </div>
        
        <!-- Logo Grid with Hover Effects -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="100">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">TechCorp</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="200">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">Innovate</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="300">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">CloudTech</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="400">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">DataSys</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="500">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">SecureNet</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="600">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">FinTech</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="700">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">HealthPlus</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="800">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">RetailMax</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="900">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">GovTech</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="1000">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">EduSmart</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="1100">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">MfgPro</div>
                </div>
            </div>
            
            <div class="client-logo-container" data-aos="zoom-in" data-aos-delay="1200">
                <div class="client-logo bg-navy-dark/50 border border-gray-700 rounded-xl p-6 flex items-center justify-center h-24 hover:border-electric-blue/50 transition-all duration-300 transform hover:scale-105 grayscale hover:grayscale-0 cursor-pointer">
                    <div class="text-gray-500 hover:text-white text-2xl font-bold transition-colors">TeleLink</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Testimonials -->
<section id="video-testimonials" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Video <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Testimonials</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Hear directly from our clients about their experience working with JP IT Staffing
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Video Testimonial 1 -->
            <div class="video-testimonial-card" data-aos="fade-up" data-aos-delay="100">
                <div class="relative bg-navy-dark/50 border border-gray-700 rounded-xl overflow-hidden group cursor-pointer" onclick="playVideo('video1')">
                    <div class="aspect-w-16 aspect-h-9 bg-gradient-to-br from-electric-blue/20 to-sky-accent/20 flex items-center justify-center h-48">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors"></div>
                        <div class="relative z-10">
                            <div class="w-16 h-16 bg-white/90 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-play text-electric-blue text-xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="text-white font-semibold mb-2">CEO, TechCorp Solutions</h4>
                        <p class="text-gray-400 text-sm">"JP IT Staffing delivered exceptional talent that transformed our development capabilities."</p>
                    </div>
                </div>
            </div>
            
            <!-- Video Testimonial 2 -->
            <div class="video-testimonial-card" data-aos="fade-up" data-aos-delay="200">
                <div class="relative bg-navy-dark/50 border border-gray-700 rounded-xl overflow-hidden group cursor-pointer" onclick="playVideo('video2')">
                    <div class="aspect-w-16 aspect-h-9 bg-gradient-to-br from-electric-blue/20 to-sky-accent/20 flex items-center justify-center h-48">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors"></div>
                        <div class="relative z-10">
                            <div class="w-16 h-16 bg-white/90 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-play text-electric-blue text-xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="text-white font-semibold mb-2">CTO, InnovateDigital</h4>
                        <p class="text-gray-400 text-sm">"The quality of candidates and speed of delivery exceeded our expectations."</p>
                    </div>
                </div>
            </div>
            
            <!-- Video Testimonial 3 -->
            <div class="video-testimonial-card" data-aos="fade-up" data-aos-delay="300">
                <div class="relative bg-navy-dark/50 border border-gray-700 rounded-xl overflow-hidden group cursor-pointer" onclick="playVideo('video3')">
                    <div class="aspect-w-16 aspect-h-9 bg-gradient-to-br from-electric-blue/20 to-sky-accent/20 flex items-center justify-center h-48">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-colors"></div>
                        <div class="relative z-10">
                            <div class="w-16 h-16 bg-white/90 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-play text-electric-blue text-xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 class="text-white font-semibold mb-2">VP Engineering, CloudTech Systems</h4>
                        <p class="text-gray-400 text-sm">"Their understanding of our technical requirements was impressive."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="testimonials-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Become Our Next <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Success Story</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Join hundreds of satisfied companies who have transformed their teams with JP IT Staffing
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-users mr-2"></i>
                    Start Your Success Story
                </a>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>
                    Talk to Our Team
                </a>
            </div>
            
            <!-- Quick Contact Info -->
            <div class="mt-12 flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8">
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-envelope text-sky-accent mr-3"></i>
                    <a href="mailto:<?php echo SITE_EMAIL; ?>" class="hover:text-white transition-colors">
                        <?php echo SITE_EMAIL; ?>
                    </a>
                </div>
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-phone text-sky-accent mr-3"></i>
                    <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="hover:text-white transition-colors">
                        <?php echo SITE_PHONE; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Case Study Modal -->
<div id="case-study-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-navy-dark border border-electric-blue/20 rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-navy-dark border-b border-gray-700 p-6 flex justify-between items-center">
            <h3 id="modal-case-title" class="text-2xl font-bold text-white"></h3>
            <button onclick="closeCaseStudyModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="modal-case-content" class="p-6">
            <!-- Case study content will be loaded here -->
        </div>
    </div>
</div>

<!-- Video Modal -->
<div id="video-modal" class="fixed inset-0 bg-black/90 z-50 hidden flex items-center justify-center p-4">
    <div class="relative max-w-4xl w-full">
        <button onclick="closeVideoModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-colors">
            <i class="fas fa-times text-2xl"></i>
        </button>
        <div class="aspect-w-16 aspect-h-9 bg-black rounded-lg overflow-hidden">
            <iframe id="video-frame" src="" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating Quotes Animation */
.floating-quotes i {
    animation: float 8s ease-in-out infinite;
}

.floating-quotes i:nth-child(2) {
    animation-delay: 1s;
}

.floating-quotes i:nth-child(3) {
    animation-delay: 2s;
}

.floating-quotes i:nth-child(4) {
    animation-delay: 3s;
}

.floating-quotes i:nth-child(5) {
    animation-delay: 4s;
}

/* Testimonial Card Hover Effects */
.testimonial-card {
    position: relative;
    overflow: hidden;
}

.testimonial-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
    transition: left 0.6s;
}

.testimonial-card:hover::before {
    left: 100%;
}

/* Case Study Card Effects */
.case-study-card {
    position: relative;
    overflow: hidden;
}

.case-study-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
    transition: left 0.6s;
}

.case-study-card:hover::before {
    left: 100%;
}

/* Client Logo Hover Effects */
.client-logo {
    transition: all 0.3s ease;
    position: relative;
}

.client-logo::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(56, 189, 248, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.client-logo:hover::before {
    width: 200px;
    height: 200px;
}

/* Video Testimonial Effects */
.video-testimonial-card .group:hover .bg-white\/90 {
    background-color: rgba(255, 255, 255, 1);
}

/* Modal Styles */
#case-study-modal,
#video-modal {
    backdrop-filter: blur(5px);
}

#case-study-modal .bg-navy-dark,
#video-modal .bg-black {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* Aspect Ratio for Videos */
.aspect-w-16 {
    position: relative;
    padding-bottom: calc(9 / 16 * 100%);
}

.aspect-h-9 {
    position: absolute;
    height: 100%;
    width: 100%;
    top: 0;
    left: 0;
}

/* Responsive Grid */
@media (max-width: 768px) {
    .lg\:grid-cols-3 {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .lg\:grid-cols-6 {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 480px) {
    .lg\:grid-cols-3,
    .lg\:grid-cols-6 {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
// Case Study Data
const caseStudyData = {
    healthcare: {
        title: 'Healthcare IT Transformation',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Regional Healthcare System - 15 facilities across 3 states</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The healthcare system needed to implement a unified EHR system across all facilities while maintaining 24/7 patient care. They required 45+ IT professionals with healthcare domain expertise, including EHR specialists, clinical informatics experts, and healthcare security professionals.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        JP IT Staffing provided a comprehensive staffing solution including:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>EHR implementation specialists with Epic and Cerner certifications</li>
                        <li>Clinical informatics consultants to bridge IT and clinical teams</li>
                        <li>Healthcare security experts ensuring HIPAA compliance</li>
                        <li>24/7 support staff for critical system maintenance</li>
                        <li>Project managers to coordinate the multi-site rollout</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">100%</div>
                            <div class="text-gray-300">On-time project completion</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">0%</div>
                            <div class="text-gray-300">Downtime during transition</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">45+</div>
                            <div class="text-gray-300">Professionals placed</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">6 mo</div>
                            <div class="text-gray-300">Project timeline</div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client Testimonial</h4>
                    <blockquote class="text-gray-300 italic border-l-4 border-sky-accent pl-4">
                        "JP IT Staffing understood the unique challenges of healthcare IT and delivered professionals who not only had the technical skills but also the healthcare domain knowledge we needed. Their expertise was crucial to our successful EHR implementation."
                    </blockquote>
                </div>
            </div>
        `
    },
    fintech: {
        title: 'FinTech Startup Scaling',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Fast-growing FinTech startup preparing for Series B funding</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The startup needed to rapidly scale their engineering team to launch new blockchain-based payment products and prepare for increased user demand. They required 25 specialized engineers with FinTech and blockchain experience within a tight 3-month timeline.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our team delivered a comprehensive scaling solution:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>Blockchain developers with smart contract expertise</li>
                        <li>Security specialists for financial transactions</li>
                        <li>Full-stack engineers for payment platform development</li>
                        <li>DevOps engineers for scalable infrastructure</li>
                        <li>QA engineers with financial systems testing experience</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">$50M</div>
                            <div class="text-gray-300">Series B funding secured</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">3 mo</div>
                            <div class="text-gray-300">Team built in record time</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">25</div>
                            <div class="text-gray-300">Engineers placed</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">100%</div>
                            <div class="text-gray-300">Retention rate after 1 year</div>
                        </div>
                    </div>
                </div>
            </div>
        `
    },
    ecommerce: {
        title: 'E-Commerce Platform Migration',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Major retail company with $1B+ annual revenue</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The company needed to migrate their legacy e-commerce platform to a modern cloud-based architecture to handle peak holiday traffic and improve customer experience. This required 30 specialized professionals across multiple disciplines.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        We provided a complete team augmentation solution:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>Cloud architects for AWS migration strategy</li>
                        <li>Backend engineers for API development</li>
                        <li>Frontend developers for modern UI/UX</li>
                        <li>Database specialists for performance optimization</li>
                        <li>Performance testing engineers for load testing</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">40%</div>
                            <div class="text-gray-300">Performance improvement</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">99.9%</div>
                            <div class="text-gray-300">Uptime during holidays</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">30%</div>
                            <div class="text-gray-300">Conversion rate increase</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">9 mo</div>
                            <div class="text-gray-300">Project completed</div>
                        </div>
                    </div>
                </div>
            </div>
        `
    },
    manufacturing: {
        title: 'Smart Factory Implementation',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Leading automotive manufacturer with 10+ facilities</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The manufacturer needed to implement Industry 4.0 technologies including IoT sensors, predictive maintenance, and real-time monitoring across their production facilities. This required specialized IoT and automation expertise.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our team provided Industry 4.0 specialists:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>IoT engineers for sensor network implementation</li>
                        <li>Data scientists for predictive analytics</li>
                        <li>Automation specialists for manufacturing systems</li>
                        <li>Cloud engineers for data platform</li>
                        <li>Security experts for industrial control systems</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">25%</div>
                            <div class="text-gray-300">Reduced downtime</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">35%</div>
                            <div class="text-gray-300">Production efficiency gain</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">20</div>
                            <div class="text-gray-300">Specialists placed</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">12 mo</div>
                            <div class="text-gray-300">Full implementation</div>
                        </div>
                    </div>
                </div>
            </div>
        `
    },
    government: {
        title: 'Government Cybersecurity',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Federal government agency - Critical infrastructure protection</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The agency needed to strengthen cybersecurity posture for critical infrastructure with professionals holding appropriate security clearances. This required specialized security expertise and strict compliance requirements.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        We provided cleared security professionals:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>Security architects with Top Secret clearance</li>
                        <li>Cybersecurity analysts for threat monitoring</li>
                        <li>Penetration testers for vulnerability assessment</li>
                        <li>Compliance specialists for federal regulations</li>
                        <li>Incident response experts for security operations</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">100%</div>
                            <div class="text-gray-300">Compliance achieved</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">0</div>
                            <div class="text-gray-300">Security incidents</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">15</div>
                            <div class="text-gray-300">Security professionals</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">18 mo</div>
                            <div class="text-gray-300">Project duration</div>
                        </div>
                    </div>
                </div>
            </div>
        `
    },
    edtech: {
        title: 'EdTech Platform Development',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Client</h4>
                    <p class="text-gray-300">Leading EdTech company serving 500K+ students globally</p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Challenge</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The company needed to rebuild their online learning platform to handle massive scale and improve user experience. They required a full-stack development team with EdTech domain expertise.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Solution</h4>
                    <p class="text-gray-300 leading-relaxed">
                        We provided a complete development team:
                    </p>
                    <ul class="text-gray-300 list-disc list-inside mt-2 space-y-1">
                        <li>Full-stack developers for platform rebuild</li>
                        <li>Mobile developers for iOS/Android apps</li>
                        <li>DevOps engineers for scalable infrastructure</li>
                        <li>UI/UX designers for educational interfaces</li>
                        <li>QA engineers for comprehensive testing</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Results</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">500K+</div>
                            <div class="text-gray-300">Active students</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">99.9%</div>
                            <div class="text-gray-300">Platform uptime</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">18</div>
                            <div class="text-gray-300">Developers placed</div>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <div class="text-3xl font-bold text-sky-accent mb-2">8 mo</div>
                            <div class="text-gray-300">Platform launched</div>
                        </div>
                    </div>
                </div>
            </div>
        `
    }
};

// Show Case Study Modal
function showCaseStudy(caseId) {
    const modal = document.getElementById('case-study-modal');
    const titleElement = document.getElementById('modal-case-title');
    const contentElement = document.getElementById('modal-case-content');
    
    const data = caseStudyData[caseId];
    if (data) {
        titleElement.textContent = data.title;
        contentElement.innerHTML = data.content;
        modal.classList.remove('hidden');
    }
}

// Close Case Study Modal
function closeCaseStudyModal() {
    document.getElementById('case-study-modal').classList.add('hidden');
}

// Play Video
function playVideo(videoId) {
    const modal = document.getElementById('video-modal');
    const iframe = document.getElementById('video-frame');
    
    // Mock video URLs - in real implementation, these would be actual video URLs
    const videoUrls = {
        video1: 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        video2: 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        video3: 'https://www.youtube.com/embed/dQw4w9WgXcQ'
    };
    
    iframe.src = videoUrls[videoId];
    modal.classList.remove('hidden');
}

// Close Video Modal
function closeVideoModal() {
    const modal = document.getElementById('video-modal');
    const iframe = document.getElementById('video-frame');
    
    iframe.src = '';
    modal.classList.add('hidden');
}

// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.stat-counter');
    const speed = 200;
    
    const countUp = (counter) => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const increment = target / speed;
        
        if (count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(() => countUp(counter), 10);
        } else {
            counter.innerText = target;
            // Add % for satisfaction counter
            if (target === 98) {
                counter.innerText += '%';
            } else if (target === 15) {
                counter.innerText += '+';
            } else if (target === 500) {
                counter.innerText += '+';
            } else if (target === 200) {
                counter.innerText += '+';
            }
        }
    };
    
    // Intersection Observer for counters
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                countUp(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
    
    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCaseStudyModal();
            closeVideoModal();
        }
    });
    
    // Close modals on background click
    document.getElementById('case-study-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCaseStudyModal();
        }
    });
    
    document.getElementById('video-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeVideoModal();
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
?>
