<?php
require_once __DIR__ . "/../core/bootstrap.php";

$errMsg = null;

//Check if a user looged in
if (!isset($_SESSION["user"]["user_id"])) {
    header("Location: " . BASE_URL . "/public/login.php");
    exit;
}

//Check if the logged in user has the correct role
if ($_SESSION["user"]["role"] !== "member") {
    $errMsg = "Action denied! Unauthorized user access";
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST["contribution_type"]) || empty($_POST["amount"]) || empty($_POST["phone"])) {
        $errMsg = "Please fill out all required fields";
        exit;
    }

    // Collect Data
    $user_id = $_SESSION['user']['user_id'];
    $recorded_by = $_SESSION['user']['first_name'] . " " . $_SESSION["user"]["last_name"];
    $contribution_type = $_POST['contribution_type'] ?? null;
    $amount = $_POST['amount'] ?? null;
    $phone = $_POST['phone'] ?? null;

    $source = $_SESSION["user"]["role"];



    if ($amount <= 0) {
        $errMsg = "Invalid amount";
        exit;
    }


    $sql = "INSERT INTO contributions
            (
                user_id, 
                source, 
                amount, 
                contribution_type, 
                method, 
                reference, 
                status, 
                contribution_date, 
                created_at, 
                recorded_by
            )
            
            VALUES
            (
                :user_id,
                :source,
                :amount,
                :contribution_type,
                'm-pesa',
                '--',
                'completed',
                CURDATE(),
                CURRENT_TIMESTAMP(),
                :recorded_by
            )";

    $formData = [
        ":contribution_type" => $contribution_type,
        ":amount" => $amount,
        ":recorded_by" => $recorded_by,
        ":user_id" => $user_id,
        ":source" => $source
    ];

    $stmt = $conn->prepare($sql);
    $stmt->execute($formData);


    $contributionId = $conn->lastInsertId();

    //INSERT INTO TRANSACTIONS
    $transactionStmt = $conn->prepare(
        "INSERT INTO transactions
        (
            user_id,
            actor_id,
            type,
            related_id,
            related_table,
            amount,
            status,
            description,
            direction,
            transaction_date,
            created_at
        )
        
        VALUES
        (
            :user_id,
            :actor_id,
            'contribution',
            :related_id,
            'contributions',
            :amount,
            'completed',
            :description,
            'in',
            CURDATE(),
            CURRENT_TIMESTAMP()
        )"
    );
    $transactionStmt->execute(
        [
            ':user_id' => $user_id,
            ':actor_id' => $recorded_by,
            ':related_id' => $contributionId,
            ':amount' => $amount,
            ':description' => $contribution_type
        ]
    );

    header("Location: " . BASE_URL . "/app/views/member/contributions/contributions.php");
    exit;
} else {
    header("Location: " . BASE_URL . "/app/views/member/dashboard/index.php");
    exit;
}













/*
|--------------------------------------------------------------------------
| 1. Check login
|--------------------------------------------------------------------------
*/
// if (!isset($_SESSION['user']['user_id'])) {
//     header("Location: " . BASE_URL . "/public/login.php");
//     exit;
// }

/*
|--------------------------------------------------------------------------
| 2. Check role
|--------------------------------------------------------------------------
*/
// if ($_SESSION['user']['role'] !== 'member') {
//     die("Unauthorized access");
// }

/*
|--------------------------------------------------------------------------
| 3. Only POST
|--------------------------------------------------------------------------
// */
// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     header("Location: " . BASE_URL . "/app/views/member/dashboard/index.php");
//     exit;
// }

/*
|--------------------------------------------------------------------------
| 4. Collect data
|--------------------------------------------------------------------------
*/
// $user_id = $_SESSION['user']['user_id'];
// $recorded_by = $_SESSION['user']['user_id'];
// $contribution_type = $_POST['contribution_type'] ?? null;
// $amount = $_POST['amount'] ?? null;
// $phone = $_POST['phone'] ?? null;

/*
|--------------------------------------------------------------------------
| 5. Validate
|--------------------------------------------------------------------------
*/
// if (!$contribution_type || !$amount || !$phone) {
//     die("All fields are required");
// }

// if ($amount <= 0) {
//     die("Invalid amount");
// }

/*
|--------------------------------------------------------------------------
| 6. Insert
|--------------------------------------------------------------------------
*/
// $sql = "
// INSERT INTO contributions
// (
//     user_id,
//     recorded_by,
//     source,
//     amount,
//     contribution_type,
//     method,
//     reference,
//     status,
//     contribution_date,
//     created_at
// )
// VALUES
// (
//     :user_id,
//     :recorded_by,
//     'member',
//     :amount,
//     :contribution_type,
//     'M-Pesa',
//     '-',
//     'Pending',
//     CURDATE(),
//     CURRENT_TIMESTAMP
// )
// ";

// $data = [
//     ':user_id' => $user_id,
//     ':recorded_by' => $recorded_by,
//     ':amount' => $amount,
//     ':contribution_type' => $contribution_type
// ];

// $stmt = $conn->prepare($sql);
// $stmt->execute($data);

/*
|--------------------------------------------------------------------------
| 7. Redirect back
|--------------------------------------------------------------------------
*/
// header("Location: " . BASE_URL . "/app/views/member/contributions/contributions.php");
// exit;
