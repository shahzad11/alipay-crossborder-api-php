<?php
/**
 * Alipay Cross-Border API - Example Usage
 */

require_once 'alipay.class.php';

// Configuration
$config = [
    'appId'             => 'your_app_id_here',
    'merchantPrivateKey'=> 'your_private_key_here',
    'alipayPublicKey'   => 'your_alipay_public_key_here'
];

$environment = 'test';

// ==================== EXAMPLE 1: Create Page Payment ====================
try {
    echo "=== Example 1: Create Page Payment ===\n\n";
    
    $alipay = new AlipayCrossBorderAPI($config, $environment);
    
    $redirectUrl = $alipay->createPagePayment([
        'orderId'    => 'ORDER-' . time(),
        'amount'     => '299.99',
        'currency'   => 'USD',
        'subject'    => 'Premium Service Subscription',
        'body'       => '1 Year Premium Service for Business',
        'returnUrl'  => 'https://yoursite.com/payment/success',
        'notifyUrl'  => 'https://yoursite.com/payment/notify'
    ]);
    
    echo "✓ Payment URL Generated\n";
    echo "  → Redirect customer to:\n";
    echo "  " . $redirectUrl . "\n\n";
    
    // In production, redirect:
    // header('Location: ' . $redirectUrl);
    // exit;
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 2: Create QR Code Payment ====================
try {
    echo "=== Example 2: Create QR Code Payment ===\n\n";
    
    $alipay = new AlipayCrossBorderAPI($config, $environment);
    
    $response = $alipay->createPayment([
        'orderId'    => 'QR-' . time(),
        'amount'     => '199.99',
        'currency'   => 'USD',
        'subject'    => 'Product Purchase',
        'body'       => 'Product #12345',
        'returnUrl'  => 'https://yoursite.com/success',
        'notifyUrl'  => 'https://yoursite.com/notify'
    ]);
    
    if (isset($response['alipay_acquire_precreate_response'])) {
        $resp = $response['alipay_acquire_precreate_response'];
        if ($resp['code'] === '10000') {
            echo "✓ QR Code Payment Created\n";
            echo "  QR Code: " . $resp['qr_code'] . "\n";
            echo "  Out Trade No: " . $resp['out_trade_no'] . "\n\n";
        } else {
            echo "✗ Failed: " . $resp['msg'] . "\n\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 3: Query Order ====================
try {
    echo "=== Example 3: Query Order Status ===\n\n";
    
    $alipay = new AlipayCrossBorderAPI($config, $environment);
    
    $orderId = 'your_order_id_here';
    
    $response = $alipay->queryOrder($orderId);
    
    if (isset($response['alipay_trade_query_response'])) {
        $resp = $response['alipay_trade_query_response'];
        echo "Order Status:\n";
        echo "  Code: " . $resp['code'] . "\n";
        echo "  Trade Status: " . $resp['trade_status'] . "\n";
        echo "  Total Amount: " . $resp['total_amount'] . "\n";
        echo "  Trade No: " . $resp['trade_no'] . "\n\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 4: Refund ====================
try {
    echo "=== Example 4: Process Refund ===\n\n";
    
    $alipay = new AlipayCrossBorderAPI($config, $environment);
    
    $response = $alipay->refund([
        'orderId'       => 'your_order_id_here',
        'refundAmount'  => '50.00',
        'refundReason'  => 'Customer request - partial refund',
        'refundId'      => 'REFUND-' . time()
    ]);
    
    if (isset($response['alipay_trade_refund_response'])) {
        $resp = $response['alipay_trade_refund_response'];
        if ($resp['code'] === '10000') {
            echo "✓ Refund Processed\n";
            echo "  Refund Fee: " . $resp['refund_fee'] . "\n";
            echo "  Trade No: " . $resp['trade_no'] . "\n\n";
        } else {
            echo "✗ Refund Failed: " . $resp['msg'] . "\n\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// ==================== EXAMPLE 5: Verify Notification ====================
echo "=== Example 5: Verify Notification (Example) ===\n\n";

// Simulated notification data
$notifyData = [
    'gmt_create'          => '2024-01-15 10:30:00',
    'charset'             => 'UTF-8',
    'seller_email'        => 'merchant@example.com',
    'subject'             => 'Product Purchase',
    'sign'                => 'generated_signature_here',
    'buyer_id'            => '2088000000000000',
    'invoice_amount'      => '299.99',
    'notify_id'           => 'notify_id_here',
    'fund_bill_list'      => '[{"amount":"299.99","fundChannel":"ALIPAYACCOUNT"}]',
    'notify_type'         => 'trade_status_sync',
    'trade_status'        => 'TRADE_SUCCESS',
    'receipt_amount'      => '299.99',
    'app_id'              => 'your_app_id',
    'buyer_pay_amount'    => '299.99',
    'sign_type'           => 'RSA2',
    'seller_id'           => 'seller_id_here',
    'gmt_payment'         => '2024-01-15 10:30:05',
    'notify_time'         => '2024-01-15 10:30:10',
    'version'             => '1.0',
    'out_trade_no'        => 'ORDER-12345',
    'total_amount'        => '299.99',
    'trade_no'            => 'trade_no_here',
    'auth_app_id'         => 'your_app_id',
    'buyer_logon_id'      => 'buyer@example.com',
    'point_amount'        => '0.00'
];

try {
    $alipay = new AlipayCrossBorderAPI($config, $environment);
    
    // Verify notification
    // $isValid = $alipay->verifyNotification($notifyData);
    
    echo "Notification Data Structure:\n";
    echo "  Order ID: " . $notifyData['out_trade_no'] . "\n";
    echo "  Trade Status: " . $notifyData['trade_status'] . "\n";
    echo "  Amount: " . $notifyData['total_amount'] . "\n";
    echo "  Trade No: " . $notifyData['trade_no'] . "\n";
    echo "\n  To verify: \$alipay->verifyNotification(\$_POST)\n";
    echo "  If valid, respond with: echo 'success';\n\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

echo "=== End of Examples ===\n";
?>
