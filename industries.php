<?php
// JP IT Staffing - Industries Page
require_once __DIR__ . '/includes/header.php';

$page_title = 'Industries We Serve';
$meta_description = 'JP IT Staffing serves diverse industries including Healthcare IT, Financial Services, Retail & E-Commerce, Government & Defense, Manufacturing, Telecommunications, Education Technology, and Cybersecurity.';
$meta_keywords = 'IT staffing industries, healthcare IT staffing, financial services recruitment, retail tech staffing, government IT, manufacturing IT, telecom staffing, edtech recruitment, cybersecurity staffing';
?>

<!-- Hero Section with Animated Background -->
<section id="industries-hero" class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
    <!-- Animated Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-electric-blue/20 to-sky-accent/20 z-0"></div>
    <div class="absolute inset-0 bg-[url('<?php echo SITE_URL; ?>/assets/images/industries-hero-bg.jpg')] bg-cover bg-center opacity-10 z-0"></div>
    
    <!-- Floating Industry Icons -->
    <div class="absolute inset-0 z-0">
        <div class="floating-industry-icons">
            <i class="fas fa-heartbeat absolute top-20 left-10 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-university absolute top-40 right-20 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-shopping-cart absolute bottom-30 left-1/4 text-purple-500/20 text-7xl animate-float-delayed-2"></i>
            <i class="fas fa-landmark absolute bottom-20 right-1/3 text-electric-blue/20 text-6xl animate-float"></i>
            <i class="fas fa-industry absolute top-1/2 left-10 text-sky-accent/20 text-5xl animate-float-delayed"></i>
            <i class="fas fa-satellite absolute top-1/3 right-1/4 text-purple-500/20 text-6xl animate-float-delayed-2"></i>
            <i class="fas fa-graduation-cap absolute bottom-40 left-1/3 text-electric-blue/20 text-5xl animate-float"></i>
            <i class="fas fa-shield-alt absolute top-60 right-10 text-sky-accent/20 text-7xl animate-float-delayed"></i>
        </div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Industries We <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Serve</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Specialized IT staffing solutions tailored to the unique needs of diverse industries
            </p>
        </div>
    </div>
</section>

<!-- Industries Overview -->
<section id="industries-overview" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Industry <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Expertise</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                We understand the unique challenges and requirements of each industry we serve
            </p>
        </div>
        
        <!-- Industry Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <!-- Healthcare IT -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="100"
                 onclick="showIndustryDetails('healthcare')">
                
                <!-- Card Background Pattern -->
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-heartbeat text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Healthcare IT
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Electronic health records, telemedicine platforms, medical device software, and healthcare analytics solutions.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">HIPAA</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">EHR</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Telehealth</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Financial Services -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="200"
                 onclick="showIndustryDetails('financial')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-university text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Financial Services
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Banking systems, trading platforms, fintech applications, risk management, and regulatory compliance solutions.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">FinTech</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Banking</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Compliance</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Retail & E-Commerce -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="300"
                 onclick="showIndustryDetails('retail')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shopping-cart text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Retail & E-Commerce
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        E-commerce platforms, inventory management, POS systems, customer analytics, and omnichannel solutions.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">E-Commerce</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">POS</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Analytics</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Government & Defense -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="400"
                 onclick="showIndustryDetails('government')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-landmark text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Government & Defense
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Defense systems, cybersecurity infrastructure, public sector applications, and secure communication platforms.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Defense</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Public Sector</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Security</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Manufacturing -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="500"
                 onclick="showIndustryDetails('manufacturing')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-industry text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Manufacturing
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Industrial IoT, automation systems, supply chain management, quality control, and smart factory solutions.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">IoT</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Automation</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">SCM</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Telecommunications -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="600"
                 onclick="showIndustryDetails('telecom')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-satellite text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Telecommunications
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Network infrastructure, 5G deployment, communication platforms, and telecom management systems.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">5G</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Network</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">OSS/BSS</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Education Technology -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="700"
                 onclick="showIndustryDetails('edtech')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Education Technology
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Learning management systems, educational apps, virtual classrooms, and student information systems.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">EdTech</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">LMS</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">e-Learning</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
            
            <!-- Cybersecurity -->
            <div class="industry-card group relative bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-6 hover:border-electric-blue/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl hover:shadow-electric-blue/20 cursor-pointer" 
                 data-aos="fade-up" data-aos-delay="800"
                 onclick="showIndustryDetails('cybersecurity')">
                
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-electric-blue rounded-full -mr-16 -mt-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-sky-accent rounded-full -ml-12 -mb-12"></div>
                </div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-gradient-to-br from-electric-blue to-sky-accent rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-white mb-3 group-hover:text-sky-accent transition-colors">
                        Cybersecurity
                    </h3>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Threat detection, security analytics, compliance frameworks, and enterprise security solutions.
                    </p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Security</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">Compliance</span>
                        <span class="px-2 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-xs">SIEM</span>
                    </div>
                    
                    <div class="flex items-center text-sky-accent text-sm font-medium group-hover:text-electric-blue transition-colors">
                        Learn More <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Industry Details Modal -->
