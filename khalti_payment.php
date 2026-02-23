<?php
session_start();
require_once "../includes/db.php";
require_once "../config/khalti.php";

/**
 * Khalti ePayment Handler (pidx based)
 * Uses NEW Khalti API (epayment)
 */
class KhaltiPayment
{
    private string $secret_key;
    private string $initiate_url;
    private string $verify_url;

    public function __construct()
    {
        global $KHALTI_SECRET_KEY;
        $this->secret_key   = $KHALTI_SECRET_KEY;
        $this->initiate_url = KHALTI_INITIATE_URL;
        $this->verify_url   = KHALTI_VERIFY_URL;
    }

    /**
     * Initiate payment
     */
    public function initiate(int $order_id, float $amount_npr, array $customer): array
    {
        $payload = [
            "return_url"         => SUCCESS_URL,
            "website_url"        => WEBSITE_URL,
            "amount"             => (int) round($amount_npr * 100), // NPR → paisa
            "purchase_order_id"  => (string) $order_id,
            "purchase_order_name"=> "Art Purchase - Order #{$order_id}",
            "customer_info"      => $customer
        ];

        return $this->request($this->initiate_url, $payload);
    }

    /**
     * Verify payment
     */
    public function verify(string $pidx): array
    {
        return $this->request($this->verify_url, [
            "pidx" => $pidx
        ]);
    }

    /**
     * CURL request handler
     */
    private function request(string $url, array $payload): array
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                "Authorization: Key {$this->secret_key}",
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload)
        ]);

        $response   = curl_exec($ch);
        $http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);

        curl_close($ch);

        return [
            "http_code" => $http_code,
            "success"   => $http_code === 200,
            "data"      => json_decode($response, true),
            "raw"       => $response,
            "error"     => $curl_error ?: null
        ];
    }
}

/* ===================== REQUEST HANDLER ===================== */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {

    header("Content-Type: application/json");

    $khalti = new KhaltiPayment();

    /**
     * INITIATE PAYMENT
     */
    if ($_POST["action"] === "initiate") {

        $order_id = (int) ($_POST["order_id"] ?? 0);
        $amount   = (float) ($_POST["amount"] ?? 0);

        if ($order_id <= 0 || $amount <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "Invalid order or amount"
            ]);
            exit;
        }

        $customer = [
            "name"  => trim($_POST["customer_name"] ?? ""),
            "email" => trim($_POST["customer_email"] ?? ""),
            "phone" => trim($_POST["customer_phone"] ?? "")
        ];

        $response = $khalti->initiate($order_id, $amount, $customer);

        echo json_encode($response);
        exit;
    }

    /**
     * VERIFY PAYMENT
     */
    if ($_POST["action"] === "verify") {

        $pidx = trim($_POST["pidx"] ?? "");

        if ($pidx === "") {
            echo json_encode([
                "success" => false,
                "message" => "Missing pidx"
            ]);
            exit;
        }

        $response = $khalti->verify($pidx);

        echo json_encode($response);
        exit;
    }
}
