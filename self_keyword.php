<?php
class Mymath
{
	public static $pi =3.1415;
	public static  function areaofcircle($r)
	{
		return self::$pi*$r*$r; // self ar jonno method and data static rakhte hba
	}
}

echo"Area Of Circle: ".Mymath::areaofcircle(5);
?>