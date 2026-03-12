<?php

namespace App;

use Illuminate\Support\Facades\Http;

class MailjetClass
{
    /**
     * Create a new class instance.
     */
    protected $apiKey;
    protected $apiSecret;
    protected $baseEmail;
    protected $baseName;
    protected $body = [];
    protected $baseUrl = 'https://api.mailjet.com/v3.1/send';
    public function __construct(String $apiKey, String $apiSecret,String $baseEmail,String $baseName)
    {
        $this->apiKey = $apiKey;
        $this->apiSecret = $apiSecret;
        $this->baseEmail = $baseEmail;
        $this->baseName = $baseName;
    }
    
    public function from(){
        $this->body['From']= [
            'Email'=>$this->baseEmail,
            'Name'=>$this->baseName
        ];
        return $this;
    }

    public function to($recepetors){
        $this->body['To'][]=$recepetors;
        return $this;
    }
    public function subject(String $topic){
        $this->body['Subject']=$topic;
        return $this;
    }

    public function htmlContent(String $content){
        $this->body['HTMLPart']=$content;
        return $this;
    }

    public function send(){
        return Http::retry(3, 300)->withBasicAuth($this->apiKey,$this->apiSecret)->post($this->baseUrl,[
            'Messages'=>[$this->body]
        ]);
    }

}
