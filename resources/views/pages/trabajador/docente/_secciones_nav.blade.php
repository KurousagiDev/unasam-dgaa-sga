<nav class="ficha-secciones-nav card mb-3 mb-md-0 sticky-top" aria-label="Secciones de la ficha">
    <div class="card-body p-2 p-md-3">
        <div class="nav nav-pills ficha-secciones-nav__list flex-row flex-nowrap overflow-auto flex-md-column gap-1"
             id="ficha_secciones_nav">
            <a class="nav-link active text-nowrap" href="#seccion-personal" data-seccion="seccion-personal">
                <i class="pli-male me-1"></i>
                <span class="d-none d-sm-inline">I. Personal</span>
                <span class="d-sm-none">I</span>
            </a>
            <a class="nav-link text-nowrap" href="#seccion-formacion" data-seccion="seccion-formacion">
                <i class="pli-diploma me-1"></i>
                <span class="d-none d-sm-inline">II. Formación</span>
                <span class="d-sm-none">II</span>
            </a>
            <a class="nav-link text-nowrap" href="#seccion-experiencia" data-seccion="seccion-experiencia">
                <i class="pli-suitcase me-1"></i>
                <span class="d-none d-sm-inline">III. Experiencia</span>
                <span class="d-sm-none">III</span>
            </a>
            <a class="nav-link text-nowrap" href="#seccion-actividades" data-seccion="seccion-actividades">
                <i class="pli-lab me-1"></i>
                <span class="d-none d-sm-inline">IV. Actividades</span>
                <span class="d-sm-none">IV</span>
            </a>
            <a class="nav-link text-nowrap" href="#seccion-reconocimientos" data-seccion="seccion-reconocimientos">
                <i class="pli-trophy me-1"></i>
                <span class="d-none d-sm-inline">V. Reconocimientos</span>
                <span class="d-sm-none">V</span>
            </a>
        </div>
    </div>
</nav>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var nav = document.getElementById('ficha_secciones_nav');
        if (!nav || nav.dataset.bound === '1') return;
        nav.dataset.bound = '1';

        var links = nav.querySelectorAll('.nav-link');

        function setActive(id) {
            links.forEach(function (link) {
                link.classList.toggle('active', link.getAttribute('data-seccion') === id);
            });
        }

        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                var id = link.getAttribute('data-seccion');
                var target = document.getElementById(id);
                if (!target) return;
                setActive(id);
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        setActive(entry.target.id);
                    }
                });
            }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });

            document.querySelectorAll('.ficha-seccion').forEach(function (section) {
                observer.observe(section);
            });
        }
    });
</script>
