<?php

namespace Issues;

class Issue1631Test extends \Mpdf\BaseMpdfTest
{

	public function testNormalTextAfterClippedTableUsesRegularFont()
	{
		$this->mpdf->WriteHTML(
			'<p><strong>Before</strong></p>'
			. '<table style="overflow: hidden"><tr><td>Inside</td></tr></table>'
			. '<p>After</p>'
		);
		$this->mpdf->Close();

		$this->assertMatchesRegularExpression(
			'/\nQ\n.*?\/F1 [\d.]+ Tf.*?\(After\)/s',
			$this->mpdf->pages[1]
		);
	}

}
