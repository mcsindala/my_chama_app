<?php
require_once __DIR__ . "/../../../config/config.php";
require_once BASE_PATH . "/app/views/layouts/sidebar/admin_sidebar/index.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/app/views/components/modals/report_generation/custom_report_modal.css">
    <script src="<?= BASE_URL ?>/app/views/layouts/sidebar/sidebar.js" defer></script>
    <script src="<?= BASE_URL ?>/app/views/components/modals/report_generation/custom_report_modal.js" defer></script>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>

<body>
    <section class="report-body">
        <div class="top">
            <div class="text">
                <h2>Reports</h2>
                <p>Generate and download chama reports</p>
            </div>
            <div class="add-report" id="customReport">
                <button>
                    <img src="<?= BASE_URL ?>/app/views/admin/reports/images/plus.png">
                    Custom Report
                </button>
            </div>
        </div>

        <div class="main">
            <div class="report-card">
                <div class="header">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/wallet-blue.png">
                    </div>
                    <div class="text">
                        <h2>Monthly Contribution Report</h2>
                        <p>Summary of all contributions for the month</p>
                    </div>
                    <div class="date-section">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/calendar.png">
                        <p>January 2025</p>
                    </div>
                </div>

                <div class="footer">
                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/file.png">
                        </div>
                        Preview
                    </button>

                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/download.png">
                        </div>
                        Download
                    </button>
                </div>
            </div>

            <div class="report-card">
                <div class="header">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/trend.png" alt="">
                    </div>
                    <div class="text">
                        <h2>Loans Report</h2>
                        <p>Active Loans, repayments, and defaluts</p>
                    </div>
                    <div class="date-section">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/calendar.png" alt="">
                        <p>January 2025</p>
                    </div>
                </div>

                <div class="footer">
                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/file.png">
                        </div>
                        Preview
                    </button>

                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/download.png">
                        </div>
                        Download
                    </button>
                </div>
            </div>

            <div class="report-card">
                <div class="header">
                    <div class="icon">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/file-blue.png">
                    </div>
                    <div class="text">
                        <h2>Financial Statement</h2>
                        <p>Complete financial overview</p>
                    </div>
                    <div class="date-section">
                        <img src="<?= BASE_URL ?>/app/views/admin/reports/images/calendar.png">
                        <p>January 2025</p>
                    </div>
                </div>

                <div class="footer">
                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/file.png">
                        </div>
                        Preview
                    </button>

                    <button>
                        <div class="icon">
                            <img src="<?= BASE_URL ?>/app/views/admin/reports/images/download.png">
                        </div>
                        Download
                    </button>
                </div>
            </div>
        </div>
    </section>

    <?= require_once BASE_PATH . "/app/views/components/modals/report_generation/custom_report_modal.php" ?>
</body>

</html>