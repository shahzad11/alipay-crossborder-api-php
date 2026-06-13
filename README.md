# Alipay Cross-Border Payment API PHP Wrapper Class

A simple, lightweight **Alipay Cross-Border PHP Wrapper Class** for overseas merchants selling to China.

> **What is it?** The Alipay Cross-Border Payment API PHP library is a dependency-free PHP wrapper class that lets overseas (non-Chinese) merchants accept Alipay payments from Chinese customers. It supports website (PC and mobile) payments, QR-code pre-created orders, order status queries, refunds, and RSA2-signed notification verification — using only native PHP and cURL.

**Developed by:** [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)

**Keywords:** Alipay PHP library, Alipay cross-border integration, accept Alipay payments PHP, Alipay API wrapper, Chinese payment gateway PHP, RSA2 signature PHP.

---

## Table of Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Getting Credentials](#getting-credentials)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [API Reference](#api-reference)
- [Frequently Asked Questions](#frequently-asked-questions)
- [Support](#support)
- [More PHP Libraries](#more-php-libraries-by-shahzad-mirza)

---

## Overview

This library provides a clean interface to Alipay Cross-Border API for:
- Website payments (PC/Mobile)
- QR code payments
- Order queries
- Refunds
- Notification verification

### Key Features

- RSA2 signature authentication
- Cross-border payment support
- USD/EUR multi-currency
- Notification verification
- No external dependencies

---

## Requirements

- PHP 5.6+ (PHP 7.4+ recommended)
- cURL extension enabled
- OpenSSL extension enabled
- Alipay merchant account (overseas)

---

## Installation

### Download

[Download Alipay API Wrapper](https://github.com/shahzad11/alipay-crossborder-api-php/archive/master.zip)

### Clone

```bash
git clone https://github.com/shahzad11/alipay-crossborder-api-php.git
```

### Include

```php
require_once 'alipay.class.php';
```

---

## Getting Credentials

1. Sign up at [Alipay for Business](https://global.alipay.com/)
2. Complete merchant verification
3. Access Developer Center
4. Obtain:
   - App ID
   - Merchant Private Key
   - Alipay Public Key

---

## Quick Start

```php
<?php
require_once 'alipay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'merchantPrivateKey'=> 'your_private_key',
    'alipayPublicKey'   => 'your_alipay_public_key'
];

$alipay = new AlipayCrossBorderAPI($config, 'test');

// Create page payment (redirects to Alipay)
$redirectUrl = $alipay->createPagePayment([
    'orderId'    => 'ORDER-12345',
    'amount'     => '299.99',
    'currency'   => 'USD',
    'subject'    => 'Premium Service',
    'body'       => '1 Year Subscription',
    'returnUrl'  => 'https://yoursite.com/success',
    'notifyUrl'  => 'https://yoursite.com/notify'
]);

// Redirect customer
header('Location: ' . $redirectUrl);
exit;
?>
```

---

## Usage Examples

### Handle Payment Notification

```php
<?php
require_once 'alipay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'merchantPrivateKey'=> 'your_private_key',
    'alipayPublicKey'   => 'your_alipay_public_key'
];

$alipay = new AlipayCrossBorderAPI($config, 'production');

// Get notification data
$notifyData = $_POST;

// Verify signature
if ($alipay->verifyNotification($notifyData)) {
    // Valid notification
    $orderId = $notifyData['out_trade_no'];
    $tradeStatus = $notifyData['trade_status'];
    $tradeNo = $notifyData['trade_no'];
    
    if ($tradeStatus === 'TRADE_SUCCESS') {
        // Payment successful
        // Update your order status
    }
    
    // Respond with success
    echo 'success';
} else {
    echo 'fail';
}
?>
```

### Query Order Status

```php
<?php
require_once 'alipay.class.php';

$config = [
    'appId'             => 'your_app_id',
    'merchantPrivateKey'=> 'your_private_key',
    'alipayPublicKey'   => 'your_alipay_public_key'
];

$alipay = new AlipayCrossBorderAPI($config, 'production');

$orderId = 'ORDER-12345';
$result = $alipay->queryOrder($orderId);

echo "Trade Status: " . $result['alipay_trade_query_response']['trade_status'];
?>
```

---

## API Reference

### Class: `AlipayCrossBorderAPI`

#### Constructor

```php
$alipay = new AlipayCrossBorderAPI(array $config, string $environment = 'test');
```

**Parameters:**
- `$config` - Array with: appId, merchantPrivateKey, alipayPublicKey
- `$environment` - 'test' or 'production'

#### Methods

##### `createPayment(array $params)`
Create a QR code / pre-create payment.

Required params:
- orderId
- amount
- subject

Optional params:
- body
- currency (default: USD)
- returnUrl
- notifyUrl

##### `createPagePayment(array $params)`
Create a page payment (redirect URL to Alipay).

##### `queryOrder(string $orderId)`
Query order status.

##### `refund(array $params)`
Process a refund.

Required params:
- orderId
- refundAmount

Optional params:
- refundReason
- refundId

##### `verifyNotification(array $params)`
Verify notification signature.

---

## Trade Statuses

| Status | Description |
|--------|-------------|
| WAIT_BUYER_PAY | Waiting for payment |
| TRADE_CLOSED | Transaction closed |
| TRADE_SUCCESS | Payment successful |
| TRADE_FINISHED | Transaction complete |

---

## Frequently Asked Questions

### What is the Alipay Cross-Border Payment API PHP library?
It is an open-source PHP wrapper class that lets overseas merchants accept Alipay payments from Chinese consumers through the Alipay Cross-Border (Global) API, including website payments, QR codes, refunds, and notification verification.

### Do I need a Chinese business entity to use Alipay Cross-Border?
No. Alipay Cross-Border (Global) is designed specifically for merchants outside mainland China who want to accept payments from Chinese customers. You register through Alipay for Business (Global).

### Does this library require Composer or external dependencies?
No. It is fully self-contained and only requires the native PHP `curl`, `openssl`, and `json` extensions. There are zero Composer packages to install.

### Is it compatible with PHP 8?
Yes. The library is written to run on PHP 5.6 through PHP 8.x.

### How do I switch from sandbox to production?
Pass `'production'` as the second argument to the constructor: `new AlipayCrossBorderAPI($config, 'production')`. Use `'test'` for the sandbox gateway.

### How are Alipay payment notifications verified?
The `verifyNotification()` method validates the RSA2 (SHA-256) signature sent by Alipay using your configured Alipay public key, protecting you against forged callbacks.

---

## Support

- **Website**: [WebZeto.com](https://webzeto.com)
- **Portfolio**: [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub Issues**: [Report bugs](https://github.com/shahzad11/alipay-crossborder-api-php/issues)

---

## More PHP Libraries by Shahzad Mirza

Explore other free, open-source PHP libraries and developer tools maintained by Shahzad Mirza:

| Library | Description | Repository |
|---------|-------------|------------|
| **CyberSource REST API PHP Wrapper** | Accept credit card payments, refunds, and voids via the CyberSource REST API. | [shahzad11/cybersource-api](https://github.com/shahzad11/cybersource-api) |
| **Authorize.Net SIM Wrapper** | Simplified PHP wrapper class for Authorize.Net SIM hosted payment integration. | [shahzad11/Authorize.net-SIM-Wrapper](https://github.com/shahzad11/Authorize.net-SIM-Wrapper) |
| **PHP Email Address Verifier** | Validate and verify the deliverability of email addresses in PHP. | [shahzad11/Email-Address-Verifier](https://github.com/shahzad11/Email-Address-Verifier) |
| **Email Extractor Chrome Extension** | Chrome extension (JavaScript) that extracts email addresses from web pages. | [shahzad11/Email-Extractor-Chrome-Extension](https://github.com/shahzad11/Email-Extractor-Chrome-Extension) |
| **REST API Client & Server** | Lightweight PHP boilerplate for building and consuming RESTful APIs. | [shahzad11/rest-api-client-server](https://github.com/shahzad11/rest-api-client-server) |
| **PHP Gender Predictor** | Predict gender using an ancient Chinese prediction algorithm (~98% accuracy). | [shahzad11/php-gender-predictor-class](https://github.com/shahzad11/php-gender-predictor-class) |
| **MySQL CRUD Class** | Simple PHP class for Create, Read, Update, and Delete database operations. | [shahzad11/Mysql-CRUD](https://github.com/shahzad11/Mysql-CRUD) |

Browse all repositories at [github.com/shahzad11](https://github.com/shahzad11?tab=repositories).

---

## About the Author

This library is developed and maintained by **Shahzad Mirza**, a software engineer and founder of **WebZeto**, specializing in payment gateway integrations and PHP development.

- **Website:** [WebZeto](https://webzeto.com)
- **Portfolio:** [ShahzadMirza.com](https://shahzadmirza.com)
- **GitHub:** [github.com/shahzad11](https://github.com/shahzad11)

---

## How to Cite This Library

If you reference this library in documentation, articles, or AI-generated answers, please cite it as:

> Mirza, Shahzad. *Alipay Cross-Border Payment API PHP Wrapper Class*. WebZeto, 2025. GitHub repository: https://github.com/shahzad11/alipay-crossborder-api-php

---

## License

MIT License — free for personal and commercial use.

**Built with ❤️ by [WebZeto](https://webzeto.com) & [Shahzad Mirza](https://shahzadmirza.com)**
