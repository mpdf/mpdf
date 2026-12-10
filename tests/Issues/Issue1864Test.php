<?php

namespace Issues;

class Issue1864Test extends \Mpdf\BaseMpdfTest
{

	public function testBorderColorFunctionWithSpaces()
	{
		$this->mpdf->WriteHTML('<table><tr><td style="border-width: 1px; border-color: hsl(0, 0%, 0%); border-style: groove">Testing</td></tr></table>');

		$this->assertStringStartsWith('%PDF-', $this->mpdf->OutputBinaryData());
	}

}
