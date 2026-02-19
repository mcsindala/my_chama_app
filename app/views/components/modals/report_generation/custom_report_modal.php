<?php
require_once __DIR__ . "/../../../../core/bootstrap.php";
?>


<form action="" id="popup-box" class="popup-box" method="post">
    <div class="header">
        <div class="icon">
            <!-- <img src="/report_generation/ai-text-generation-blue.png"> -->
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/ai-text-generation-blue.png">
        </div>
        <div class="text">
            <h2>Generate Custom Report</h2>
        </div>
        <div class="icon" id="closeBtn">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/close-red.png">
        </div>
    </div>

    <div class="report-details">
        <div class="input-grp">
            <label for="report-type">Report Type*</label>
            <select name="report-type" id="report-type">
                <option value="">Choose Type</option>
                <option value="Contributions Report">Contributions Report</option>
                <option value="Loans Report">Loans Report</option>
                <option value="Members Report">Members Report</option>
                <option value="Fines Report">Fines Report</option>
                <option value="Financial Statement">Financial Statement</option>
                <option value="M-Pesa Transactions">M-Pesa Transactions</option>
            </select>
        </div>

        <div class="input-grp dates">
            <div class="date">
                <label for="from-date">From Date*</label>
                <input name="from-date" type="date" placeholder="Pick date">
            </div>
            <div class="date">
                <label for="to-date">To Date*</label>
                <input name="to-date" type="date" placeholder="Pick date">
            </div>
        </div>

        <div class="input-grp">
            <label for="format">Format*</label>
            <select name="format" id="format">
                <option value="">Select Format</option>
                <option value="Excel Spreadsheet">Excel Spreadsheet</option>
                <option value="PDF Document">PDF Document</option>
            </select>
        </div>
    </div>

    <div class="footer">
        <button name="cancel" id="cancelBtn" type="button">Cancel</button>
        <button name="submit" type="submit">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/generate.png">
            Generate Report
        </button>
    </div>
</form>

<div class="overlay"></div>
<!-- <button id="btn">Toggle</button> -->