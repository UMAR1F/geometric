<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/header.php');

$topics = [
    "shapes" => [
        "title" => "🟦 Basic Geometric Shapes",
        "content" => "
        <p>In geometry, a <strong>shape</strong> is the form of an object or its external boundary. Shapes can be two-dimensional (2D) or three-dimensional (3D).</p>
        <h3>2D Shapes</h3>
        <ul>
            <li><strong>Triangle</strong>: 3 sides</li>
            <li><strong>Square</strong>: 4 equal sides, all angles 90°</li>
            <li><strong>Rectangle</strong>: Opposite sides equal, all angles 90°</li>
            <li><strong>Circle</strong>: No sides, perfect round shape</li>
            <li><strong>Polygon</strong>: Any shape with 3 or more straight sides</li>
        </ul>
        <h3>3D Shapes</h3>
        <ul>
            <li><strong>Cube</strong>: All sides equal, 6 faces</li>
            <li><strong>Cuboid</strong>: Like a box, 6 rectangular faces</li>
            <li><strong>Sphere</strong>: Round like a ball</li>
            <li><strong>Cylinder</strong>: Two circular faces and one curved surface</li>
        </ul>
        <p><strong>Uses:</strong> Shapes are fundamental in art, architecture, and engineering design. They form the basic structure of nearly everything we see and build.</p>
        "
    ],
    "angles" => [
        "title" => "🔺 Understanding Angles",
        "content" => "
        <p>An <strong>angle</strong> is a measure of the turn between two straight lines that have a common end point (called the vertex).</p>
        <h3>Types of Angles</h3>
        <ul>
            <li><strong>Acute Angle</strong>: Less than 90°</li>
            <li><strong>Right Angle</strong>: Exactly 90°</li>
            <li><strong>Obtuse Angle</strong>: Greater than 90° but less than 180°</li>
            <li><strong>Straight Angle</strong>: Exactly 180°</li>
            <li><strong>Reflex Angle</strong>: Greater than 180°</li>
            <li><strong>Full Rotation</strong>: Exactly 360°</li>
        </ul>
        <p><strong>Important Facts:</strong></p>
        <ul>
            <li>The sum of angles in a triangle is 180°.</li>
            <li>The sum of angles in a quadrilateral is 360°.</li>
            <li>Complementary angles add up to 90°.</li>
            <li>Supplementary angles add up to 180°.</li>
        </ul>
        <p>Angles are used in real life when measuring slopes, turns, and design patterns in architecture.</p>
        "
    ],
    "perimeter" => [
        "title" => "📏 Understanding Perimeter",
        "content" => "
        <p>The <strong>perimeter</strong> is the total length around the boundary of a 2D shape. It is found by adding the lengths of all the sides of the shape.</p>
        <h3>Perimeter Formulas</h3>
        <ul>
            <li>Square: 4 × side</li>
            <li>Rectangle: 2 × (length + width)</li>
            <li>Triangle: sum of all three sides</li>
            <li>Circle: 2 × π × radius (called circumference)</li>
        </ul>
        <h3>Examples</h3>
        <ul>
            <li>A square with side 5 cm has perimeter = 4 × 5 = 20 cm</li>
            <li>A rectangle with length 6 cm and width 3 cm has perimeter = 2 × (6 + 3) = 18 cm</li>
        </ul>
        <p><strong>Applications:</strong> Perimeter is used in fencing, flooring borders, and measuring boundaries.</p>
        "
    ],
    "area" => [
        "title" => "🧮 Understanding Area",
        "content" => "
        <p><strong>Area</strong> is the amount of space inside the boundary of a flat (2D) object such as a triangle or circle.</p>
        <h3>Area Formulas</h3>
        <ul>
            <li>Square: side × side</li>
            <li>Rectangle: length × width</li>
            <li>Triangle: ½ × base × height</li>
            <li>Circle: π × radius²</li>
        </ul>
        <h3>Example Calculations</h3>
        <ul>
            <li>A rectangle with length 4 cm and width 3 cm has area = 4 × 3 = 12 cm²</li>
            <li>A triangle with base 6 cm and height 2 cm has area = ½ × 6 × 2 = 6 cm²</li>
        </ul>
        <p><strong>Uses:</strong> Area is used in tiling, painting walls, farming land, and building construction.</p>
        "
    ]
];

// Get topic from URL
$topicKey = $_GET['topic'] ?? '';

if (isset($topics[$topicKey])) {
    $keys = array_keys($topics);
    $index = array_search($topicKey, $keys);
    $prevKey = $index > 0 ? $keys[$index - 1] : null;
    $nextKey = $index < count($keys) - 1 ? $keys[$index + 1] : null;

    echo "<div class='container py-5'>";
    echo "<div class='bg-light p-4 shadow rounded'>";
    echo "<h2 class='text-primary mb-4'>" . $topics[$topicKey]['title'] . "</h2>";
    echo "<div class='mb-4'>" . $topics[$topicKey]['content'] . "</div>";

    echo "<a href='quiz.php?topic=$topicKey' class='btn btn-success mb-4'>🎯 Take Quiz</a><br>";

    echo "<div class='d-flex justify-content-between pt-3'>";
    echo $prevKey ? "<a class='btn btn-outline-secondary' href='topic.php?topic=$prevKey'>&laquo; " . $topics[$prevKey]['title'] . "</a>" : "<span></span>";
    echo $nextKey ? "<a class='btn btn-primary' href='topic.php?topic=$nextKey'>" . $topics[$nextKey]['title'] . " &raquo;</a>" : "<span></span>";
    echo "</div>";

    echo "</div></div>";
} else {
    echo "<div class='container py-5'><div class='alert alert-danger'>Topic not found. Go back to the <a href='index.php'>home page</a>.</div></div>";
}

include('includes/footer.php');
