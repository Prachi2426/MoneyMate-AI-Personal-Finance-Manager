</div> <!-- Close container -->
<footer class="bg-dark text-white text-center p-3 mt-4">
    <p class="mb-0">&copy; <?php echo date('Y'); ?> Digital Wallet & Expense Tracker. All rights reserved.</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

window.addEventListener("load", function () {

    const loader = document.getElementById("loader");

    loader.style.opacity = "0";

    setTimeout(() => {

        loader.style.display = "none";

    }, 400);
});

</script>
</body>

</html>
