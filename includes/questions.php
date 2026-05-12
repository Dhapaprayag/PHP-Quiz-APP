<?php
/**
 * PHP array storing the quiz questions.
 * Each question has an ID, question text, options array, and the correct answer key.
 */
$questions = [
    [
        'id' => 1,
        'question' => 'What does PHP stand for?',
        'options' => [
            'A' => 'Personal Home Page',
            'B' => 'Private Home Page',
            'C' => 'PHP: Hypertext Preprocessor',
            'D' => 'Preprocessed Hypertext Page'
        ],
        'correct_answer' => 'C'
    ],
    [
        'id' => 2,
        'question' => 'Which HTML tag is used to define an internal style sheet?',
        'options' => [
            'A' => '<style>',
            'B' => '<script>',
            'C' => '<css>',
            'D' => '<link>'
        ],
        'correct_answer' => 'A'
    ],
    [
        'id' => 3,
        'question' => 'Which CSS property is used to change the background color?',
        'options' => [
            'A' => 'color',
            'B' => 'bgcolor',
            'C' => 'background-color',
            'D' => 'background-img'
        ],
        'correct_answer' => 'C'
    ],
    [
        'id' => 4,
        'question' => 'Inside which HTML element do we put the JavaScript?',
        'options' => [
            'A' => '<javascript>',
            'B' => '<scripting>',
            'C' => '<script>',
            'D' => '<js>'
        ],
        'correct_answer' => 'C'
    ],
    [
        'id' => 5,
        'question' => 'How do you write "Hello World" in an alert box?',
        'options' => [
            'A' => 'msgBox("Hello World");',
            'B' => 'alert("Hello World");',
            'C' => 'msg("Hello World");',
            'D' => 'alertBox("Hello World");'
        ],
        'correct_answer' => 'B'
    ],
    [
        'id' => 6,
        'question' => 'Which of the following is NOT a backend programming language?',
        'options' => [
            'A' => 'Python',
            'B' => 'Java',
            'C' => 'Ruby',
            'D' => 'HTML'
        ],
        'correct_answer' => 'D'
    ],
    [
        'id' => 7,
        'question' => 'What does SQL stand for?',
        'options' => [
            'A' => 'Structured Question Language',
            'B' => 'Strong Query Language',
            'C' => 'Structured Query Language',
            'D' => 'Standard Query Language'
        ],
        'correct_answer' => 'C'
    ],
    [
        'id' => 8,
        'question' => 'In PHP, all variables start with which symbol?',
        'options' => [
            'A' => '!',
            'B' => '$',
            'C' => '&',
            'D' => '#'
        ],
        'correct_answer' => 'B'
    ],
    [
        'id' => 9,
        'question' => 'Which HTTP status code signifies "Not Found"?',
        'options' => [
            'A' => '200',
            'B' => '403',
            'C' => '404',
            'D' => '500'
        ],
        'correct_answer' => 'C'
    ],
    [
        'id' => 10,
        'question' => 'What is the correct way to add a comment in PHP?',
        'options' => [
            'A' => '<!-- comment -->',
            'B' => '/* comment */',
            'C' => '// comment',
            'D' => 'Both B and C'
        ],
        'correct_answer' => 'D'
    ]
];
?>
