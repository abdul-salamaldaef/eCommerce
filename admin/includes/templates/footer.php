        <!-- Footer HTML -->
        <footer class="footer bg-dark text-light pt-4 mt-5">
            <div class="container">
                <div class="row">
                    <!-- About -->
                    <div class="col-md-4 mb-3">
                        <h5>About Us</h5>
                        <p>We provide the best e-commerce solutions for your business. Quality products and fast delivery guaranteed.</p>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-md-4 mb-3">
                        <h5>Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                            <li><a href="shop.php" class="text-light text-decoration-none">Shop</a></li>
                            <li><a href="about.php" class="text-light text-decoration-none">About</a></li>
                            <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
                        </ul>
                    </div>

                    <!-- Social Media -->
                    <div class="col-md-4 mb-3">
                        <h5>Follow Us</h5>
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>

                <hr class="bg-secondary">

                <div class="text-center pb-3">
                    &copy; <?php echo date("Y"); ?> YourCompany. All Rights Reserved.
                </div>
            </div>
        </footer>
        <!-- Optional CSS for hover effects -->
		<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
		<script src="<?php echo $js ?>bootstrap.bundle.min.js"></script>
		<script src="<?php echo $js ?>backend.js"></script>
	</body>
</html>