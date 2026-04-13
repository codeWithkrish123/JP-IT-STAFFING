<?php
// JP IT Staffing - Services Page
require_once __DIR__ . '/includes/header.php';

$page_title = 'Services';
$meta_description = 'JP IT Staffing offers comprehensive IT staffing solutions including contract staffing, permanent placement, executive search, project-based hiring, remote talent solutions, and staff augmentation.';
$meta_keywords = 'IT staffing services, contract staffing, permanent placement, executive search, project-based hiring, remote talent, staff augmentation';
?>

<!-- Hero Section with Animated Background -->
<section id="services-hero" class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
    <!-- Animated Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/services-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Animated Particles/Mesh Background -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="mesh-gradient"></div>
        </div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Our <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Services</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Comprehensive IT staffing solutions tailored to meet your unique business needs
            </p>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-64 h-64 bg-electric-blue/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 bg-sky-accent/10 rounded-full blur-3xl animate-float-delayed"></div>
    <div class="absolute top-1/2 left-1/4 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl animate-float-delayed-2"></div>
</section>

<!-- Service Overview -->
<section id="services-overview" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Tailored <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Solutions</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                From contract staffing to executive search, we provide comprehensive solutions to meet all your IT staffing needs
            </p>
        </div>
        
        <!-- Service Accordion -->
        <div class="max-w-4xl mx-auto space-y-4">
            <!-- IT Contract Staffing -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-handshake text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">IT Contract Staffing</h3>
                            <p class="text-gray-400 text-sm">Flexible contract solutions for short-term and long-term projects</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Our contract staffing solutions provide the flexibility your business needs to scale up or down based on project requirements. Whether you need short-term coverage or long-term contract professionals, we have the talent pool to meet your needs.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Key Features</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Quick deployment (24-48 hours)</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Flexible contract terms</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Pre-vetted professionals</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Competitive rates</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Ideal For</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Project-based work</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Seasonal demand spikes</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Specialized skill requirements</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Budget flexibility</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">3-24 months</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">All technologies</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=contract" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Get Started
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Permanent Placement -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-tie text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Permanent Placement</h3>
                            <p class="text-gray-400 text-sm">Find long-term team members who align with your culture</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Our permanent placement service focuses on finding candidates who not only have the right skills but also fit your company culture and long-term vision. We take a comprehensive approach to ensure lasting matches.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Our Process</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Deep needs analysis</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Cultural fit assessment</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Multi-stage interviews</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Background verification</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Guarantee</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-shield-alt text-green-400 mr-2"></i>90-day replacement guarantee</li>
                                    <li><i class="fas fa-shield-alt text-green-400 mr-2"></i>Post-placement support</li>
                                    <li><i class="fas fa-shield-alt text-green-400 mr-2"></i>Onboarding assistance</li>
                                    <li><i class="fas fa-shield-alt text-green-400 mr-2"></i>Performance follow-up</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Direct hire</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">90-day guarantee</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=permanent" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Executive Search -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-crown text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Executive Search</h3>
                            <p class="text-gray-400 text-sm">Identify and recruit top-level executive talent</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Our executive search service specializes in identifying, assessing, and recruiting C-suite and senior-level executives. We understand the critical importance of leadership positions and take a discreet, thorough approach.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Target Roles</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>CTO / CIO</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>VP of Engineering</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Director of Technology</li>
                                    <li><i class="fas fa-arrow-right text-sky-accent mr-2"></i>Head of Product</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Our Approach</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-search text-green-400 mr-2"></i>Confidential search process</li>
                                    <li><i class="fas fa-search text-green-400 mr-2"></i>Market mapping</li>
                                    <li><i class="fas fa-search text-green-400 mr-2"></i>Direct sourcing</li>
                                    <li><i class="fas fa-search text-green-400 mr-2"></i>Thorough assessment</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">C-level</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Confidential</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=executive" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Start Search
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project-Based Hiring -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="400">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-project-diagram text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Project-Based Hiring</h3>
                            <p class="text-gray-400 text-sm">Dedicated teams for specific projects with clear deliverables</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Our project-based hiring service provides dedicated teams for specific initiatives with defined timelines and deliverables. Perfect for companies that need focused expertise without long-term commitments.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Project Types</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Software development</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>System implementation</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Data migration</li>
                                    <li><i class="fas fa-check text-green-400 mr-2"></i>Cloud transformation</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Deliverables</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-tasks text-green-400 mr-2"></i>Clear project scope</li>
                                    <li><i class="fas fa-tasks text-green-400 mr-2"></i>Defined milestones</li>
                                    <li><i class="fas fa-tasks text-green-400 mr-2"></i>Regular progress reports</li>
                                    <li><i class="fas fa-tasks text-green-400 mr-2"></i>Quality assurance</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Fixed scope</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Team-based</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=project" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Discuss Project
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Remote Talent Solutions -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="500">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-laptop-house text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Remote Talent Solutions</h3>
                            <p class="text-gray-400 text-sm">Access to global talent pool with remote work expertise</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Tap into our global network of remote IT professionals who are experienced in distributed work environments. We help you build high-performing remote teams that deliver results regardless of location.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Remote Expertise</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-globe text-green-400 mr-2"></i>Global talent access</li>
                                    <li><i class="fas fa-globe text-green-400 mr-2"></i>Time zone management</li>
                                    <li><i class="fas fa-globe text-green-400 mr-2"></i>Collaboration tools</li>
                                    <li><i class="fas fa-globe text-green-400 mr-2"></i>Cultural training</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Benefits</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-dollar-sign text-green-400 mr-2"></i>Cost efficiency</li>
                                    <li><i class="fas fa-dollar-sign text-green-400 mr-2"></i>24/7 coverage</li>
                                    <li><i class="fas fa-dollar-sign text-green-400 mr-2"></i>Diverse perspectives</li>
                                    <li><i class="fas fa-dollar-sign text-green-400 mr-2"></i>Scalability</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Global</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Flexible</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=remote" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Explore Remote
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Staff Augmentation -->
            <div class="service-accordion-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="600">
                <button class="accordion-header w-full px-8 py-6 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleAccordion(this)">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-electric-blue/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users-cog text-sky-accent text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Staff Augmentation</h3>
                            <p class="text-gray-400 text-sm">Quickly scale your team with skilled professionals</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="accordion-content hidden px-8 pb-6">
                    <div class="pt-4 border-t border-gray-700">
                        <p class="text-gray-300 mb-6 leading-relaxed">
                            Our staff augmentation service helps you quickly scale your team with pre-vetted IT professionals who can integrate seamlessly with your existing processes and culture. Perfect for handling workload spikes or specialized projects.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Integration</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-users text-green-400 mr-2"></i>Seamless onboarding</li>
                                    <li><i class="fas fa-users text-green-400 mr-2"></i>Cultural alignment</li>
                                    <li><i class="fas fa-users text-green-400 mr-2"></i>Process adaptation</li>
                                    <li><i class="fas fa-users text-green-400 mr-2"></i>Team collaboration</li>
                                </ul>
                            </div>
                            <div class="bg-navy-dark/50 rounded-lg p-4">
                                <h4 class="text-sky-accent font-semibold mb-2">Flexibility</h4>
                                <ul class="text-gray-300 text-sm space-y-2">
                                    <li><i class="fas fa-sync text-green-400 mr-2"></i>Rapid scaling</li>
                                    <li><i class="fas fa-sync text-green-400 mr-2"></i>Skills on demand</li>
                                    <li><i class="fas fa-sync text-green-400 mr-2"></i>Easy adjustments</li>
                                    <li><i class="fas fa-sync text-green-400 mr-2"></i>Cost control</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex space-x-4">
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">On-demand</span>
                                <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded-full text-sky-accent text-sm">Scalable</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/contact.php?service=augmentation" class="bg-electric-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Scale Team
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                How It <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Works</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Our simple 4-step process ensures you get the right talent quickly and efficiently
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            <!-- Step 1 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto">
                        <span class="text-2xl font-bold text-white">1</span>
                    </div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-transparent to-electric-blue/50 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Discovery</h3>
                <p class="text-gray-400">We understand your requirements, culture, and specific needs through detailed consultation.</p>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto">
                        <span class="text-2xl font-bold text-white">2</span>
                    </div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-electric-blue/50 to-sky-accent/50 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Sourcing</h3>
                <p class="text-gray-400">Our expert recruiters tap into our extensive network to find qualified candidates.</p>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto">
                        <span class="text-2xl font-bold text-white">3</span>
                    </div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-1 bg-gradient-to-r from-sky-accent/50 to-electric-blue/50 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Screening</h3>
                <p class="text-gray-400">Thorough evaluation including technical assessments, interviews, and background checks.</p>
            </div>
            
            <!-- Step 4 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto">
                        <span class="text-2xl font-bold text-white">4</span>
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Placement</h3>
                <p class="text-gray-400">We present top candidates and support you through the hiring and onboarding process.</p>
            </div>
        </div>
        
        <!-- Timeline Animation -->
        <div class="mt-12 text-center" data-aos="fade-up">
            <div class="inline-flex items-center space-x-4 text-gray-400">
                <i class="fas fa-clock text-sky-accent"></i>
                <span>Average timeline: 2-4 weeks from initial consultation to placement</span>
            </div>
        </div>
    </div>
