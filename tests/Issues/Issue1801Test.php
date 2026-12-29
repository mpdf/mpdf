<?php

namespace Issues;

class Issue1801Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testTallImageWithPageBreakAfterAvoidStaysOnTheFirstPage()
	{
		ob_start();
		imagepng(imagecreatetruecolor(5, 5));
		$source = 'data:image/png;base64,' . base64_encode(ob_get_clean());
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML('<div style="page-break-after:avoid"><img style="width:140mm" src="' . $source . '"></div>');
		$mpdf->OutputBinaryData();

		$this->assertSame(1, $mpdf->page);
	}

}
