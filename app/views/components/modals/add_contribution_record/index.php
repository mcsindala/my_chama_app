<?php
require_once __DIR__ . "/../../../../core/bootstrap.php";
?>

<form action="<?= BASE_URL ?>/app/controllers/contributions/add_contribution_record.php" id="recordModal" class="recordModal" method="post">
    <div class="header">
        <div class="text">
            <h2>Record Contribution Payment</h2>
            <!-- <p>Fill in the details below. Interest Rate is 10%</p> -->
        </div>
        <div class="icon" id="closeRecord">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/close-red.png">
        </div>

    </div>

    <div class="record-details">

        <div class="input-grp">
            <label for="member">Member*</label>
            <input type="text" name="member">
        </div>
        <div class="input-grp">
            <label for="amount">Amount*</label>
            <input type="number" name="amount">
        </div>
        <div class="input-grp">
            <label for="amount">Payment Method*</label>
            <select name="payment-method" id="payment-method">
                <option value="">Select method</option>
                <option value="M-Pesa">M-Pesa</option>
                <option value="Cash">Cash</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>
        <div class="input-grp">
            <label for="reference">Reference(Optional)</label>
            <input type="text" name="reference" placeholder="TLIIJ19T2R">
        </div>
    </div>

    <div class="footer">
        <button name="cancel" type="button" id="cancelRecord">Cancel</button>
        <button name="submit" type="submit">Submit Application</button>
    </div>
</form>

<div class="overlay" id="recordOverlay"></div>