</section>

<!-- Technology Specializations -->
<section id="technologies" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Technology <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Expertise</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                We specialize in recruiting talent across all major technologies and platforms
            </p>
        </div>
        
        <!-- Technology Tag Cloud -->
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-wrap justify-center gap-4">
                <div class="tech-tag bg-gradient-to-r from-electric-blue/20 to-sky-accent/20 border border-electric-blue/30 px-6 py-3 rounded-full text-white hover:bg-electric-blue/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="100">
                    <i class="fab fa-aws mr-2"></i> AWS
                </div>
                <div class="tech-tag bg-gradient-to-r from-blue-600/20 to-blue-400/20 border border-blue-500/30 px-6 py-3 rounded-full text-white hover:bg-blue-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="200">
                    <i class="fab fa-microsoft mr-2"></i> Azure
                </div>
                <div class="tech-tag bg-gradient-to-r from-cyan-600/20 to-cyan-400/20 border border-cyan-500/30 px-6 py-3 rounded-full text-white hover:bg-cyan-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="300">
                    <i class="fab fa-react mr-2"></i> React
                </div>
                <div class="tech-tag bg-gradient-to-r from-yellow-600/20 to-yellow-400/20 border border-yellow-500/30 px-6 py-3 rounded-full text-white hover:bg-yellow-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="400">
                    <i class="fab fa-python mr-2"></i> Python
                </div>
                <div class="tech-tag bg-gradient-to-r from-red-600/20 to-red-400/20 border border-red-500/30 px-6 py-3 rounded-full text-white hover:bg-red-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="500">
                    <i class="fab fa-java mr-2"></i> Java
                </div>
                <div class="tech-tag bg-gradient-to-r from-purple-600/20 to-purple-400/20 border border-purple-500/30 px-6 py-3 rounded-full text-white hover:bg-purple-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="600">
                    <i class="fab fa-node-js mr-2"></i> Node.js
                </div>
                <div class="tech-tag bg-gradient-to-r from-green-600/20 to-green-400/20 border border-green-500/30 px-6 py-3 rounded-full text-white hover:bg-green-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="700">
                    <i class="fab fa-docker mr-2"></i> Docker
                </div>
                <div class="tech-tag bg-gradient-to-r from-blue-600/20 to-blue-400/20 border border-blue-500/30 px-6 py-3 rounded-full text-white hover:bg-blue-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="800">
                    <i class="fas fa-database mr-2"></i> SQL
                </div>
                <div class="tech-tag bg-gradient-to-r from-orange-600/20 to-orange-400/20 border border-orange-500/30 px-6 py-3 rounded-full text-white hover:bg-orange-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="900">
                    <i class="fab fa-devops mr-2"></i> DevOps
                </div>
                <div class="tech-tag bg-gradient-to-r from-indigo-600/20 to-indigo-400/20 border border-indigo-500/30 px-6 py-3 rounded-full text-white hover:bg-indigo-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1000">
                    <i class="fas fa-brain mr-2"></i> AI/ML
                </div>
                <div class="tech-tag bg-gradient-to-r from-pink-600/20 to-pink-400/20 border border-pink-500/30 px-6 py-3 rounded-full text-white hover:bg-pink-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1100">
                    <i class="fas fa-mobile-alt mr-2"></i> Mobile
                </div>
                <div class="tech-tag bg-gradient-to-r from-teal-600/20 to-teal-400/20 border border-teal-500/30 px-6 py-3 rounded-full text-white hover:bg-teal-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1200">
                    <i class="fas fa-shield-alt mr-2"></i> Cybersecurity
                </div>
                <div class="tech-tag bg-gradient-to-r from-gray-600/20 to-gray-400/20 border border-gray-500/30 px-6 py-3 rounded-full text-white hover:bg-gray-600/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1300">
                    <i class="fab fa-linux mr-2"></i> Linux
                </div>
                <div class="tech-tag bg-gradient-to-r from-blue-700/20 to-blue-500/20 border border-blue-600/30 px-6 py-3 rounded-full text-white hover:bg-blue-700/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1400">
                    <i class="fas fa-network-wired mr-2"></i> Networking
                </div>
                <div class="tech-tag bg-gradient-to-r from-green-700/20 to-green-500/20 border border-green-600/30 px-6 py-3 rounded-full text-white hover:bg-green-700/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1500">
                    <i class="fas fa-cloud mr-2"></i> Cloud
                </div>
                <div class="tech-tag bg-gradient-to-r from-purple-700/20 to-purple-500/20 border border-purple-600/30 px-6 py-3 rounded-full text-white hover:bg-purple-700/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1600">
                    <i class="fab fa-angular mr-2"></i> Angular
                </div>
                <div class="tech-tag bg-gradient-to-r from-red-700/20 to-red-500/20 border border-red-600/30 px-6 py-3 rounded-full text-white hover:bg-red-700/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1700">
                    <i class="fab fa-git-alt mr-2"></i> Git
                </div>
                <div class="tech-tag bg-gradient-to-r from-yellow-700/20 to-yellow-500/20 border border-yellow-600/30 px-6 py-3 rounded-full text-white hover:bg-yellow-700/30 transition-all duration-300 transform hover:scale-110 cursor-pointer" data-aos="zoom-in" data-aos-delay="1800">
                    <i class="fas fa-chart-line mr-2"></i> Data Science
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hiring Models Comparison -->
<section id="hiring-models" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Hiring Models <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Comparison</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Choose the right hiring model for your specific needs
            </p>
        </div>
        
        <!-- Comparison Table -->
        <div class="max-w-6xl mx-auto overflow-x-auto">
            <table class="w-full bg-navy-dark/50 border border-gray-700 rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-gradient-to-r from-electric-blue/20 to-sky-accent/20">
                        <th class="px-6 py-4 text-left text-white font-semibold">Feature</th>
                        <th class="px-6 py-4 text-center text-white font-semibold">Contract</th>
                        <th class="px-6 py-4 text-center text-white font-semibold">Contract-to-Hire</th>
                        <th class="px-6 py-4 text-center text-white font-semibold">Direct Hire</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Duration</td>
                        <td class="px-6 py-4 text-center text-gray-300">3-24 months</td>
                        <td class="px-6 py-4 text-center text-gray-300">6-12 months</td>
                        <td class="px-6 py-4 text-center text-gray-300">Permanent</td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Flexibility</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-yellow-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Cost Control</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-yellow-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Try Before Hire</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Long-term Commitment</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-yellow-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-400 text-xl"></i></td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Cultural Integration</td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-gray-500 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-yellow-400 text-xl"></i></td>
                        <td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-400 text-xl"></i></td>
                    </tr>
                    <tr class="border-t border-gray-700 hover:bg-electric-blue/5 transition-colors">
                        <td class="px-6 py-4 text-gray-300">Ideal For</td>
                        <td class="px-6 py-4 text-center text-gray-300 text-sm">Projects, Seasonal needs</td>
                        <td class="px-6 py-4 text-center text-gray-300 text-sm">Uncertain long-term needs</td>
                        <td class="px-6 py-4 text-center text-gray-300 text-sm">Core team positions</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="mt-8 text-center" data-aos="fade-up">
            <p class="text-gray-400 mb-4">Not sure which model is right for you?</p>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="inline-flex items-center bg-electric-blue hover:bg-blue-700 text-white px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl hover:shadow-electric-blue/50">
                Get Expert Advice
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Frequently Asked <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Questions</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Everything you need to know about our IT staffing services
            </p>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-4">
            <!-- FAQ Items -->
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">How quickly can you provide candidates?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        For contract positions, we can typically provide qualified candidates within 24-48 hours. For permanent placements, the process usually takes 2-4 weeks depending on the complexity of the role and your specific requirements.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">What is your replacement guarantee?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        We offer a 90-day replacement guarantee for all permanent placements. If a candidate leaves or is terminated within 90 days, we will find a replacement at no additional cost. Contract positions have different terms based on the specific agreement.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">How do you screen and vet candidates?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        Our comprehensive screening process includes technical assessments, multiple interviews, reference checks, background verification, and cultural fit evaluation. We also conduct skill-specific testing for technical roles to ensure candidates meet your requirements.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="400">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">What industries do you specialize in?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        We work across all major industries including Healthcare IT, Financial Services, Retail & E-Commerce, Government & Defense, Manufacturing, Telecommunications, Education Technology, and Cybersecurity. Our recruiters have domain expertise in each sector.
                    </p>
                </div>
            </div>
            
            <div class="faq-item bg-gradient-to-r from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="500">
                <button class="faq-header w-full px-6 py-4 text-left flex items-center justify-between hover:bg-electric-blue/10 transition-colors" onclick="toggleFAQ(this)">
                    <h3 class="text-lg font-semibold text-white">Do you offer remote staffing solutions?</h3>
                    <i class="fas fa-plus text-sky-accent transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-4">
                    <p class="text-gray-300">
                        Yes, we specialize in remote staffing solutions and have a global network of experienced remote professionals. We help companies build distributed teams and provide support for remote onboarding, collaboration tools setup, and time zone management.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="services-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Find Your <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Perfect Match</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Let's discuss your staffing needs and find the right solution for your business
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-phone mr-2"></i>
                    Schedule Consultation
                </a>
                <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', SITE_PHONE); ?>" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone-alt mr-2"></i>
                    Call Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Animated Mesh Background */
