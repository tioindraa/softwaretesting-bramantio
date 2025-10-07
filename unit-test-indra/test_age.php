<?php

// file: test_age.php

// ambil fungsi Validator.php

require_once "Validator.php";

//test case 1 : umur tidak huruf
try {
    $result = validateAge(-25);
    echo "PASS: Umur 25 diterima\n";
} catch(Exception $e) {
    echo "FAIL: Umur 25 tidak diterima. Error: " . $e->getMessage() . "\n";

}

//test case 3 : umur negatif
try {
    $result = validateName(2144);
    echo "FAIL: nama tidak boleh kosong\n";
} catch(Exception $e) {
    echo "PASS: nama ditolak: " . $e->getMessage() . "\n";

}