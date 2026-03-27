<?php // includes/footer.php ?>
<footer class="ems-footer mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold"><i class="bi bi-mortarboard-fill me-2"></i>EduSkill Marketplace</h6>
                <p class="small text-muted">A Ministry of Human Resources initiative connecting learners with certified training providers across Malaysia.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?php echo $basePath; ?>index.php" class="footer-link">Home</a></li>
                    <li><a href="<?php echo $basePath; ?>learner/browse_courses.php" class="footer-link">Browse Courses</a></li>
                    <li><a href="<?php echo $basePath; ?>provider/register.php" class="footer-link">Register as Provider</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">BIT210 Project</h6>
                <ul class="list-unstyled small text-muted">
                    <li><i class="bi bi-person me-1"></i>Prashant Thapa (e2300564)</li>
                    <li><i class="bi bi-person me-1"></i>Sayam Man Shrestha (E2400010)</li>
                    <li><i class="bi bi-person me-1"></i>Sukriya Khatri</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center small text-muted mb-0">&copy; <?php echo date('Y'); ?> EduSkill Marketplace System. BIT210 Web Programming &mdash; HELP University.</p>
    </div>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Individual JS files as required by assessment -->
<script src="<?php echo $basePath; ?>assets/js/Prashant.js"></script>
<script src="<?php echo $basePath; ?>assets/js/Sayam.js"></script>
<script src="<?php echo $basePath; ?>assets/js/Sukriya.js"></script>
</body>
</html>
