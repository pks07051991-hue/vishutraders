@include('partials.header')

    <!-- Hero Slider -->
    <div id="teaCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#teaCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#teaCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#teaCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1556679343-c7306c1976bc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80')">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Premium Tea Blends</h5>
                    <p>Discover our exclusive collection of hand-picked teas from the finest gardens around the world</p>
                    <a href="#" class="btn btn-primary mt-3">Explore Blends</a>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1571934811356-5cc061b6821f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80')">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Organic & Sustainable</h5>
                    <p>We are committed to sustainable farming practices and organic tea production</p>
                    <a href="#" class="btn btn-primary mt-3">Our Story</a>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80')">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Tea Accessories</h5>
                    <p>Complete your tea experience with our curated collection of tea accessories</p>
                    <a href="#" class="btn btn-primary mt-3">View Collection</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#teaCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#teaCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Banner Section -->
    <div class="banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="banner-content">
                        <h2>Summer Tea Collection Launch</h2>
                        <p>Enjoy 20% off on our new summer tea blends with code: TEASUMMER22</p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="#" class="btn btn-light">Shop Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="bg-tea-light position-relative">
        <div class="tea-leaf-decoration" style="top: 20px; left: 5%;"></div>
        <div class="tea-leaf-decoration" style="bottom: 20px; right: 5%; transform: rotate(60deg);"></div>
        
        <div class="container position-relative">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="section-title">Why Our Tea is Special</h2>
                    <p class="lead">We take pride in every step of our tea production process</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h3>Organic Farming</h3>
                            <p>Our teas are grown without synthetic pesticides or fertilizers, preserving nature's purity.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-hand-paper"></i>
                            </div>
                            <h3>Hand-Picked</h3>
                            <p>We carefully hand-select only the finest leaves for our premium tea blends.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-recycle"></i>
                            </div>
                            <h3>Sustainable</h3>
                            <p>We're committed to sustainable practices that protect our environment.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="section-title">Our Tea Collection</h2>
                    <p class="lead">Discover our exquisite range of premium teas</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="tea-product text-center p-4">
                        <img src="https://images.unsplash.com/photo-1563822244545-61235c5d0131?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Green Tea" class="img-fluid rounded-circle mb-4" style="width: 200px; height: 200px; object-fit: cover;">
                        <h3>Green Tea</h3>
                        <p>Light and refreshing with antioxidant properties</p>
                        <a href="#" class="btn btn-primary">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="tea-product text-center p-4">
                        <img src="https://images.unsplash.com/photo-1557942296-5c0d2c70b1f2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Black Tea" class="img-fluid rounded-circle mb-4" style="width: 200px; height: 200px; object-fit: cover;">
                        <h3>Black Tea</h3>
                        <p>Rich and bold with a robust flavor profile</p>
                        <a href="#" class="btn btn-primary">Explore</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="tea-product text-center p-4">
                        <img src="https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Herbal Tea" class="img-fluid rounded-circle mb-4" style="width: 200px; height: 200px; object-fit: cover;">
                        <h3>Herbal Tea</h3>
                        <p>Naturally caffeine-free with soothing properties</p>
                        <a href="#" class="btn btn-primary">Explore</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-tea-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title">Join Our Tea Community</h2>
                    <p class="mb-4">Subscribe to our newsletter for exclusive offers, tea tips, and updates</p>
                    
                    <div class="newsletter-form">
                        <form>
                            <div class="input-group mb-3">
                                <input type="email" class="form-control" placeholder="Your email address" aria-label="Your email address">
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>
                        <p class="small mb-0">We respect your privacy and will never share your information</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@include('partials.footer')