<div id="industry-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-navy-dark border border-electric-blue/20 rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-navy-dark border-b border-gray-700 p-6 flex justify-between items-center">
            <h3 id="modal-industry-title" class="text-2xl font-bold text-white"></h3>
            <button onclick="closeIndustryModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="modal-industry-content" class="p-6">
            <!-- Industry details will be loaded here -->
        </div>
    </div>
</div>

<!-- Our Approach -->
<section id="our-approach" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Our <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Approach</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Industry-specific strategies that deliver exceptional results
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Deep Industry Knowledge -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-brain text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Deep Industry Knowledge</h3>
                <p class="text-gray-400">
                    Our recruiters specialize in specific industries, understanding the unique challenges, regulations, and technology requirements of each sector.
                </p>
            </div>
            
            <!-- Specialized Talent Pool -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Specialized Talent Pool</h3>
                <p class="text-gray-400">
                    We maintain industry-specific talent networks with professionals who have proven experience and domain expertise in your sector.
                </p>
            </div>
            
            <!-- Compliance & Security -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-gradient-to-br from-electric-blue to-sky-accent rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-4">Compliance & Security</h3>
                <p class="text-gray-400">
                    We understand industry-specific compliance requirements and security protocols, ensuring candidates meet all necessary standards.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Success Metrics -->
<section id="success-metrics" class="py-20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Proven <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Success</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Our track record speaks for itself across all industries we serve
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="metric-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-8">
                    <div class="text-4xl md:text-5xl font-bold text-sky-accent mb-4">500+</div>
                    <div class="text-white font-semibold mb-2">Industry Placements</div>
                    <div class="text-gray-400 text-sm">Across all sectors</div>
                </div>
            </div>
            
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="metric-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-8">
                    <div class="text-4xl md:text-5xl font-bold text-sky-accent mb-4">50+</div>
                    <div class="text-white font-semibold mb-2">Industry Partners</div>
                    <div class="text-gray-400 text-sm">Long-term relationships</div>
                </div>
            </div>
            
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="metric-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-8">
                    <div class="text-4xl md:text-5xl font-bold text-sky-accent mb-4">95%</div>
                    <div class="text-white font-semibold mb-2">Retention Rate</div>
                    <div class="text-gray-400 text-sm">12-month retention</div>
                </div>
            </div>
            
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="metric-card bg-gradient-to-br from-navy-dark to-blue-900/20 border border-electric-blue/20 rounded-xl p-8">
                    <div class="text-4xl md:text-5xl font-bold text-sky-accent mb-4">2-3</div>
                    <div class="text-white font-semibold mb-2">Weeks Average</div>
                    <div class="text-gray-400 text-sm">Time to fill</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Stack by Industry -->
