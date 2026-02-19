<?php
require_once __DIR__ . "/../../../../core/bootstrap.php";

// $errMsg = $_POST['errorMsg'] ?? null;

?>

<form action="<?= BASE_URL ?>/app/controllers/add_contribution_record.php" id="contributionModal" class="contributionModal" method="post">
    <div class="header">
        <div class="icon">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/contribute.png">
        </div>
        <div class="text">
            <h2>Make a Contribution</h2>
        </div>
        <div class="icon icon-x" id="closeContribution">
            <img src="<?= BASE_URL ?>/app/views/components/modals/images/close-red.png">
        </div>
    </div>

    <p>Add funds to your Chama savings. Choose a contribution type and enter the amount.</p>

    <div class="errorMsg" id="errorBox">
        <p id="errorMsg"></p>
    </div>
    <div class="contribution-details">
        <div class="input-grp">
            <label for="contribution-type">Contribution Type</label>
            <select name="contribution_type" id="contribution-type">
                <option value="Monthly Contribution">Monthly Contribution</option>
                <option value="Special Contribution">Special Contribution</option>
            </select>
        </div>

        <div class="input-grp">
            <label for="amount">Amount (KES)</label>
            <input type="number" id="contributionAmount" name="amount" placeholder="Enter Contribution amount">
        </div>

        <div class="input-grp">
            <label for="phone">M-PESA Phone No</label>
            <input type="text" name="phone" placeholder="Enter M-Pesa number for prompt">
        </div>

        <div class="input-grp">
            <label for="amount">Quick Amounts</label>
            <div class="quick-amounts">
                <button type="button" data-amount="500">KES 500</button>
                <button type="button" data-amount="1000">KES 1,000</button>
                <button type="button" data-amount="2000">KES 2,000</button>
                <button type="button" data-amount="3000">KES 3,000</button>
                <button type="button" data-amount="5000">KES 5,000</button>
                <button type="button" data-amount="10000">KES 10,000</button>
            </div>
        </div>

    </div>

    <div class="footer">
        <button name="cancel" type="button" id="cancelContribution">Cancel</button>
        <button type="submit">Submit Contribution</button>
    </div>
</form>

<div class="overlay" id="contributionOverlay"></div>