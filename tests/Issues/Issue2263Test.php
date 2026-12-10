<?php

namespace Issues;

class Issue2263Test extends \Mpdf\BaseMpdfTest
{

	private function getImage($height)
	{
		return '<img src="' . __DIR__ . '/../data/img/bayeux2.jpg" style="width: 80mm; height: ' . $height . 'mm" />';
	}

	public function testClosingColumnsEndingWithImageKeepsCursorOnPage()
	{
		$text = str_repeat('The quick brown fox jumps over the lazy dog. ', 60);

		$this->mpdf->WriteHTML('<columns column-count="2" column-gap="7" /><p>' . $text . '</p>' . $this->getImage(120) . '<columns column-count="1" />');

		$this->assertSame(1, $this->mpdf->page);
		$this->assertLessThan($this->mpdf->PageBreakTrigger, $this->mpdf->y);

		$this->mpdf->WriteHTML('<h1>Next heading</h1>');

		$this->assertSame(1, $this->mpdf->page);
	}

	public function testOpeningColumnsAfterImageAdvancesByOneLine()
	{
		$this->mpdf->WriteHTML('<p>Text</p>' . $this->getImage(60));

		$y = $this->mpdf->y;

		$this->mpdf->WriteHTML('<columns column-count="2" />');

		$this->assertLessThan($y + 10, $this->mpdf->y);
	}

}
