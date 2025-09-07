@include('partials.header')

    <!-- Page Header -->
    <section class="page-header bg-tea-light position-relative">
        <div class="tea-leaf-decoration" style="top: 20px; left: 5%;"></div>
        <div class="tea-leaf-decoration" style="bottom: 20px; right: 5%; transform: rotate(60deg);"></div>
        
        <div class="container position-relative">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="section-title">About Visu Traders</h1>
                    <p class="lead">Our journey in bringing the finest teas to your cup</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-4">Our Story</h2>
                    <p class="lead">Founded in 2005, Visu Traders began with a simple mission: to source and deliver the world's finest teas directly to tea enthusiasts.</p>
                    <p>Our journey started in the lush tea gardens of Sri Lanka, where we discovered the art and science behind perfect tea cultivation. Since then, we've expanded our sourcing to include the most renowned tea-growing regions across Asia and Africa.</p>
                    <p>Every batch of tea we offer is carefully selected by our expert tasters, ensuring that only the highest quality leaves make it to your cup. We're committed to sustainable practices, fair trade, and preserving the traditional methods that make each tea unique.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1571934811356-5cc061b6821f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Tea Garden" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="bg-tea-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Our Values</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <h3>Sustainability</h3>
                            <p>We partner with farms that practice organic farming and environmental conservation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h3>Fair Trade</h3>
                            <p>We ensure fair wages and working conditions for everyone in our supply chain.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h3>Quality</h3>
                            <p>Every tea is rigorously tested to meet our high standards of taste and purity.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Meet Our Team</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="team-member text-center">
                        <img src="https://images.unsplash.com/photo-1567532939604-b6b5b0db1604?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Team Member" class="img-fluid rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                        <h4>Sarah Johnson</h4>
                        <p class="text-tea-dark">Founder & CEO</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-member text-center">
                        <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=699&q=80" alt="Team Member" class="img-fluid rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                        <h4>Michael Chen</h4>
                        <p class="text-tea-dark">Head Tea Taster</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-member text-center">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=688&q=80" alt="Team Member" class="img-fluid rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                        <h4>Emily Rodriguez</h4>
                        <p class="text-tea-dark">Sustainability Director</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@include('partials.footer')