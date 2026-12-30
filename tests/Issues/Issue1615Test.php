<?php

namespace Issues;

class Issue1615Test extends \Mpdf\BaseMpdfTest
{

	public function testTableWithNegativeBottomMarginAtTheBottomOfThePage()
	{
		$this->mpdf->AddPage();
		$this->mpdf->SetY($this->mpdf->h - $this->mpdf->bMargin);

		$this->mpdf->WriteHTML('<table style="margin-bottom: -0.5em"><tr><td>Text</td></tr></table>');

		$this->assertSame(2, $this->mpdf->page);
	}

}
