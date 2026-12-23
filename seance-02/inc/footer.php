<footer class="text-center text-body-secondary py-3 mt-5">
  <p>© 2026 ITUniversity</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const btn = document.getElementById('themeToggle');
  btn.addEventListener('click', () => {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-bs-theme') === 'dark';
    html.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
    btn.textContent = isDark ? 'Mode sombre' : 'Mode clair';
  });
</script>
</body>
</html>
