<?php

namespace Issues;

class Issue2254Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testZeroIsRenderedOnTheSameBaselineAsOtherText()
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);

		$mpdf->WriteHTML('<table style="font-family: freeserif; font-size: 40pt;"><tr><td>0</td><td>00</td><td>1</td></tr></table>');

		preg_match_all('/BT [\d.]+ ([\d.]+) Td/', $mpdf->OutputBinaryData(), $matches);

		$this->assertCount(3, $matches[1]);
		$this->assertCount(1, array_unique($matches[1]));
	}

}
