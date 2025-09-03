<?php
session_start();
require_once('./Api.php');
require_once('./ApiHelper.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
$_POST = json_decode(file_get_contents('php://input'), true);


try {
    $data = array(
        "order_id" => $_POST["orderId"],
        "gateway" => "AuthNet",
        "token" => array(
            "ProfileId" => $_POST["token"]["customerId"],
            "PaymentProfileId" => $_POST["token"]["paymentId"],
            "AddressId" => $_POST["token"]["addressId"],
            "last4" => $_POST["token"]["last4"],
            "cc_cvv" => $_POST["token"]["cvv"]
        )
    );

    echo Api::Instance($env)->call('update-order-payment', $data);
} catch (\Exception $exception) {
    echo json_encode([
        'error' => $exception->getMessage(),
        'data' => json_encode($_POST)
    ]);
}
