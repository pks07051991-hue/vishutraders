    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <h3 class="footer-heading">Visu Traders</h3>
                    <p>Providing premium teas and accessories since 2005. Our mission is to bring the world's finest teas to your cup.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/') }}" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="{{ url('aboutus') }}" class="text-white text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Products</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-5 mb-md-0">
                    <h5 class="footer-heading">Products</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Green Tea</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Black Tea</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Herbal Tea</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Accessories</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="footer-heading">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Tea Lane, Garden City</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +1 234 567 8900</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@visutraders.com</li>
                    </ul>
                </div>
            </div>
            <hr class="mt-5 mb-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">© {{ date('Y') }} Visu Traders. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>