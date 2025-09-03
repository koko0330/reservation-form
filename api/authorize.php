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



    require 'vendor/autoload.php';

    use net\authorize\api\contract\v1 as AnetAPI;
    use net\authorize\api\controller as AnetController;

    define("AUTHORIZENET_LOG_FILE", "phplog");



    // // SANDBOX
    // $CONFIG = [
    //     'payment_id' => '2q6G9pq5J5',
    //     'payment_key' => '53f2S6M7X2Qk58aq',
    // ];

    // PROD
    $CONFIG = [
        'payment_id' => '9p5b5HGpEuMY',
        'payment_key' => '8k884A4Gnvh5hV4c',
    ];

    /* Create a merchantAuthenticationType object with authentication details
       retrieved from the constants file */
    $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
    $merchantAuthentication->setName($CONFIG['payment_id']);
    $merchantAuthentication->setTransactionKey($CONFIG['payment_key']);

    // Set the transaction's refId
    $refId = 'ABD_Id_' . $_POST['ABD_Id'];

    // Create a Customer Profile Request
    //  1. (Optionally) create a Payment Profile
    //  2. (Optionally) create a Shipping Profile
    //  3. Create a Customer Profile (or specify an existing profile)
    //  4. Submit a CreateCustomerProfile Request
    //  5. Validate Profile ID returned

    // Set credit card information for payment profile
    $creditCard = new AnetAPI\CreditCardType();
    $creditCard->setCardNumber($_POST["billing"]["cardNumber"]);
    $creditCard->setExpirationDate(
        (strlen($_POST["billing"]["expirationYear"]) === 2 ? '20' : '') . $_POST["billing"]["expirationYear"] .
        '-' .
        (strlen($_POST["billing"]["expirationMonth"]) === 1 ? '0' : '') . $_POST["billing"]["expirationMonth"]
    );
    $creditCard->setCardCode($_POST["billing"]["cvv"]);
    $paymentCreditCard = new AnetAPI\PaymentType();
    $paymentCreditCard->setCreditCard($creditCard);

    // Create the Bill To info for new payment type
    $billTo = new AnetAPI\CustomerAddressType(); //#### shipper or billing information
    $billTo->setFirstName($_POST["billing"]["firstName"]);
    $billTo->setLastName($_POST["billing"]["lastName"]);
    $billTo->setCompany($_POST["shipper"]["companyName"]);
    $billTo->setAddress($_POST["billing"]["address"]);
    $billTo->setCity($_POST["billing"]["city"]);
    $billTo->setState($_POST["billing"]["state"]);
    $billTo->setZip($_POST["billing"]["zip"]);
    $billTo->setCountry("USA");
    $billTo->setPhoneNumber($_POST["shipper"]["phone"]);
    // $billTo->setfaxNumber("999-999-9999");

    // Create a customer shipping address
    $customerShippingAddress = new AnetAPI\CustomerAddressType();
    $customerShippingAddress->setFirstName($_POST["transport"]["destination"]["firstName"]);
    $customerShippingAddress->setLastName($_POST["transport"]["destination"]["lastName"]);
    $customerShippingAddress->setCompany($_POST["transport"]["destination"]["companyName"]);
    $customerShippingAddress->setAddress($_POST["transport"]["destination"]["address"]);
    $customerShippingAddress->setCity($_POST["transport"]["destination"]["city"]);
    $customerShippingAddress->setState($_POST["transport"]["destination"]["state"]);
    $customerShippingAddress->setZip($_POST["transport"]["destination"]["zip"]);
    $customerShippingAddress->setCountry("USA");
    $customerShippingAddress->setPhoneNumber($_POST["transport"]["destination"]["phone"]);
    // $customerShippingAddress->setFaxNumber("999-999-9999");

    // Create an array of any shipping addresses
    $shippingProfiles[] = $customerShippingAddress;


    // Create a new CustomerPaymentProfile object
    $paymentProfile = new AnetAPI\CustomerPaymentProfileType();
    $paymentProfile->setCustomerType($_POST["shipper"]["addressType"]);
    $paymentProfile->setBillTo($billTo);
    $paymentProfile->setPayment($paymentCreditCard);
    $paymentProfiles[] = $paymentProfile;


    // Create a new CustomerProfileType and add the payment profile object
    $customerProfile = new AnetAPI\CustomerProfileType();
    // $customerProfile->setDescription("Customer 2 Test PHP");
    $customerProfile->setMerchantCustomerId("M_" . time());
    $customerProfile->setEmail($_POST["shipper"]["email"]);
    $customerProfile->setpaymentProfiles($paymentProfiles);
    $customerProfile->setShipToList($shippingProfiles);


    // Assemble the complete transaction request
    $request = new AnetAPI\CreateCustomerProfileRequest();
    $request->setMerchantAuthentication($merchantAuthentication);
    $request->setRefId($refId);
    $request->setProfile($customerProfile);

    // Create the controller and get the response
    $controller = new AnetController\CreateCustomerProfileController($request);
    // // Sandbox
    // $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);
    // PROD
    $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::PRODUCTION);

    if (($response != null) && ($response->getMessages()->getResultCode() == "Ok")) {
        $paymentProfiles = $response->getCustomerPaymentProfileIdList();
        $shippingProfiles = $response->getCustomerShippingAddressIdList();
        $customerId = $response->getCustomerProfileId();


        //
        // Validate Customer Payment Profile
        //
        $merchantAuthentication2 = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication2->setName($CONFIG['payment_id']);
        $merchantAuthentication2->setTransactionKey($CONFIG['payment_key']);

        $validationmode = "testMode";

        $request2 = new AnetAPI\ValidateCustomerPaymentProfileRequest();

        $request2->setMerchantAuthentication($merchantAuthentication);
        $request2->setCustomerProfileId($customerId);
        $request2->setCustomerPaymentProfileId($paymentProfiles[0]);
        $request2->setValidationMode($validationmode);


        $controller2 = new AnetController\ValidateCustomerPaymentProfileController($request2);
        // // Sandbox
        // $response2 = $controller2->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);
        // PROD
        $response2 = $controller2->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::PRODUCTION);

        if (($response2 != null) && ($response2->getMessages()->getResultCode() == "Ok") )
        {
            // $validationMessages2 = $response2->getMessages()->getMessage();
            // echo "Response : " . $validationMessages2[0]->getCode() . "  " .$validationMessages2[0]->getText() . "\n";
            // echo json_encode($response2);

            echo json_encode([
                "success" => true,
                "customerId" => $customerId,
                "paymentId" => $paymentProfiles[0],
                "addressId" => $shippingProfiles[0],
                "_create" => json_encode($response),
                "_validate" => json_encode($response2)
            ]);
        }
        else
        {
            $errorMessages2 = $response2->getMessages()->getMessage();
            echo json_encode([
                "error" => "Validate Customer Payment Profile: Invalid response",
                "response" => "Code: " . $errorMessages2[0]->getCode() . ", Message: " .$errorMessages2[0]->getText()
            ]);
        }
    } else {
        $errorMessages = $response->getMessages()->getMessage();

        echo json_encode([
            "success" => false,
            "message" => $errorMessages[0]->getCode() . "  " . $errorMessages[0]->getText(),
            "_anet" => $response
        ]);
    }
