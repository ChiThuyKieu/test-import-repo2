<?php
<form method="POST" action="" id="addCardForm" class="infor" style="display: none; margin-right: 10%;">
    <div id="messageBox" style="display: none; margin-bottom: 10px;"></div> <!-- Thông báo lỗi -->
    <p>USING WALLET:</p>
    <select name="type_name" class="text_box" style="box-shadow:none" required>
        <option value="">-- Choose Wallet Type --</option>
        <option value="MOMO">MOMO</option>
        <option value="VNPAY">VNPAY</option>
    </select>

    <p>PHONE NUMBER:</p>
    <input type="text" name="number" class="text_box" required placeholder="Enter phone number">

    <p>BALANCE:</p>
    <input type="number" name="balance" class="text_box" step="0.01" required>

    <input type="hidden" name="add_wallet" value="1">

    <div class="button-row">
        <button type="submit" class="add_button">Add Wallet</button>
        <button type="button" id="cancelAdd" class="add_button cancel">Cancel</button>
    </div>
</form>