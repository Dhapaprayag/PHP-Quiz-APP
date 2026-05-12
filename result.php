<?php
// Include the questions array
include 'includes/questions.php';

// Redirect back to index if accessed directly without POST data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Initialize counters
$total_questions = count($questions);
$correct_answers = 0;
$wrong_answers = 0;
$skipped_questions = 0;

// Get submitted answers securely using Null Coalescing Operator
$submitted_answers = $_POST['answer'] ?? [];

// Calculate results by comparing submitted answers with correct answers
foreach ($questions as $q) {
    $q_id = $q['id'];
    $correct = $q['correct_answer'];
    
    if (!isset($submitted_answers[$q_id])) {
        // Question was not answered
        $skipped_questions++;
    } elseif ($submitted_answers[$q_id] === $correct) {
        // Answer is correct
        $correct_answers++;
    } else {
        // Answer is wrong
        $wrong_answers++;
    }
}

// Calculate percentage
$percentage = ($total_questions > 0) ? round(($correct_answers / $total_questions) * 100) : 0;

// Generate personalized feedback based on percentage
$feedback_class = "";
$feedback_icon = "";
if ($percentage >= 90) {
    $feedback = "Excellent! You are a Web Development master.";
    $feedback_class = "text-success";
    $feedback_icon = "fa-trophy";
} elseif ($percentage >= 70) {
    $feedback = "Great job! You have a solid understanding.";
    $feedback_class = "text-primary";
    $feedback_icon = "fa-thumbs-up";
} elseif ($percentage >= 50) {
    $feedback = "Good effort, but there is room for improvement.";
    $feedback_class = "text-warning";
    $feedback_icon = "fa-book-reader";
} else {
    $feedback = "Keep studying! You'll get it next time.";
    $feedback_class = "text-danger";
    $feedback_icon = "fa-laptop-code";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results | Web Tech Quiz</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            
            <div class="result-dashboard">
                <div class="result-header">
                    <div class="score-circle">
                        <span class="percentage"><?php echo $percentage; ?>%</span>
                        <span class="small text-uppercase">Score</span>
                    </div>
                    <h2 class="feedback-msg">
                        <i class="fas <?php echo $feedback_icon; ?> me-2"></i>
                        <?php echo $feedback; ?>
                    </h2>
                </div>
                
                <div class="card-body p-5">
                    <h4 class="text-center mb-4 text-muted border-bottom pb-3">Performance Summary</h4>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <i class="fas fa-check-circle stat-icon stat-correct"></i>
                                <h3 class="mt-2 mb-0"><?php echo $correct_answers; ?></h3>
                                <p class="text-muted mb-0">Correct</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <i class="fas fa-times-circle stat-icon stat-wrong"></i>
                                <h3 class="mt-2 mb-0"><?php echo $wrong_answers; ?></h3>
                                <p class="text-muted mb-0">Wrong</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <i class="fas fa-minus-circle stat-icon stat-skipped"></i>
                                <h3 class="mt-2 mb-0"><?php echo $skipped_questions; ?></h3>
                                <p class="text-muted mb-0">Skipped</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <a href="index.php" class="btn btn-retry">
                            <i class="fas fa-redo-alt me-2"></i> Retake Quiz
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
