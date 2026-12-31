<?php

namespace Mpdf\Tag;

use Mpdf\Mpdf;
use Mpdf\TestLogger;

class TableSpanLimitTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private function render($html)
	{
		$mpdf = new Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		return $mpdf->Output('', 'S');
	}

	/**
	 * @dataProvider dataProviderSpans
	 */
	public function testTableSpansAreLimited($attributes)
	{
		$this->assertStringStartsWith('%PDF', $this->render('<table><tr><td ' . $attributes . '>x</td></tr></table>'));
	}

	public function dataProviderSpans()
	{
		return [
			['colspan="50000000"'],
			['rowspan="50000000"'],
			['colspan="8000" rowspan="8000"'],
		];
	}

}
