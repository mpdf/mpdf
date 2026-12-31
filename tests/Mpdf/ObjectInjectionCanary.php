<?php

namespace Mpdf;

class ObjectInjectionCanary
{

	public static $woken = false;

	public function __wakeup()
	{
		self::$woken = true;
	}

}