<section id="tech-stack" class="py-20 bg-gradient-to-r from-blue-900/20 to-purple-900/20 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Technology <span class="bg-gradient-to-r from-electric-blue via-sky-accent to-violet-accent bg-clip-text text-transparent">Expertise</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Cutting-edge technologies we specialize in across different industries
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <!-- Healthcare Technologies -->
            <div class="tech-category" data-aos="fade-right">
                <h3 class="text-2xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-heartbeat text-sky-accent mr-3"></i>
                    Healthcare Technologies
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">EHR Systems</div>
                        <div class="text-gray-400 text-sm">Epic, Cerner, Allscripts</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Imaging</div>
                        <div class="text-gray-400 text-sm">PACS, DICOM, HL7</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Telemedicine</div>
                        <div class="text-gray-400 text-sm">Zoom, Teladoc, Amwell</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Analytics</div>
                        <div class="text-gray-400 text-sm">Tableau, Power BI, Qlik</div>
                    </div>
                </div>
            </div>
            
            <!-- Financial Technologies -->
            <div class="tech-category" data-aos="fade-left">
                <h3 class="text-2xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-university text-sky-accent mr-3"></i>
                    Financial Technologies
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Banking</div>
                        <div class="text-gray-400 text-sm">FIS, Fiserv, Temenos</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Trading</div>
                        <div class="text-gray-400 text-sm">Bloomberg, Reuters, FIX</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Blockchain</div>
                        <div class="text-gray-400 text-sm">Ethereum, Hyperledger</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Risk Mgmt</div>
                        <div class="text-gray-400 text-sm">SAS, R, Python</div>
                    </div>
                </div>
            </div>
            
            <!-- Retail Technologies -->
            <div class="tech-category" data-aos="fade-right">
                <h3 class="text-2xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-shopping-cart text-sky-accent mr-3"></i>
                    Retail Technologies
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">E-Commerce</div>
                        <div class="text-gray-400 text-sm">Shopify, Magento, WooCommerce</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">POS Systems</div>
                        <div class="text-gray-400 text-sm">Square, Toast, Revel</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">Inventory</div>
                        <div class="text-gray-400 text-sm">NetSuite, SAP, Oracle</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">CRM</div>
                        <div class="text-gray-400 text-sm">Salesforce, HubSpot, Zoho</div>
                    </div>
                </div>
            </div>
            
            <!-- Manufacturing Technologies -->
            <div class="tech-category" data-aos="fade-left">
                <h3 class="text-2xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-industry text-sky-accent mr-3"></i>
                    Manufacturing Technologies
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">IoT Platforms</div>
                        <div class="text-gray-400 text-sm">AWS IoT, Azure IoT</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">MES</div>
                        <div class="text-gray-400 text-sm">Siemens, GE, Rockwell</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">SCM</div>
                        <div class="text-gray-400 text-sm">SAP SCM, JDA, Kinaxis</div>
                    </div>
                    <div class="bg-navy-dark/50 border border-gray-700 rounded-lg p-4">
                        <div class="text-sky-accent font-medium mb-2">PLM</div>
                        <div class="text-gray-400 text-sm">PTC, Siemens, Dassault</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="industries-cta" class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-electric-blue via-sky-accent to-purple-600 opacity-10"></div>
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Transform Your <span class="bg-gradient-to-r from-sky-accent to-purple-400 bg-clip-text text-transparent">Industry</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Let's discuss how our industry-specific expertise can help you find the right IT talent
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="bg-white hover:bg-gray-100 text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-users mr-2"></i>
                    Find Industry Talent
                </a>
                <a href="<?php echo SITE_URL; ?>/jobs.php" class="border-2 border-white text-white hover:bg-white hover:text-navy-dark px-8 py-4 rounded-lg text-lg font-semibold transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-briefcase mr-2"></i>
                    Explore Jobs by Industry
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<style>
/* Floating Industry Icons Animation */
.floating-industry-icons i {
    animation: float 8s ease-in-out infinite;
}

.floating-industry-icons i:nth-child(2) {
    animation-delay: 1s;
}

.floating-industry-icons i:nth-child(3) {
    animation-delay: 2s;
}

.floating-industry-icons i:nth-child(4) {
    animation-delay: 3s;
}

.floating-industry-icons i:nth-child(5) {
    animation-delay: 4s;
}

.floating-industry-icons i:nth-child(6) {
    animation-delay: 5s;
}

