<?php

class CreditCard {
    public static function getCCType($cardNumber) {
        $cardNumber = preg_replace('/\D/', '', $cardNumber);

        $len = strlen($cardNumber);

        if ($len < 15 || $len > 16) {
            throw new Exception("Invalid credit card number. Length does not match");
        }

        switch($cardNumber) {
            case(preg_match ('/^4/', $cardNumber) >= 1):
                return 'VISA';

            case(preg_match ('/^5[1-5]/', $cardNumber) >= 1):
                return 'MASTERCARD';

            case(preg_match ('/^3[47]/', $cardNumber) >= 1):
                return 'AMEX';

            default:
                throw new Exception("Invalid credit card type.");

        }
    }

    public static function validateNumber($number) {
        // Remove non-digits from the number
        $number = preg_replace('/\D/', '', $number);

        // Get the string length and parity
        $number_length = strlen($number);
        $parity = $number_length % 2;

        // Split up the number into single digits and get the total
        $total = 0;
        for ($i = 0; $i < $number_length; $i++) {
            $digit = $number[$i];

            // Multiply alternate digits by two
            if ($i % 2 == $parity) {
                $digit *= 2;

                // If the sum is two digits, add them together
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            // Sum up the digits
            $total += $digit;
        }

        // If the total mod 10 equals 0, the number is valid
        return $total % 10 == 0;
    }

    public static function validateExpiry($cardData)
    {
        return DateTime::createFromFormat('d-m-Y', '01-' . $cardData['month'] . '-' . $cardData['year']) >= new DateTime();
    }
}
