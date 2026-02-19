<?php
require_once __DIR__ . "/../core/bootstrap.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loan_amount'])) {

    $userId = $_SESSION['user']['user_id'];
    $principal = (float) $_POST['loan_amount'];
    $duration = (int) filter_var($_POST['duration'], FILTER_SANITIZE_NUMBER_INT);
    $reason = trim($_POST['reason']);

    if ($principal < 1000 || $principal > 100000) {
        die("Invalid loan amount");
    }

    $interestRate = 10;
    $interestAmount = $principal * ($interestRate / 100);
    $totalPayable = $principal + $interestAmount;

    $dueDate = date('Y-m-d', strtotime("+$duration months"));

    $stmt = $conn->prepare(
        "INSERT INTO loans (
                            user_id,
                            principal,
                            interest_rate,
                            interest_amount,
                            total_payable,
                            duration_months,
                            due_date,
                            status,
                            reason
                        )
                        VALUES (
                            :user_id, 
                            :principal, 
                            :interest_rate, 
                            :interest_amount, 
                            :total_payable, 
                            :duration_months, 
                            :due_date, 
                            'pending', 
                            :reason)
                "
    );

    $stmt->execute([
        ':user_id' => $userId,
        ':principal' => $principal,
        ':interest_rate' => $interestRate,
        ':interest_amount' => $interestAmount,
        ':total_payable' => $totalPayable,
        ':duration_months' => $duration,
        ':due_date' => $dueDate,
        ':reason' => $reason
    ]);

    header("Location: " . BASE_URL . "/app/views/member/loans/loans.php");
    exit;
} else {
    header("Location: " . BASE_URL . "/app/views/member/dashboard/index.php");
    exit;
}
