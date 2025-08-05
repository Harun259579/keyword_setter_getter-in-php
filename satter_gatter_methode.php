 <?php
class Myclass
{
	//protected data only inheritance ar somoy main class Sara o child class use krte para.
	//public sovai use krte pare
	 //private data only own classs
	public $name; 

	private $pin;

	public function showinfo() //getter method data dakanor jonno
	{
		echo " Pincode is ".$this->pin."Name is ".$this->name;

	}
	public function setpin($mypin) //setter methode....private data acccess korar jonno 
	{
		$this->pin = $mypin;
	}

}
$a= new Myclass();
$a->name="Abrar";
$a->setpin(1001); //akhan theke pin jabe setpin function than pin set hoba 
$a->showinfo();
echo"<br>";
?>




<?php
class Bankaccount
{
	public $accountnumber;
	public $balence;


	public function deposit($accountnumber,$amount) //setter method
	{
		echo "Acoount Number is $accountnumber"."<br>";


		if($amount>0)
		{
			echo "Deposit $amount Total Amount is ".$this->balence+=$amount;
			echo"<br>";
		}

	}
	public function withdrow($amount) //getter mathod
	{
		if($amount<=$this->balence)
		{
			echo "Withdrow AMount is ".$amount."<br>";
			echo"Current Availeable Balence is ".$this->balence-=$amount ;
			return true;
		}
		return false;

	}
}


$a = new Bankaccount();
//$a->accountnumber = 1010;
echo "Current Balence is ".$a->balence = 10000;
echo "<br>";
$a->deposit(1010,5000);
$a->withdrow(10000);

?>