.floating-industry-icons i:nth-child(7) {
    animation-delay: 6s;
}

.floating-industry-icons i:nth-child(8) {
    animation-delay: 7s;
}

/* Industry Card Hover Effects */
.industry-card {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.industry-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
    transition: left 0.6s;
}

.industry-card:hover::before {
    left: 100%;
}

/* Metric Card Animation */
.metric-card {
    transition: all 0.3s ease;
}

.metric-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(56, 189, 248, 0.2);
}

/* Tech Category Cards */
.tech-category .bg-navy-dark\/50 {
    transition: all 0.3s ease;
}

.tech-category .bg-navy-dark\/50:hover {
    border-color: #38BDF8;
    transform: translateY(-2px);
}

/* Modal Styles */
#industry-modal {
    backdrop-filter: blur(5px);
}

#industry-modal .bg-navy-dark {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* Responsive Grid */
@media (max-width: 1024px) {
    .xl\:grid-cols-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .xl\:grid-cols-4,
    .lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Industry Details Data
const industryData = {
    healthcare: {
        title: 'Healthcare IT',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Healthcare IT is one of the fastest-growing sectors, driven by digital transformation, regulatory requirements, and the need for improved patient care. We specialize in connecting healthcare organizations with IT professionals who understand the unique challenges of this highly regulated industry.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Electronic Health Records (EHR)</h5>
                            <p class="text-gray-400 text-sm">Implementation, customization, and support of EHR systems like Epic, Cerner, and Allscripts.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Telemedicine Platforms</h5>
                            <p class="text-gray-400 text-sm">Development and maintenance of virtual care platforms and remote monitoring systems.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Healthcare Analytics</h5>
                            <p class="text-gray-400 text-sm">Data analytics solutions for population health, predictive modeling, and clinical decision support.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Medical Device Software</h5>
                            <p class="text-gray-400 text-sm">Software development for medical devices, IoT health monitoring, and wellness applications.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Compliance & Security</h4>
                    <p class="text-gray-300 leading-relaxed">
                        All our healthcare IT professionals are thoroughly vetted for their understanding of HIPAA, HITECH, and other healthcare regulations. We ensure candidates have experience with healthcare data security, privacy protocols, and compliance frameworks.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">EHR Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Healthcare Data Analysts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Telehealth Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Healthcare Security Experts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Clinical Informatics Specialists</span>
                    </div>
                </div>
            </div>
        `
    },
    financial: {
        title: 'Financial Services',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The financial services industry relies heavily on technology for operations, security, and innovation. We connect banks, investment firms, insurance companies, and fintech startups with IT professionals who understand the complex regulatory landscape and security requirements of the financial sector.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Banking Systems</h5>
                            <p class="text-gray-400 text-sm">Core banking platforms, payment processing, and digital banking solutions.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Trading Platforms</h5>
                            <p class="text-gray-400 text-sm">High-frequency trading systems, algorithmic trading, and market data platforms.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Risk Management</h5>
                            <p class="text-gray-400 text-sm">Risk assessment models, compliance monitoring, and fraud detection systems.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Blockchain & Crypto</h5>
                            <p class="text-gray-400 text-sm">Cryptocurrency platforms, smart contracts, and distributed ledger technology.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Regulatory Compliance</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our financial IT professionals have extensive experience with regulatory requirements including SOX, PCI-DSS, GDPR, and various financial industry standards. We ensure candidates understand the importance of data security, audit trails, and compliance reporting.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">FinTech Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Quantitative Analysts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Cybersecurity Experts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Data Scientists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Blockchain Developers</span>
                    </div>
                </div>
            </div>
        `
    },
    retail: {
        title: 'Retail & E-Commerce',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The retail industry has undergone massive digital transformation, with e-commerce, omnichannel experiences, and data-driven personalization becoming essential. We connect retailers with IT professionals who understand both the technical and business aspects of modern retail operations.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">E-Commerce Platforms</h5>
                            <p class="text-gray-400 text-sm">Shopify, Magento, WooCommerce, and custom e-commerce solutions.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">POS Systems</h5>
                            <p class="text-gray-400 text-sm">Point-of-sale systems, inventory management, and payment processing.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Supply Chain Tech</h5>
                            <p class="text-gray-400 text-sm">Warehouse management, logistics optimization, and supply chain analytics.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Customer Analytics</h5>
                            <p class="text-gray-400 text-sm">Customer behavior analysis, personalization engines, and loyalty programs.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Omnichannel Integration</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our retail IT specialists excel at creating seamless omnichannel experiences that integrate online, mobile, and in-store shopping. They understand the importance of real-time inventory, consistent branding, and personalized customer journeys across all touchpoints.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">E-Commerce Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Retail Data Analysts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Supply Chain Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">CRM Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Mobile App Developers</span>
                    </div>
                </div>
            </div>
        `
    },
    government: {
        title: 'Government & Defense',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Government and defense organizations require highly secure, reliable, and compliant IT solutions. We specialize in connecting public sector agencies with cleared IT professionals who understand the unique security requirements, procurement processes, and mission-critical nature of government technology projects.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Defense Systems</h5>
                            <p class="text-gray-400 text-sm">Military command systems, defense analytics, and secure communication platforms.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Cybersecurity</h5>
                            <p class="text-gray-400 text-sm">Critical infrastructure protection, threat intelligence, and security operations.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Public Sector Apps</h5>
                            <p class="text-gray-400 text-sm">Citizen services platforms, digital government solutions, and public safety systems.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Data Analytics</h5>
                            <p class="text-gray-400 text-sm">Government data analytics, policy modeling, and performance monitoring systems.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Security Clearance</h4>
                    <p class="text-gray-300 leading-relaxed">
                        We maintain a network of IT professionals with various levels of security clearance, from Confidential to Top Secret. Our candidates understand the importance of handling sensitive information, following strict protocols, and maintaining the highest security standards.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Security Architects</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Systems Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Cybersecurity Analysts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Cloud Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Data Scientists</span>
                    </div>
                </div>
            </div>
        `
    },
    manufacturing: {
        title: 'Manufacturing',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Modern manufacturing is embracing Industry 4.0, IoT, automation, and smart factory technologies. We connect manufacturing companies with IT professionals who understand both traditional manufacturing processes and cutting-edge digital technologies that drive efficiency and innovation.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Industrial IoT</h5>
                            <p class="text-gray-400 text-sm">Sensor networks, connected devices, and real-time monitoring systems.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Automation Systems</h5>
                            <p class="text-gray-400 text-sm">Robotics integration, PLC programming, and automated manufacturing lines.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">MES & SCADA</h5>
                            <p class="text-gray-400 text-sm">Manufacturing execution systems and supervisory control systems.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Quality Systems</h5>
                            <p class="text-gray-400 text-sm">Quality control software, inspection systems, and compliance tracking.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Smart Factory Integration</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our manufacturing IT specialists excel at integrating legacy systems with modern technologies, creating seamless data flows from shop floor to enterprise systems. They understand the importance of real-time data, predictive maintenance, and continuous improvement in manufacturing environments.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">IoT Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Automation Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">MES Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">SCADA Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Industrial Data Scientists</span>
                    </div>
                </div>
            </div>
        `
    },
    telecom: {
        title: 'Telecommunications',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        The telecommunications industry is at the heart of digital transformation, enabling connectivity across all sectors. We connect telecom companies with IT professionals who understand network infrastructure, 5G technology, and the complex systems that power global communications.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">5G Networks</h5>
                            <p class="text-gray-400 text-sm">5G infrastructure, network slicing, and edge computing solutions.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Network Infrastructure</h5>
                            <p class="text-gray-400 text-sm">Core networks, transmission systems, and network optimization.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">OSS/BSS Systems</h5>
                            <p class="text-gray-400 text-sm">Operations support systems and business support systems for telecom operators.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Network Security</h5>
                            <p class="text-gray-400 text-sm">Telecom security, threat detection, and network protection systems.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Next-Generation Technologies</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our telecom IT professionals are experienced with emerging technologies including software-defined networking (SDN), network function virtualization (NFV), and cloud-native telecom solutions. They understand the challenges of scaling networks to meet growing data demands and ensuring reliable service delivery.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Network Engineers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">5G Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">OSS/BSS Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Network Security Experts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Telecom Architects</span>
                    </div>
                </div>
            </div>
        `
    },
    edtech: {
        title: 'Education Technology',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Education technology has transformed how we learn and teach, especially with the rise of online and hybrid learning models. We connect educational institutions, EdTech companies, and learning organizations with IT professionals who understand both pedagogy and technology.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Learning Management Systems</h5>
                            <p class="text-gray-400 text-sm">Canvas, Blackboard, Moodle, and custom LMS development and integration.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Virtual Classrooms</h5>
                            <p class="text-gray-400 text-sm">Online learning platforms, video conferencing tools, and interactive learning environments.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Educational Apps</h5>
                            <p class="text-gray-400 text-sm">Mobile learning applications, gamification, and adaptive learning technologies.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Student Information Systems</h5>
                            <p class="text-gray-400 text-sm">SIS platforms, enrollment systems, and student analytics solutions.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Accessibility & Compliance</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our EdTech IT professionals understand the importance of accessibility standards (WCAG), FERPA compliance, and creating inclusive learning environments. They specialize in developing solutions that accommodate diverse learning needs and ensure equal access to educational resources.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">LMS Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Educational App Developers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Learning Analytics Experts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Instructional Designers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">EdTech Product Managers</span>
                    </div>
                </div>
            </div>
        `
    },
    cybersecurity: {
        title: 'Cybersecurity',
        content: `
            <div class="space-y-6">
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Overview</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Cybersecurity is critical across all industries as organizations face increasingly sophisticated threats. We connect companies with cybersecurity professionals who understand threat landscapes, compliance requirements, and the latest security technologies to protect digital assets and maintain business continuity.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Key Focus Areas</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Threat Detection</h5>
                            <p class="text-gray-400 text-sm">SIEM systems, threat intelligence platforms, and security monitoring solutions.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Security Architecture</h5>
                            <p class="text-gray-400 text-sm">Zero-trust architectures, network security design, and security frameworks.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Compliance & GRC</h5>
                            <p class="text-gray-400 text-sm">Governance, risk management, and compliance frameworks across industries.</p>
                        </div>
                        <div class="bg-navy-dark/50 rounded-lg p-4">
                            <h5 class="text-sky-accent font-medium mb-2">Incident Response</h5>
                            <p class="text-gray-400 text-sm">Security incident handling, forensics, and disaster recovery planning.</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">Industry-Specific Security</h4>
                    <p class="text-gray-300 leading-relaxed">
                        Our cybersecurity professionals have expertise across various industries, understanding sector-specific threats and compliance requirements. From healthcare HIPAA compliance to financial PCI-DSS standards, we provide security talent that understands your unique regulatory environment.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold text-white mb-3">In-Demand Roles</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Security Architects</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Penetration Testers</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Security Analysts</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Compliance Specialists</span>
                        <span class="px-3 py-1 bg-electric-blue/20 border border-electric-blue/30 rounded text-sky-accent text-sm">Cloud Security Engineers</span>
                    </div>
                </div>
            </div>
        `
    }
};

// Show Industry Details Modal
function showIndustryDetails(industry) {
    const modal = document.getElementById('industry-modal');
    const titleElement = document.getElementById('modal-industry-title');
    const contentElement = document.getElementById('modal-industry-content');
    
    const data = industryData[industry];
    if (data) {
        titleElement.textContent = data.title;
        contentElement.innerHTML = data.content;
        modal.classList.remove('hidden');
    }
}

// Close Industry Modal
function closeIndustryModal() {
    document.getElementById('industry-modal').classList.add('hidden');
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeIndustryModal();
    }
});

// Close modal on background click
document.getElementById('industry-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeIndustryModal();
    }
});

// Animate metric cards on scroll
document.addEventListener('DOMContentLoaded', function() {
    const metricCards = document.querySelectorAll('.metric-card');
    
    const metricObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    metricCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        metricObserver.observe(card);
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
