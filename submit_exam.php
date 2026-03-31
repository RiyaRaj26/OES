<?php
require_once 'config.php';
check_auth('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['exam_id'])) {
    redirect('student_dashboard.php');
}

$exam_id = (int) $_POST['exam_id'];
$student_id = $_SESSION['user_id'];

// Prevent duplicate submission
$stmt = $pdo->prepare("SELECT id FROM results WHERE exam_id = ? AND student_id = ?");
$stmt->execute([$exam_id, $student_id]);
if ($stmt->fetch()) {
    redirect("student_dashboard.php");
}

// Fetch exam details
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

if (!$exam || !$exam['is_active']) {
    die("Invalid or inactive exam.");
}

// Fetch all questions for this exam
$stmt = $pdo->prepare("SELECT id, correct_option FROM questions WHERE exam_id = ?");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_questions = count($questions);
$correct_answers = 0;
$student_answers_data = [];

foreach ($questions as $q) {
    $q_id = $q['id'];
    $selected = isset($_POST["q_$q_id"]) ? $_POST["q_$q_id"] : null;
    $is_correct = ($selected === $q['correct_option']) ? 1 : 0;

    if ($is_correct) {
        $correct_answers++;
    }

    $student_answers_data[] = [
        'q_id' => $q_id,
        'selected' => $selected,
        'is_correct' => $is_correct
    ];
}

$score = $total_questions > 0 ? ($correct_answers / $total_questions) * 100 : 0;
$passed = $score >= $exam['passing_score'] ? 1 : 0;

try {
    $pdo->beginTransaction();

    // Insert into results
    $stmt = $pdo->prepare("INSERT INTO results (student_id, exam_id, total_questions, correct_answers, score, passed) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $exam_id, $total_questions, $correct_answers, $score, $passed]);

    $result_id = $pdo->lastInsertId();

    // Insert into student_answers
    $stmt = $pdo->prepare("INSERT INTO student_answers (result_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?)");
    foreach ($student_answers_data as $ans) {
        $stmt->execute([$result_id, $ans['q_id'], $ans['selected'], $ans['is_correct']]);
    }

    $pdo->commit();
    redirect("exam_result.php?id=$result_id");
} catch (Exception $e) {
    $pdo->rollBack();
    die("Error submitting exam: " . $e->getMessage());
}
?>