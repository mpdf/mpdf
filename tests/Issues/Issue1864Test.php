<?php

namespace Issues;

class Issue1864Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider borderStyleProvider
	 */
	public function testBorderColorFunctionWithSpaces($style)
	{
		$this->mpdf->WriteHTML('<table><tr><td style="border-width: 1px; border-color: hsl(0, 0%, 0%); border-style: ' . $style . '">Testing</td></tr></table>');

		$this->assertStringStartsWith('%PDF-', $this->mpdf->OutputBinaryData());
	}

	public function borderStyleProvider()
	{
		return [
			['solid'],
			['groove'],
			['ridge'],
			['inset'],
			['outset'],
		];
	}

	public function testBorderColorFunctionWithSpacesIsRendered()
	{
		$this->mpdf->SetCompression(false);
		$this->mpdf->WriteHTML('<div style="border-width: 1mm; border-style: solid; border-color: rgb(255, 0, 0)">Testing</div>');

		$this->assertStringContainsString('1.000 0.000 0.000 RG', $this->mpdf->OutputBinaryData());
	}

}
