            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById("admin-sidebar");
        const toggle = document.getElementById("sidebar-toggle");

        toggle.addEventListener("click", function () {
            sidebar.classList.toggle("is-open");
        });

        document.addEventListener("click", function (event) {
            const isMobile = window.innerWidth <= 780;
            const clickedOutside = !sidebar.contains(event.target)
                && !toggle.contains(event.target);

            if (isMobile && sidebar.classList.contains("is-open") && clickedOutside) {
                sidebar.classList.remove("is-open");
            }
        });
    </script>
</body>
</html>
