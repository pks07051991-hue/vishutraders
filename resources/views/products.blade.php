@include('partials.header')

    <!-- Page Header -->
    <section class="page-header bg-tea-light position-relative py-5">
        <div class="tea-leaf-decoration" style="top: 20px; left: 5%;"></div>
        <div class="tea-leaf-decoration" style="bottom: 20px; right: 5%; transform: rotate(60deg);"></div>
        
        <div class="container position-relative">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="section-title">Our Premium Tea Collection</h1>
                    <p class="lead">Discover our exquisite range of handcrafted teas</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Filter -->
    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <ul class="nav nav-pills justify-content-center" id="teaCategories">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-category="all">All Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="green">Green Tea</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="black">Black Tea</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="herbal">Herbal Tea</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-category="accessories">Accessories</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="pb-5">
        <div class="container">
            <div class="row" id="productsGrid">
                <!-- Product 1 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="green">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1563822244545-61235c5d0131?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Jasmine Green Tea">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$12.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Jasmine Green Tea</h5>
                            <p class="card-text">A delicate blend of green tea leaves with jasmine flowers, creating a fragrant and soothing cup.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                    <span class="ms-1">(42)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="black">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1557942296-5c0d2c70b1f2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Earl Grey Black Tea">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$14.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Earl Grey Black Tea</h5>
                            <p class="card-text">A classic blend of bold black tea with bergamot oil, delivering a distinctive citrus aroma.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <span class="ms-1">(56)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="herbal">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Chamomile Herbal Tea">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$10.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chamomile Herbal Tea</h5>
                            <p class="card-text">Caffeine-free herbal tea with delicate chamomile flowers, known for its calming properties.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="ms-1">(38)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product 4 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="green">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Matcha Green Tea">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$24.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Premium Matcha Green Tea</h5>
                            <p class="card-text">Stone-ground Japanese green tea powder with vibrant color and rich umami flavor.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                    <span class="ms-1">(47)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product 5 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="black">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1571934811356-5cc061b6821f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Darjeeling Black Tea">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$16.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Darjeeling Black Tea</h5>
                            <p class="card-text">Known as the "Champagne of Teas," this light black tea has a musky-sweet tasting note.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <span class="ms-1">(29)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Product 6 -->
                <div class="col-md-6 col-lg-4 mb-4" data-category="accessories">
                    <div class="card tea-product h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1597068420316-5d5a6c4e93bc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" class="card-img-top" alt="Ceramic Tea Set">
                            <span class="position-absolute top-0 end-0 bg-tea-dark text-white px-3 py-1 m-2 rounded-pill">$49.99</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Ceramic Tea Set</h5>
                            <p class="card-text">Elegant ceramic teapot with four matching cups, perfect for your tea ceremony.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="ms-1">(18)</span>
                                </div>
                                <a href="#" class="btn btn-sm btn-primary">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <nav aria-label="Products pagination" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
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

    <script>
        // Simple filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const categoryLinks = document.querySelectorAll('#teaCategories .nav-link');
            const products = document.querySelectorAll('#productsGrid > div');
            
            categoryLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Update active state
                    categoryLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    const category = this.getAttribute('data-category');
                    
                    // Filter products
                    products.forEach(product => {
                        if (category === 'all' || product.getAttribute('data-category') === category) {
                            product.style.display = 'block';
                        } else {
                            product.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

@include('partials.footer')