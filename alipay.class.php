<?php
/**
 * Alipay Cross-Border Payment API PHP Wrapper Class
 * 
 * A simple, lightweight PHP library for integrating Alipay Cross-Border payments.
 * For overseas merchants selling to Chinese customers.
 * 
 * Developed by: WebZeto (webzeto.com) & Shahzad Mirza (shahzadmirza.com)
 * 
 * @author Shahzad Mirza
 * @website https://webzeto.com
 * @portfolio https://shahzadmirza.com
 * @version 1.0.0
 * @license MIT
 */

class AlipayCrossBorderAPI {

    /**
     * Configuration Constants
     */
    const API_VERSION = '1.0';
    const SIGN_TYPE = 'RSA2';
    const GATEWAY_URL = 'https://openapi.alipay.com/gateway.do';
    const SANDBOX_GATEWAY_URL = 'https://openapi.alipaydev.com/gateway.do';

    /**
     * Merchant Configuration
     */
    private $appId;
    private $merchantPrivateKey;
    private $alipayPublicKey;
    private $gatewayUrl;
    private $environment;
    private $charset = 'UTF-8';
    private $format = 'JSON';

    /**
     * Constructor
     * 
     * @param array $config Configuration array
     * @param string $environment 'test' or 'production'
     */
    public function __construct($config = [], $environment = 'test') {
        $this->environment = strtolower($environment);
        
        $this->gatewayUrl = ($this->environment === 'production') 
            ? self::GATEWAY_URL 
            : self::SANDBOX_GATEWAY_URL;
        
        $this->appId = isset($config['appId']) ? $config['appId'] : '';
        $this->merchantPrivateKey = isset($config['merchantPrivateKey']) ? $config['merchantPrivateKey'] : '';
        $this->alipayPublicKey = isset($config['alipayPublicKey']) ? $config['alipayPublicKey'] : '';
    }
    
    /**
     * Create a payment
     */
    public function createPayment($params) {
        $bizContent = [
            'out_trade_no'  => isset($params['orderId']) ? $params['orderId'] : ('ORDER-' . time()),
            'product_code'  => 'NEW_WAP_OVERSEAS_SELLER',
            'total_fee'     => isset($params['amount']) ? $params['amount'] : '0.00',
            'subject'       => isset($params['subject']) ? $params['subject'] : 'Product Purchase',
            'body'          => isset($params['body']) ? $params['body'] : '',
            'currency'      => isset($params['currency']) ? $params['currency'] : 'USD',
            'forex_biz'     => 'FP'
        ];
        
        // Add return and notify URLs
        if (isset($params['returnUrl'])) {
            $bizContent['return_url'] = $params['returnUrl'];
        }
        if (isset($params['notifyUrl'])) {
            $bizContent['notify_url'] = $params['notifyUrl'];
        }
        
        $requestParams = $this->buildRequestParams('alipay.acquire.precreate', $bizContent);
        
        return $this->sendRequest($requestParams);
    }
    
    /**
     * Create page payment (redirect to Alipay)
     */
    public function createPagePayment($params) {
        $bizContent = [
            'out_trade_no'  => isset($params['orderId']) ? $params['orderId'] : ('ORDER-' . time()),
            'product_code'  => 'FAST_INSTANT_TRADE_PAY',
            'total_amount'  => isset($params['amount']) ? $params['amount'] : '0.00',
            'subject'       => isset($params['subject']) ? $params['subject'] : 'Product Purchase',
            'body'          => isset($params['body']) ? $params['body'] : '',
            'currency'      => isset($params['currency']) ? $params['currency'] : 'USD'
        ];
        
        if (isset($params['returnUrl'])) {
            $bizContent['return_url'] = $params['returnUrl'];
        }
        if (isset($params['notifyUrl'])) {
            $bizContent['notify_url'] = $params['notifyUrl'];
        }
        
        $requestParams = $this->buildRequestParams('alipay.trade.page.pay', $bizContent);
        
        // Build redirect URL
        return $this->gatewayUrl . '?' . http_build_query($requestParams);
    }
    
    /**
     * Query order status
     */
    public function queryOrder($orderId) {
        $bizContent = [
            'out_trade_no' => $orderId
        ];
        
        $requestParams = $this->buildRequestParams('alipay.trade.query', $bizContent);
        
        return $this->sendRequest($requestParams);
    }
    
    /**
     * Refund transaction
     */
    public function refund($params) {
        $bizContent = [
            'out_trade_no'   => isset($params['orderId']) ? $params['orderId'] : '',
            'refund_amount'  => isset($params['refundAmount']) ? $params['refundAmount'] : '0.00',
            'refund_reason'  => isset($params['refundReason']) ? $params['refundReason'] : 'Customer Request',
            'out_request_no' => isset($params['refundId']) ? $params['refundId'] : ('REFUND-' . time())
        ];
        
        $requestParams = $this->buildRequestParams('alipay.trade.refund', $bizContent);
        
        return $this->sendRequest($requestParams);
    }
    
    /**
     * Verify notification signature
     */
    public function verifyNotification($params) {
        $sign = isset($params['sign']) ? $params['sign'] : '';
        unset($params['sign'], $params['sign_type']);
        
        // Sort parameters
        ksort($params);
        
        // Build string
        $stringToSign = $this->buildSignString($params);
        
        // Verify
        return $this->verifySignature($stringToSign, $sign);
    }
    
    /**
     * Build request parameters
     */
    private function buildRequestParams($method, $bizContent) {
        $params = [
            'app_id'      => $this->appId,
            'method'      => $method,
            'format'      => $this->format,
            'charset'     => $this->charset,
            'sign_type'   => self::SIGN_TYPE,
            'timestamp'   => date('Y-m-d H:i:s'),
            'version'     => self::API_VERSION,
            'biz_content' => json_encode($bizContent)
        ];
        
        // Generate signature
        $params['sign'] = $this->generateSignature($params);
        
        return $params;
    }
    
    /**
     * Generate RSA2 signature
     */
    private function generateSignature($params) {
        // Sort parameters
        ksort($params);
        
        // Build string
        $stringToSign = $this->buildSignString($params);
        
        // Sign with RSA2
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . 
                      wordwrap($this->merchantPrivateKey, 64, "\n", true) . 
                      "\n-----END RSA PRIVATE KEY-----";
        
        openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        
        return base64_encode($signature);
    }
    
    /**
     * Verify RSA2 signature
     */
    private function verifySignature($data, $sign) {
        $publicKey = "-----BEGIN PUBLIC KEY-----\n" . 
                     wordwrap($this->alipayPublicKey, 64, "\n", true) . 
                     "\n-----END PUBLIC KEY-----";
        
        return openssl_verify($data, base64_decode($sign), $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }
    
    /**
     * Build sign string
     */
    private function buildSignString($params) {
        $pairs = [];
        foreach ($params as $key => $value) {
            if ($value !== '' && $value !== null) {
                $pairs[] = $key . '=' . $value;
            }
        }
        return implode('&', $pairs);
    }
    
    /**
     * Send API request
     */
    private function sendRequest($params) {
        if (empty($this->appId) || empty($this->merchantPrivateKey)) {
            throw new Exception('Missing required credentials: appId and merchantPrivateKey.');
        }
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->gatewayUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            throw new Exception('cURL Error: ' . $curlError);
        }
        
        if ($httpCode < 200 || $httpCode >= 300) {
            throw new Exception(sprintf('Alipay API HTTP Error (%d): %s', $httpCode, $response));
        }
        
        $decoded = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response from Alipay: ' . json_last_error_msg());
        }
        
        return $decoded;
    }
}
?>
