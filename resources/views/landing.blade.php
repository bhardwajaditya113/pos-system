<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Pro - The All-in-One Business Management Platform | POS + Inventory + HR</title>
    <meta name="description" content="Revolutionary POS system combining Point of Sale, Inventory Management, HR & Payroll in one powerful platform. The only POS with built-in HR management.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-slide-in {
            animation: slideIn 0.6s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="antialiased bg-gray-50">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white/90 backdrop-blur-lg shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-store text-3xl gradient-text"></i>
                    <span class="ml-2 text-2xl font-bold gradient-text">POS Pro</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-700 hover:text-purple-600 transition">Features</a>
                    <a href="#pricing" class="text-gray-700 hover:text-purple-600 transition">Pricing</a>
                    <a href="#testimonials" class="text-gray-700 hover:text-purple-600 transition">Testimonials</a>
                    <a href="#contact" class="text-gray-700 hover:text-purple-600 transition">Contact</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/login" class="text-gray-700 hover:text-purple-600 transition">Sign In</a>
                    <a href="/register" class="gradient-bg text-white px-6 py-2 rounded-full hover:opacity-90 transition">Start Free Trial</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 gradient-bg text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        The Only POS with<br/>
                        <span class="text-yellow-300">Built-in HR Management</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-100">
                        All-in-one business platform combining POS, Inventory, HR & Payroll. Eliminate multiple subscriptions and manage everything from one powerful dashboard.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/register" class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition text-center">
                            <i class="fas fa-rocket mr-2"></i>Start Free 14-Day Trial
                        </a>
                        <a href="#demo" class="glass text-white px-8 py-4 rounded-full font-semibold hover:bg-white/20 transition text-center">
                            <i class="fas fa-play mr-2"></i>Watch Demo
                        </a>
                    </div>
                    <div class="flex items-center gap-8 mt-8">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-star text-yellow-300"></i>
                            <i class="fas fa-star text-yellow-300"></i>
                            <i class="fas fa-star text-yellow-300"></i>
                            <i class="fas fa-star text-yellow-300"></i>
                            <i class="fas fa-star text-yellow-300"></i>
                            <span class="ml-2">4.9/5 from 1,200+ reviews</span>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="relative animate-float">
                        <img src="/images/dashboard-preview.png" alt="POS Dashboard" class="rounded-2xl shadow-2xl" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'600\' height=\'400\' viewBox=\'0 0 600 400\'%3E%3Crect fill=\'%23f9fafb\' width=\'600\' height=\'400\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' font-family=\'Inter, sans-serif\' font-size=\'24\' fill=\'%239ca3af\'%3EDashboard Preview%3C/text%3E%3C/svg%3E'">
                        <div class="absolute -bottom-4 -right-4 glass p-6 rounded-xl text-center">
                            <div class="text-3xl font-bold">10K+</div>
                            <div class="text-sm">Active Businesses</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Everything You Need in <span class="gradient-text">One Platform</span></h2>
                <p class="text-xl text-gray-600">Powerful features designed to streamline your entire business</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature Card 1 -->
                <div class="card-hover bg-gradient-to-br from-purple-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-cash-register text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Smart POS</h3>
                    <p class="text-gray-600 mb-4">Lightning-fast checkout with barcode scanning, inventory sync, and multiple payment methods.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Barcode scanner integration</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Split payments</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Receipt customization</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Offline mode</li>
                    </ul>
                </div>

                <!-- Feature Card 2 -->
                <div class="card-hover bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-boxes text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Inventory Management</h3>
                    <p class="text-gray-600 mb-4">Real-time stock tracking, low stock alerts, and automated reordering.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Real-time stock levels</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Excel bulk import/export</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Expiry date tracking</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Barcode generation</li>
                    </ul>
                </div>

                <!-- Feature Card 3 -->
                <div class="card-hover bg-gradient-to-br from-green-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">HR & Payroll</h3>
                    <p class="text-gray-600 mb-4">Complete employee management with attendance tracking and automated payroll.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Attendance tracking</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Salary management</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Advance salary tracking</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Employee performance</li>
                    </ul>
                </div>

                <!-- Feature Card 4 -->
                <div class="card-hover bg-gradient-to-br from-red-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Advanced Analytics</h3>
                    <p class="text-gray-600 mb-4">Real-time insights with sales forecasting and profit analysis.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Sales dashboard</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Profit/loss reports</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Export to Excel/PDF</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Custom date ranges</li>
                    </ul>
                </div>

                <!-- Feature Card 5 -->
                <div class="card-hover bg-gradient-to-br from-yellow-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-user-shield text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Role-Based Access</h3>
                    <p class="text-gray-600 mb-4">Granular permissions for team security and compliance.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Custom roles & permissions</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Multi-user access</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Activity logs</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Secure authentication</li>
                    </ul>
                </div>

                <!-- Feature Card 6 -->
                <div class="card-hover bg-gradient-to-br from-pink-50 to-white p-8 rounded-2xl border border-gray-200">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-money-bill-wave text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Payment Gateway</h3>
                    <p class="text-gray-600 mb-4">Accept payments via cards, UPI, wallets with secure processing.</p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Stripe integration</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Razorpay support</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Manual payments</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Due tracking</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Unique Value Proposition -->
    <section class="py-20 bg-gradient-to-r from-purple-600 to-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-8">Why Choose POS Pro?</h2>
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-5xl font-bold mb-2">10K+</div>
                    <div class="text-lg">Active Businesses</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">99.9%</div>
                    <div class="text-lg">Uptime Guarantee</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">24/7</div>
                    <div class="text-lg">Priority Support</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">30+</div>
                    <div class="text-lg">Industry Solutions</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Simple, <span class="gradient-text">Transparent Pricing</span></h2>
                <p class="text-xl text-gray-600">Choose the perfect plan for your business size</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Starter Plan -->
                <div class="bg-white p-8 rounded-2xl border-2 border-gray-200 card-hover">
                    <h3 class="text-2xl font-bold mb-2">Starter</h3>
                    <div class="text-4xl font-bold mb-4">₹3,999<span class="text-lg text-gray-600">/month</span></div>
                    <p class="text-gray-600 mb-6">Perfect for small businesses</p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Single location</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Up to 2 users</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>1,000 products</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Basic POS</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Inventory management</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Email support</li>
                    </ul>
                    <a href="/register?plan=starter" class="block w-full gradient-bg text-white py-3 rounded-full text-center font-semibold hover:opacity-90 transition">Start Free Trial</a>
                </div>

                <!-- Professional Plan (Most Popular) -->
                <div class="bg-white p-8 rounded-2xl border-4 border-purple-600 card-hover relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 gradient-bg text-white px-4 py-1 rounded-full text-sm font-semibold">
                        Most Popular
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Professional</h3>
                    <div class="text-4xl font-bold mb-4">₹7,999<span class="text-lg text-gray-600">/month</span></div>
                    <p class="text-gray-600 mb-6">For growing businesses</p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Single location</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Up to 5 users</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Unlimited products</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i><strong>HR Management</strong></li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i><strong>Payment gateway</strong></li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i><strong>API access</strong></li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Priority support</li>
                    </ul>
                    <a href="/register?plan=professional" class="block w-full gradient-bg text-white py-3 rounded-full text-center font-semibold hover:opacity-90 transition">Start Free Trial</a>
                </div>

                <!-- Enterprise Plan -->
                <div class="bg-white p-8 rounded-2xl border-2 border-gray-200 card-hover">
                    <h3 class="text-2xl font-bold mb-2">Enterprise</h3>
                    <div class="text-4xl font-bold mb-4">₹19,999<span class="text-lg text-gray-600">/month</span></div>
                    <p class="text-gray-600 mb-6">For large organizations</p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Multi-location (10)</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>Unlimited users</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>All Professional features</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i><strong>AI insights</strong></li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i><strong>Multi-currency</strong></li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>24/7 phone support</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-3"></i>White-label option</li>
                    </ul>
                    <a href="/contact?plan=enterprise" class="block w-full border-2 border-purple-600 text-purple-600 py-3 rounded-full text-center font-semibold hover:bg-purple-50 transition">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Trusted by <span class="gradient-text">10,000+ Businesses</span></h2>
                <p class="text-xl text-gray-600">See what our customers say about us</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-8 rounded-2xl">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-4">"POS Pro transformed our retail operations. The HR integration is a game-changer - we eliminated two separate software subscriptions!"</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold">
                            JD
                        </div>
                        <div class="ml-4">
                            <div class="font-semibold">John Doe</div>
                            <div class="text-sm text-gray-600">Fashion Boutique Owner</div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-4">"Best POS system I've used in 15 years. The attendance tracking and payroll features save us 20 hours every month!"</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold">
                            SM
                        </div>
                        <div class="ml-4">
                            <div class="font-semibold">Sarah Miller</div>
                            <div class="text-sm text-gray-600">Grocery Store Chain</div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-2xl">
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-700 mb-4">"Excel import feature saved us days of work. Migrated 5,000 products in minutes. The support team is incredibly responsive!"</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                            RP
                        </div>
                        <div class="ml-4">
                            <div class="font-semibold">Raj Patel</div>
                            <div class="text-sm text-gray-600">Electronics Retailer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 gradient-bg text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Transform Your Business?</h2>
            <p class="text-xl mb-8">Join 10,000+ businesses already using POS Pro to streamline their operations</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition inline-block">
                    <i class="fas fa-rocket mr-2"></i>Start Free 14-Day Trial
                </a>
                <a href="#contact" class="glass text-white px-8 py-4 rounded-full font-semibold hover:bg-white/20 transition inline-block">
                    <i class="fas fa-phone mr-2"></i>Schedule a Demo
                </a>
            </div>
            <p class="mt-6 text-sm">No credit card required • Cancel anytime • 24/7 support</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-store text-2xl text-purple-500"></i>
                        <span class="ml-2 text-xl font-bold text-white">POS Pro</span>
                    </div>
                    <p class="text-sm mb-4">The all-in-one business management platform trusted by 10,000+ businesses worldwide.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram text-xl"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-white">Features</a></li>
                        <li><a href="#pricing" class="hover:text-white">Pricing</a></li>
                        <li><a href="/integrations" class="hover:text-white">Integrations</a></li>
                        <li><a href="/api" class="hover:text-white">API</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/about" class="hover:text-white">About Us</a></li>
                        <li><a href="/careers" class="hover:text-white">Careers</a></li>
                        <li><a href="/blog" class="hover:text-white">Blog</a></li>
                        <li><a href="/contact" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/help" class="hover:text-white">Help Center</a></li>
                        <li><a href="/docs" class="hover:text-white">Documentation</a></li>
                        <li><a href="/community" class="hover:text-white">Community</a></li>
                        <li><a href="/status" class="hover:text-white">System Status</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm">
                <p>&copy; 2026 POS Pro. All rights reserved. | <a href="/privacy" class="hover:text-white">Privacy Policy</a> | <a href="/terms" class="hover:text-white">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-lg');
            } else {
                nav.classList.remove('shadow-lg');
            }
        });
    </script>
</body>
</html>
