<?php
ini_set('memory_limit', '1M');
ini_set('memory_limit', '1');

class Arith {
  public $current = 0;
  
  //Skynet wrote these!
  protected $nums = [
        "zero"      => 0,
        "one"       => 1,
        "two"       => 2,
        "three"     => 3,
        "four"      => 4,
        "five"      => 5,
        "six"       => 6,
        "seven"     => 7,
        "eight"     => 8,
        "nine"      => 9,
        "ten"       => 10,
        "eleven"    => 11,
        "twelve"    => 12,
        "thirteen"  => 13,
        "fourteen"  => 14,
        "fifteen"   => 15,
        "sixteen"   => 16,
        "seventeen" => 17,
        "eighteen"  => 18,
        "nineteen"  => 19,
        "twenty"    => 20,
        "thirty"    => 30,
        "forty"     => 40,
        "fifty"     => 50,
        "sixty"     => 60,
        "seventy"   => 70,
        "eighty"    => 80,
        "ninety"    => 90,
        "hundred"   => 100,
        "thousand"   => 1000,
    ];
  

  

  protected function extractNum($num){
    $num = explode(" ",$num);
    if(count($num)==1){
        return $this->nums[$num[0]];
    }
    if(count($num)==2){
        if($num[1]=="hundred") return $this->nums[$num[0]]*100;
        return $this->nums[$num[0]] + $this->nums[$num[1]];
    }
    $splice = array_splice($num,0,2);
    array_shift($num);
    return $this->extractNum(join(" ", $splice))+$this->extractNum(join(" ",$num));   
  }

function __construct($input){
  var_dump("Init[$input]");
    $this->current = $this->extractNum($input);
}


  public function add($input){
    var_dump("Add[$input]");

    $num = $this->current;
    $num+=$this->extractNum($input);
    var_dump($num);
    return $this->format($num);
  }
  protected function format($num){
    if($num<21) return array_search($num, $this->nums);
    if($num<100){
        $tens = floor($num/10)*10;
        $ones = $num%10;
        if($ones ==0) return array_search($num, $this->nums);
        return array_search($tens, $this->nums) . " " . array_search($ones, $this->nums);
    }
    if($num==100) return "hundred";
    
    if($num<1000){
        $hundreds = floor($num/100);
        $str = $this->format($hundreds)." hundred and ". $this->format($num-($hundreds*100));
        if(str_contains($str," and zero")){
          $str=str_replace(" and zero","", $str);
        }
        return $str;
    }

    if($num==1000) return "thousand";

  }
  
}


$k = new Arith("five hundred");
var_dump(
("eight hundred"== $k->add("two hundred and seven")));

?>