<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        if($_SESSION['user'] == ''){
            header("location: login.php?error=accessdenied");
            exit();
        }          
    }
    require_once "utils/session.validator.php";
    require_once "includes/functions.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/homepage/logo.jpg">
    <title>Kopi Cold Brew — Void Transaction</title>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" href="css/main/void.css<?php echo "?".time()?>">
    <script src="js/server.js<?php echo "?".time()?>"></script>
    <script src="js/void.js<?php echo "?".time()?>"></script>
    <script src="js/utils/error.js<?php echo "?".time()?>"></script>
</head>
<body>
    <div class="void-page">

        <!-- Header -->
        <div class="void-header">
            <button onclick="window.location.href='pos.php'" class="back-button">
                <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Back to POS
            </button>
            <div class="void-header-title">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <h1>Void Transaction</h1>
            </div>
            <button class="void-action-btn" onclick="openVoidModal()">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Void Selected
            </button>
        </div>

        <div class="void-body">

            <!-- Transaction List -->
            <div class="void-left">
                <div class="void-search-bar">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="void-search" placeholder="Search by Reference ID or Date..." oninput="filterVoidList(this.value)">
                </div>

                <div class="void-list" id="void-list">
                    <?php
                        $sql = "SELECT reference_id, purchase_date, product_name, product_quantity, product_sales FROM sales WHERE void = 0 ORDER BY purchase_date DESC";
                        $result = mysqli_query($conn, $sql);

                        $grouped = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $ref = $row['reference_id'];
                            if (!isset($grouped[$ref])) {
                                $grouped[$ref] = [
                                    'date'     => $row['purchase_date'],
                                    'total'    => 0,
                                    'products' => []
                                ];
                            }
                            $grouped[$ref]['total']      += floatval($row['product_sales']);
                            $grouped[$ref]['products'][] = [
                                'name'     => $row['product_name'],
                                'qty'      => $row['product_quantity'],
                                'subtotal' => $row['product_sales']
                            ];
                        }

                        if (empty($grouped)) {
                            echo '<div class="void-empty">No active transactions to void.</div>';
                        } else {
                            foreach ($grouped as $refId => $data) {
                                $productCount   = count($data['products']);
                                $totalFormatted = number_format($data['total'], 2);
                                $dateFormatted  = $data['date'];
                                echo "
                                <div class='void-card' data-ref='$refId' data-date='$dateFormatted' onclick='selectVoidCard(this)'>
                                    <div class='void-card-radio'>
                                        <input type='radio' name='reference-id' value='$refId' id='ref_$refId' onclick='event.stopPropagation()'>
                                    </div>
                                    <div class='void-card-body'>
                                        <div class='void-card-header'>
                                            <span class='void-ref-id'>#$refId</span>
                                            <span class='void-total'>Php $totalFormatted</span>
                                        </div>
                                        <div class='void-card-meta'>
                                            <span class='void-date'>$dateFormatted</span>
                                            <span class='void-item-count'>$productCount item(s)</span>
                                        </div>
                                        <div class='void-products-list'>
                                            <table>
                                                <thead><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr></thead>
                                                <tbody>";
                                                foreach ($data['products'] as $p) {
                                                    $pName = htmlspecialchars($p['name']);
                                                    $pQty  = $p['qty'];
                                                    $pSub  = number_format(floatval($p['subtotal']), 2);
                                                    echo "<tr><td>$pName</td><td>$pQty</td><td>Php $pSub</td></tr>";
                                                }
                                echo "          </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>";
                            }
                        }
                    ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Admin Authorization Modal -->
    <div id="void-auth-modal" class="void-modal-overlay" style="display:none;">
        <div class="void-modal-box">
            <div class="void-modal-header">
                <div class="void-modal-header-icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div>
                    <h2>Admin Authorization</h2>
                    <p class="void-auth-subtitle">Enter admin credentials to confirm void.</p>
                </div>
                <button class="void-modal-close" onclick="closeVoidModal()">
                    <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="void-selected-info">
                <span class="void-selected-label">Voiding Transaction</span>
                <span class="void-selected-ref" id="selected-ref-display">None selected</span>
            </div>

            <label class="void-input-label" for="void-username">Admin Username</label>
            <input type="text" id="void-username" name="username" placeholder="Enter admin username" autocomplete="off">

            <label class="void-input-label" for="void-password">Password</label>
            <input type="password" id="void-password" name="password" placeholder="Enter password">

            <div class="void-modal-actions">
                <button class="void-modal-cancel-btn" onclick="closeVoidModal()">Cancel</button>
                <button class="void-submit-btn" onclick="voidAnItem()">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    Void Transaction
                </button>
            </div>
        </div>
    </div>
</body>
</html>