<?php
class Myclass
{


	public function givetask()
	{
		echo "Task to Employee"."<br>";

	}
	
}

//inheritance 
class Newclass extends Myclass
{
	public function performtask()
	{
		echo "Employeee done the assigned task"."<br>";
		parent::givetask();


	}

}

$obj2 =new Newclass();
$obj2->performtask();
echo"<br>";

?>

<?php
//reallife example parent keyword

class Category
{
	public $Categoryname;
	public function __construct($Categoryname)
	{
		$this->Categoryname=$Categoryname;

	}

	public function getCategory()
	{

		echo"Category ".$this->Categoryname;

	}
}


class Electronics extends Category
{
	public $brand;
	public $price;
	public function __construct($Categoryname,$brand,$price)
	{
		parent::__construct($Categoryname);
		$this->brand=$brand;
		$this->price=$price;
	}
	public function getproductdetails()
	{
		return $this->getCategory().", Brand ".$this->brand.", Price ".$this->price;
	}
}


class Cloths extends Category
{
	
	public $quality;
	public $size;
	public $price;
	public function __construct($Categoryname,$quality,$size,$price)
	{
		parent::__construct($Categoryname);
		$this->quality=$quality;
		$this->size=$size;
		$this->price=$price;

		
	}
	public function getproductdetails()
	{
		return $this->getCategory().", Quality ".$this->quality.", Size ".$this->size.", Price ".$this->price;
	}
}


$mobile = new Electronics("Electronics","Samsung",70000);
echo $mobile->getproductdetails();
echo"<br>";

$T_Shirt = new Cloths("Cloths","Best","Medium",1450);
echo $T_Shirt->getproductdetails();


?>