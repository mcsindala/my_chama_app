<?php
require_once __DIR__ . "/../../../../core/bootstrap.php";
?>

<form action="<?= BASE_URL ?>/app/controllers/loanController.php" id="loanModal" class="loanModal" method="post">
    <div class="header">
        <div class="text">
            <h2>Request a Loan</h2>
            <p>Fill in the details below. Interest Rate is 10%</p>
        </div>
        <div class="icon" id="closeLoan">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/close-red.png">
        </div>
    </div>

    <div class="loan-details">
        <div class="input-grp">
            <label for="loan_amount">Loan Amount (KES)</label>
            <input type="number" name="loan_amount" min="1000" max="100000" placeholder="Enter loan amount">
            <span>Min: KES 1,000 | Max: Kes 100,000</span>
        </div>

        <div class="input-grp">
            <label for="duration">Repayment Period</label>
            <select name="duration" id="duration">
                <option value="select period">Select Period</option>
                <option value="1-Month">1 Month</option>
                <option value="2-Months">2 Months</option>
                <option value="3-Months">3 Months</option>
                <option value="4-Months">4 Months</option>
                <option value="5-Months">5 Months</option>
                <option value="6-Months">6 Months</option>
            </select>
        </div>

        <div class="input-grp">
            <label for="reason">Reason for Loan Application</label>
            <textarea rows="4" name="reason" id="reason" placeholder="Give a valid reason why you are applying for a loan"></textarea>
        </div>
    </div>

    <div class="footer">
        <button name="cancel" type="button" id="cancelLoan">Cancel</button>
        <button name="submit" type="submit">Submit Application</button>
    </div>
</form>

<div class="overlay" id="loanOverlay"></div>
<!-- <button id="btn">Toggle</button> -->