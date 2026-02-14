<?php include('includes/header.php'); ?>

<div class="text-center mb-4">
    <h1 class="display-4 fw-bold text-primary">📘 Geometry Learning Hub</h1>
    <p class="fs-5 text-muted">Choose a topic to begin learning.</p>
</div>

<div class="container">
    <div class="row text-center g-4">

        <!-- SHAPES -->
        <div class="col-md-3">
            <form action="topic.php" method="get">
                <input type="hidden" name="topic" value="shapes">
                <button type="submit" class="btn tile-btn text-white w-100" style="background-color: #28a745;">
                    <h4>🟦 Shapes</h4>
                    <p class="mb-0 small">2D & 3D Forms</p>
                </button>
            </form>
        </div>

        <!-- ANGLES -->
        <div class="col-md-3">
            <form action="topic.php" method="get">
                <input type="hidden" name="topic" value="angles">
                <button type="submit" class="btn tile-btn text-white w-100" style="background-color: #007bff;">
                    <h4>🔺 Angles</h4>
                    <p class="mb-0 small">Types & Rules</p>
                </button>
            </form>
        </div>

        <!-- PERIMETER -->
        <div class="col-md-3">
            <form action="topic.php" method="get">
                <input type="hidden" name="topic" value="perimeter">
                <button type="submit" class="btn tile-btn text-dark w-100" style="background-color: #ffc107;">
                    <h4>📏 Perimeter</h4>
                    <p class="mb-0 small">Boundary Length</p>
                </button>
            </form>
        </div>

        <!-- AREA -->
        <div class="col-md-3">
            <form action="topic.php" method="get">
                <input type="hidden" name="topic" value="area">
                <button type="submit" class="btn tile-btn text-white w-100" style="background-color: #dc3545;">
                    <h4>🧮 Area</h4>
                    <p class="mb-0 small">Surface Calculation</p>
                </button>
            </form>
        </div>

    </div>
</div>

<div class="container mt-5">
    <hr class="my-4">
    <h3 class="text-center text-secondary mb-3">📚 Literature Review & Educational Insights</h3>
    <div class="row justify-content-center">
        <div class="col-md-10">
            <p class="text-muted">
                Geometry is a foundational branch of mathematics that explores shapes, sizes, angles, and dimensions.
                Its principles are widely used in architecture, engineering, astronomy, and art. From Euclidean geometry
                to more advanced topics like topology, understanding geometric concepts builds strong visual reasoning
                and spatial skills.
            </p>
            <p class="text-muted">
                This platform draws from various mathematics curriculum guidelines and resources such as:
            </p>
            <ul class="text-muted">
                <li>🧠 <strong>National Council of Teachers of Mathematics (NCTM)</strong> Standards</li>
                <li>📘 <strong>Cambridge IGCSE Mathematics</strong> curriculum frameworks</li>
                <li>📐 <strong>Basic Geometry for Beginners</strong> by MathIsFun.com</li>
                <li>🎓 <strong>Open Education Resources</strong> (OER) for Geometry instruction</li>
            </ul>
            <p class="text-muted">
                As you explore each topic, try to relate the concepts to real-world objects around you. Geometry is not
                just theory — it's how buildings stand, how maps are drawn, and how we make sense of space and design.
            </p>
        </div>
    </div>
</div>

<style>
    .tile-btn {
        height: 150px;
        border-radius: 12px;
        font-size: 1.1rem;
        padding: 15px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    .tile-btn:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
</style>
<?php include('includes/footer.php'); ?>