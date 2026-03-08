<?php

namespace App;

class MailjetClass
{
    /**
     * Create a new class instance.
     */
    protected $apiKey;
    protected $apiSecret;
    public function __construct(String $apiKey, String $apiSecret,String $baseEmail,String $baseName)
    {
        $this->apiKey = $apiKey;
        $this->apiSecret = $apiSecret;
    }
    
    public function from(){
        return $this;
    }

    public function to(){
        return $this;
    }


}
