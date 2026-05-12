<?php
// Include the questions array
include 'includes/questions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Tech Quiz | Test Your Knowledge</title>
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
            
            <div class="quiz-header">
                <h1 class="quiz-title"><i class="fas fa-code"></i> Web Tech Quiz</h1>
                <p class="quiz-subtitle">Test your knowledge of HTML, CSS, JavaScript, and PHP</p>
                <div class="badge bg-light text-primary p-2 mt-2">
                    <i class="fas fa-list-ol"></i> <?php echo count($questions); ?> Questions
                </div>
            </div>

            <form action="result.php" method="POST" id="quizForm">
                
                <?php foreach ($questions as $index => $q): ?>
                    <div class="card question-card">
                        <div class="card-body p-4">
                            <h4 class="card-title">
                                <span class="badge bg-primary me-2"><?php echo $index + 1; ?></span> 
                                <?php echo htmlspecialchars($q['question']); ?>
                            </h4>
                            
                            <div class="options-container mt-3">
                                <?php foreach ($q['options'] as $key => $option): ?>
                                    <div class="form-check p-0">
                                        <!-- Unique ID for each radio button to connect with label -->
                                        <input class="form-check-input" type="radio" 
                                               name="answer[<?php echo $q['id']; ?>]" 
                                               id="q<?php echo $q['id']; ?>_<?php echo $key; ?>" 
                                               value="<?php echo $key; ?>">
                                        
                                        <label class="option-label" for="q<?php echo $q['id']; ?>_<?php echo $key; ?>">
                                            <strong><?php echo $key; ?>)</strong> <?php echo htmlspecialchars($option); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="text-center mb-5">
                    <button type="submit" class="btn btn-submit">
                        Submit Answers <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
