<?php

namespace Issues;

class Issue1822Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testDivBetweenTableRowAndCellDoesNotAccessUndefinedCell()
	{
		$undefinedKey = false;

		set_error_handler(function ($errno, $errstr) use (&$undefinedKey) {
			if (strpos($errstr, 'Undefined array key') !== false
				|| strpos($errstr, 'Undefined offset') !== false
				|| strpos($errstr, 'Undefined index') !== false
			) {
				$undefinedKey = true;
			}

			return true;
		});

		try {
			$mpdf = new \Mpdf\Mpdf();
			$mpdf->WriteHTML(
				'<table border="1"><tr><div><td>A</td></div></tr></table>'
			);
			$mpdf->Output('', 'S');
		} finally {
			restore_error_handler();
		}

		$this->assertFalse($undefinedKey);
	}
}
