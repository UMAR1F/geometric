<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/header.php');

$quizzes = [
    "angles" => [
        [
            "question" => "What is the sum of angles in a triangle?",
            "options" => ["90°", "180°", "360°", "270°"],
            "answer" => 1
        ],
        [
            "question" => "Which angle is greater than 90° but less than 180°?",
            "options" => ["Acute", "Right", "Obtuse", "Straight"],
            "answer" => 2
        ],
        [
            "question" => "What is a straight angle?",
            "options" => ["90°", "180°", "270°", "360°"],
            "answer" => 1
        ]
    ],
    "shapes" => [
        [
            "question" => "How many sides does a hexagon have?",
            "options" => ["5", "6", "7", "8"],
            "answer" => 1
        ],
        [
            "question" => "Which of the following is a 3D shape?",
            "options" => ["Circle", "Square", "Cube", "Triangle"],
            "answer" => 2
        ],
        [
            "question" => "Which shape has all sides equal and all angles 90°?",
            "options" => ["Square", "Rectangle", "Triangle", "Hexagon"],
            "answer" => 0
        ]
    ],
    "perimeter" => [
        [
            "question" => "What is the perimeter of a square with side 4 cm?",
            "options" => ["12 cm", "16 cm", "8 cm", "20 cm"],
            "answer" => 1
        ],
        [
            "question" => "Which formula calculates the perimeter of a rectangle?",
            "options" => ["L × W", "2 × (L + W)", "L + W", "L × L"],
            "answer" => 1
        ],
        [
            "question" => "What is the perimeter of a triangle with sides 3 cm, 4 cm, 5 cm?",
            "options" => ["12 cm", "10 cm", "11 cm", "15 cm"],
            "answer" => 0
        ]
    ],
    "area" => [
        [
            "question" => "What is the area of a rectangle with length 6 cm and width 2 cm?",
            "options" => ["8 cm²", "10 cm²", "12 cm²", "14 cm²"],
            "answer" => 2
        ],
        [
            "question" => "Area of a square with side 5 cm?",
            "options" => ["10", "25", "15", "20"],
            "answer" => 1
        ],
        [
            "question" => "What is the formula for the area of a triangle?",
            "options" => ["Base × Height", "½ × Base × Height", "Length + Width", "2 × Base × Height"],
            "answer" => 1
        ]
    ]
];

$topic = $_GET['topic'] ?? '';

if (!isset($quizzes[$topic])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Quiz not available for this topic.</div></div>";
    include('includes/footer.php');
    exit;
}

echo "<div class='container py-5'>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total = count($quizzes[$topic]);

    foreach ($quizzes[$topic] as $index => $q) {
        $selected = $_POST["q$index"] ?? null;
        if ((int)$selected === $q['answer']) {
            $score++;
        }
    }

    $percent = round(($score / $total) * 100);
    $alertClass = $percent >= 70 ? 'success' : ($percent >= 50 ? 'warning' : 'danger');

    echo "<div class='alert alert-$alertClass text-center'>";
    echo "<h3 class='mb-3'>🎉 Quiz Completed</h3>";
    echo "<p><strong>You scored $score out of $total</strong> ($percent%)</p>";
    echo "<a href='quiz.php?topic=$topic' class='btn btn-outline-primary mt-3'>Try Again</a> ";
    echo "<a href='topic.php?topic=$topic' class='btn btn-primary mt-3'>Back to Topic</a>";
    echo "</div>";
} else {
    echo "<h2 class='text-primary mb-4'>📝 Quiz on " . ucfirst($topic) . "</h2>";
    echo "<form method='POST'>";

    foreach ($quizzes[$topic] as $index => $q) {
        echo "<div class='card mb-4 shadow-sm'>";
        echo "<div class='card-body'>";
        echo "<h5 class='card-title'>" . ($index + 1) . ". " . $q['question'] . "</h5>";

        foreach ($q['options'] as $optIndex => $opt) {
            $name = "q$index";
            $id = "$name$optIndex";
            echo "<div class='form-check'>";
            echo "<input class='form-check-input' type='radio' name='$name' id='$id' value='$optIndex' required>";
            echo "<label class='form-check-label' for='$id'>$opt</label>";
            echo "</div>";
        }

        echo "</div></div>";
    }

    echo "<button type='submit' class='btn btn-success btn-lg'>✅ Submit Quiz</button>";
    echo "</form>";
}

echo "</div>";

include('includes/footer.php');
