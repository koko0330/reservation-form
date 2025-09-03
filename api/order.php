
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

$note = '';
$note_delimiter = ', ';

$note = $note . 'Origin address type: ' .  $_POST["transport"]["origin"]["addressType"] . $note_delimiter;
$note = $note . 'Origin business: ' .  $_POST["transport"]["origin"]["businessType"] . $note_delimiter;

$note = $note . 'VIN #: ' .  $_POST["transport"]["vehicles"]["vin"] . $note_delimiter;
$note = $note . 'Your Buyer #: ' .  $_POST["transport"]["vehicles"]["buyer"] . $note_delimiter;
$note = $note . 'Your Lot #: ' .  $_POST["transport"]["vehicles"]["lot"] . $note_delimiter;
$note = $note . 'Your Origin Booking #: ' .  $_POST["transport"]["vehicles"]["originBooking"] . $note_delimiter;


$note = $note . 'Destination address type: ' .  $_POST["transport"]["destination"]["addressType"] . $note_delimiter;
$note = $note . 'Is going to U.S. port: ' .  $_POST["transport"]["destination"]["isUsPort"] . $note_delimiter;
$note = $note . 'Your Destination Booking #: ' .  $_POST["transport"]["vehicles"]["destinationBooking"] . $note_delimiter;

$note = $note . 'Name on card: ' .  $_POST["billing"]["fullName"] . $note_delimiter;

try {
    $data = array(
        "ABD_Id" => $_POST["ABD_Id"],

        "Shipper" => array(
            "First_Name" => $_POST["shipper"]["firstName"],
            "Last_Name" => $_POST["shipper"]["lastName"],
            "Company_Name" => $_POST["shipper"]["companyName"],
            "Email" => $_POST["shipper"]["email"],
            "Phone_1" => $_POST["shipper"]["phone"],
            "Phone_2" => "",
            "Phone_Mobile" => "",
            "Phone_Fax" => "",
            "Address_1" =>  $_POST["shipper"]["address"],
            "Address_2" => "",
            "Address_City" => $_POST["shipper"]["city"],
            "Address_State" => $_POST["shipper"]["state"],
            "Address_Zipcode" => $_POST["shipper"]["zip"],
            "Note" => $note
        ),

        "Transport" => array(
            "Carrier" => $_POST["transport"]["carrier"],
            "Price" => $_POST["transport"]["price"],
            "Deposit" => $_POST["transport"]["deposit"],
            "Adjustment_ID" => $_POST["transport"]["adjustmentId"],

            "Origin" => array(
                "Contact_Name" => $_POST["transport"]["origin"]["firstName"] . ' ' . $_POST["transport"]["origin"]["lastName"],
                "Company_Name" => $_POST["transport"]["origin"]["companyName"],
                "Address_1" => $_POST["transport"]["origin"]["address"],
                "Address_2" => "",
                "Phone_1" => $_POST["transport"]["origin"]["phone"],
                "Phone_2" => "",
                "Phone_Mobile" => "",
                "Contact_Email" => "",
                "City" => $_POST["transport"]["origin"]["city"],
                "State" => $_POST["transport"]["origin"]["state"],
                "Zipcode" => $_POST["transport"]["origin"]["zip"]
            ),

            "Destination" => array(
                "Contact_Name" => $_POST["transport"]["destination"]["firstName"] . ' ' . $_POST["transport"]["destination"]["lastName"],
                "Company_Name" => $_POST["transport"]["destination"]["companyName"],
                "Address_1" => $_POST["transport"]["destination"]["address"],
                "Address_2" => "",
                "Phone_1" => $_POST["transport"]["destination"]["phone"],
                "Phone_2" => "",
                "Phone_Mobile" => "",
                "Contact_Email" => "",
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

    echo Api::Instance($env)->call('order', $data);
} catch (\Exception $exception) {
    echo json_encode([
        'error' => $exception->getMessage(),
        'data' => json_encode($_POST)
    ]);
}