.mesh-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, 
        rgba(30, 64, 175, 0.1) 0%, 
        rgba(56, 189, 248, 0.1) 25%, 
        rgba(147, 51, 234, 0.1) 50%, 
        rgba(30, 64, 175, 0.1) 75%, 
        rgba(56, 189, 248, 0.1) 100%);
    background-size: 400% 400%;
    animation: meshGradient 15s ease infinite;
}

@keyframes meshGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Accordion Styles */
.accordion-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out, padding 0.3s ease-out;
}

.accordion-content.show {
    max-height: 1000px;
    transition: max-height 0.5s ease-in, padding 0.3s ease-in;
}

.accordion-header.active i {
    transform: rotate(180deg);
}

/* FAQ Styles */
.faq-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out, padding 0.3s ease-out;
}

.faq-content.show {
    max-height: 500px;
    transition: max-height 0.5s ease-in, padding 0.3s ease-in;
}

.faq-header.active i {
    transform: rotate(45deg);
}

/* Tech Tag Hover Effects */
.tech-tag {
    position: relative;
    overflow: hidden;
}

.tech-tag::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.tech-tag:hover::before {
    width: 300px;
    height: 300px;
}

/* Table Responsive */
@media (max-width: 768px) {
    .overflow-x-auto {
        -webkit-overflow-scrolling: touch;
    }
    
    table {
        font-size: 14px;
    }
    
    th, td {
        padding: 8px;
    }
}
</style>

