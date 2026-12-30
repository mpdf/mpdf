<?php

namespace Issues;

class Issue2296Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testTrailingWhitespaceInBorderedSpan()
	{
		$mpdf = new \Mpdf\Mpdf(['mode' => 'c']);
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML('<p>Text<span style="border: 0"> </span></p><p><span style="border: 0">0</span></p>');
		$pdf = $mpdf->OutputBinaryData();
		$mpdf->cleanup();

		$this->assertStringContainsString('(Text) Tj', $pdf);
		$this->assertStringContainsString('(0) Tj', $pdf);
	}

}
