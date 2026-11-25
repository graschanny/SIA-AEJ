<?php
// midtrans_config.php

define('MIDTRANS_SERVER_KEY', 'Mid-server-CWC34_aCyI12XD7PEVzFxlZ0');
define('MIDTRANS_CLIENT_KEY', 'Mid-client-FCBZjow763lGLUKE');
define('MIDTRANS_MERCHANT_ID', 'M302527539');

// Manual override: Kunci Sandbox pengguna ini ternyata tidak memiliki awalan SB-
define('MIDTRANS_IS_PRODUCTION', false);

// URL untuk Snap API dan Script JS
if (MIDTRANS_IS_PRODUCTION) {
    define('MIDTRANS_SNAP_URL', 'https://app.midtrans.com/snap/v1/transactions');
    define('MIDTRANS_SNAP_JS', 'https://app.midtrans.com/snap/snap.js');
} else {
    define('MIDTRANS_SNAP_URL', 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    define('MIDTRANS_SNAP_JS', 'https://app.sandbox.midtrans.com/snap/snap.js');
}

/**
 * Helper to get Snap Token using cURL
 */
function getMidtransSnapToken($transaction_details, $item_details, $customer_details = []) {
    $payload = [
        'transaction_details' => $transaction_details,
        'item_details'        => $item_details,
    ];
    
    if (!empty($customer_details)) {
        $payload['customer_details'] = $customer_details;
    }
    
    $ch = curl_init();
    
    $headers = [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Basic ' . base64_encode(MIDTRANS_SERVER_KEY . ':')
    ];
    
    curl_setopt($ch, CURLOPT_URL, MIDTRANS_SNAP_URL);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);
    
    if ($httpCode == 201) {
        $result = json_decode($response, true);
        return ['status' => true, 'token' => $result['token']];
    } else {
        $msg = "Error HTTP $httpCode";
        if (!empty($response)) {
            $jsonResp = json_decode($response, true);
            if (isset($jsonResp['error_messages']) && is_array($jsonResp['error_messages'])) {
                $msg = implode(', ', $jsonResp['error_messages']);
            } else {
                $msg = $response;
            }
        } else if (!empty($curlErr)) {
            $msg = $curlErr;
        }
        return ['status' => false, 'error' => $msg];
    }
}
?>
