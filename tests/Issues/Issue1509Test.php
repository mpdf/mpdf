<?php

namespace Issues;

class Issue1509Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider borderProvider
	 */
	public function testBorderWithoutUsableColor($html)
	{
		$this->mpdf->WriteHTML($html);

		$this->assertStringStartsWith('%PDF-', $this->mpdf->OutputBinaryData());
	}

	public static function borderProvider()
	{
		return [
			['<div style="border: 1px solid transparent">Text</div>'],
			['<p style="border-bottom: 1pt solid windowtext;">Text</p>'],
		];
	}

}
