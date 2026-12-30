<?php

namespace Issues;

class Issue2271Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testValidLinkDictionary()
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML('<a href="#target">Jump</a><pagebreak /><a name="target"></a>Target');
		$pdf = $mpdf->OutputBinaryData();

		$this->assertStringContainsString('/Border [0 0 0] /Dest [5 0 R /XYZ 0 796.536 null]>>', $pdf);
	}

}
