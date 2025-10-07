<?php

// File : Validator.php

 function validateAge($age) {
    // harus angka
    if (!is_numeric($age)) {
        throw new InvalidArgumentException("Umur harus angka");
    }
    // tidak boleh negatif
    if($age < 0) {
        throw new InvalidArgumentException("Umur tidak boleh negatif");
    }
    return true;
 }

  function ValidateName($Name) {
    // harus huruf
    if (!is_string($Name)) {
        throw new InvalidArgumentException("Nama harus huruf");
    }
    // huruf tidak boleh negatif
    if (!empty($umur)) {
        throw new InvalidArgumentException("nama tidak boleh kosong");
    }
    return true;
 }