<script>
// Service Accordion
function toggleAccordion(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    const allAccordions = document.querySelectorAll('.accordion-content');
    const allIcons = document.querySelectorAll('.accordion-header i');
    
    // Close all other accordions
    allAccordions.forEach(item => {
        if (item !== content && item.classList.contains('show')) {
            item.classList.remove('show');
            item.previousElementSibling.classList.remove('active');
        }
    });
    
    // Toggle current accordion
    content.classList.toggle('show');
    button.classList.toggle('active');
}

// FAQ Accordion
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    const allFAQs = document.querySelectorAll('.faq-content');
    const allIcons = document.querySelectorAll('.faq-header i');
    
    // Close all other FAQs
    allFAQs.forEach(item => {
        if (item !== content && item.classList.contains('show')) {
            item.classList.remove('show');
            item.previousElementSibling.classList.remove('active');
        }
    });
    
    // Toggle current FAQ
    content.classList.toggle('show');
    button.classList.toggle('active');
}

// Tech Tag Animation
document.addEventListener('DOMContentLoaded', function() {
    const techTags = document.querySelectorAll('.tech-tag');
    
    techTags.forEach((tag, index) => {
        tag.style.animationDelay = `${index * 0.1}s`;
        
        tag.addEventListener('click', function() {
            // Create ripple effect
            const ripple = document.createElement('span');
            ripple.classList.add('absolute', 'bg-white', 'opacity-30', 'rounded-full', 'animate-ping');
            ripple.style.width = '20px';
            ripple.style.height = '20px';
            ripple.style.left = '50%';
            ripple.style.top = '50%';
            ripple.style.transform = 'translate(-50%, -50%)';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Animate comparison table on scroll
    const tableRows = document.querySelectorAll('tbody tr');
    
    const tableObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(0)';
                }, index * 100);
            }
        });
    }, {
        threshold: 0.1
    });
    
    tableRows.forEach(row => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        tableObserver.observe(row);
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
<?php require_once __DIR__ . '/includes/footer.php'; ?>
