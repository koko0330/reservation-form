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
        "Shipper" => array(
            "First_Name" => "",
            "Last_Name" => "",
            "Company_Name" => "",
            "Email" => $_POST["shipper"]["email"],
            "Phone_1" => isset($_POST["shipper"]["phone"]) ? $_POST["shipper"]["phone"] : "",
            "Phone_2" => "",
            "Phone_Mobile" => "",
            "Phone_Fax" => "",
            "Address_1" => "",
            "Address_2" => "",
            "Address_City" => "",
            "Address_State" => "",
            "Address_Zipcode" => "",
            "Note" => ""
        ),
        "Transport" => array(
            "Carrier" => $_POST["transport"]["carrier"],
            "Origin" => array(
                "City" => $_POST["transport"]["origin"]["city"],
                "State" => $_POST["transport"]["origin"]["state"],
                "Zipcode" => $_POST["transport"]["origin"]["zip"]
            ),
            "Destination" => array(
                "City" => $_POST["transport"]["destination"]["city"],
                "State" => $_POST["transport"]["destination"]["state"],
                "Zipcode" => $_POST["transport"]["destination"]["zip"]
            ),
            "Vehicles" => array(
                array(
                    "v_year" => $_POST["transport"]["vehicles"]['year'],
                    "v_make" => $_POST["transport"]["vehicles"]['make'],
                    "v_model" => $_POST["transport"]["vehicles"]['model'],
                    "veh_op" => $_POST["transport"]["vehicles"]['op']
                )
            ),
            "Available_Date" => $_POST["transport"]['fad']['month'] . '-' . $_POST["transport"]['fad']['day'] . '-' . $_POST["transport"]['fad']['year']
        )
    );

    echo Api::Instance($env)->call('quote', $data);
} catch (\Exception $exception) {
    echo json_encode([
        'error' => $exception->getMessage(),
        'data' => json_encode($_POST)
    ]);
}
