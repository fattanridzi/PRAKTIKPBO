<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstanst2.php');
require_once('./Payment.php');

use Pbo\Marketplace\product;
use Pbo\Marketplace\Payment;

class Jasa {

    use product;

    public function payment(Payment $payment) {
       
        return $payment->pay();
    }

}