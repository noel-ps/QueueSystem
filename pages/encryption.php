<?php

class Encryption
{
    private $method = "AES-256-CBC";
    private $key = "QUEUESYSYEM"; 

    public function encrypt($data)
    {
        $iv = random_bytes(openssl_cipher_iv_length($this->method));

        $encrypted = openssl_encrypt(
            $data,
            $this->method,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return base64_encode($iv . $encrypted);
    }

    public function decrypt($data)
    {
        $data = base64_decode($data);

        $ivLength = openssl_cipher_iv_length($this->method);

        $iv = substr($data, 0, $ivLength);

        $encrypted = substr($data, $ivLength);

        return openssl_decrypt(
            $encrypted,
            $this->method,
            $this->key,
            OPENSSL_RAW_DATA,
            $iv
        );
    }
}

?>