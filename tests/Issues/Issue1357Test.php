<?php

namespace Issues;

class Issue1357Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider borderProvider
	 */
	public function testTable3DBorderWithInvalidOrTransparentColor($html, $packTableData)
	{
		$this->mpdf->packTableData = $packTableData;
		$this->mpdf->WriteHTML($html);

		$this->assertStringStartsWith('%PDF-', $this->mpdf->OutputBinaryData());
	}

	public function testCollapsedAndPackedTableBorderFallsBackToBlackDrawColor()
	{
		$this->mpdf->SetCompression(false);
		$this->mpdf->packTableData = true;
		$this->mpdf->WriteHTML(
			'<table style="border-collapse: collapse;">'
			. '<tr><td style="border-left: 2pt inset WRONG_COLOR;">A</td></tr>'
			. '</table>'
		);

		$pdf = $this->mpdf->OutputBinaryData();

		$this->assertStringStartsWith('%PDF-', $pdf);
		$this->assertStringContainsString('0.000 G', $pdf);
		$this->assertStringContainsString('0.125 G', $pdf);
	}

	public function testUnpackCellBorderPreservesEmptyAndValidColors()
	{
		$this->mpdf->packTableData = true;

		$cell = [
			'border' => 15,
			'border_details' => [
				'R' => ['s' => 1, 'w' => 1, 'c' => '', 'style' => 'inset', 'dom' => 0],
				'L' => ['s' => 1, 'w' => 1, 'c' => false, 'style' => 'outset', 'dom' => 0],
				'T' => ['s' => 1, 'w' => 1, 'c' => "1\x00\x00\x00\x00\x00", 'style' => 'groove', 'dom' => 0],
				'B' => ['s' => 1, 'w' => 1, 'c' => "3\xff\x00\x00\x00\x00", 'style' => 'ridge', 'dom' => 0],
				'mbw' => ['BL' => 0, 'BR' => 0, 'RT' => 0, 'RB' => 0, 'TL' => 0, 'TR' => 0, 'LT' => 0, 'LB' => 0],
				'cellposdom' => 0,
			],
		];

		$packed = $this->mpdf->_packCellBorder($cell);
		$unpacked = $this->mpdf->_unpackCellBorder($packed);

		$this->assertSame('', $unpacked['border_details']['R']['c']);
		$this->assertSame('', $unpacked['border_details']['L']['c']);
		$this->assertSame("1\x00\x00\x00\x00\x00", $unpacked['border_details']['T']['c']);
		$this->assertSame("3\xff\x00\x00\x00\x00", $unpacked['border_details']['B']['c']);
	}

	public static function borderProvider()
	{
		return [
			['<table><tbody><tr><td style="border-left: 1.0pt inset WRONG_COLOR;"><br></td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border-left: 1.0pt inset WRONG_COLOR;"><br></td></tr></tbody></table>', true],
			['<table><tbody><tr><td style="border-left: inset WRONG_COLOR;"><br></td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border-left: outset WRONG_COLOR;"><br></td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border-left: groove WRONG_COLOR;"><br></td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border-left: ridge WRONG_COLOR;"><br></td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border: 1pt inset transparent;">Text</td></tr></tbody></table>', false],
			['<table><tbody><tr><td style="border: 1pt groove windowtext;">Text</td></tr></tbody></table>', false],
			['<table style="border-collapse: collapse;"><tbody><tr><td style="border: 2pt inset WRONG_COLOR;">Text</td></tr></tbody></table>', false],
			['<table style="border-collapse: collapse;"><tbody><tr><td style="border: 2pt outset transparent;">Text</td></tr></tbody></table>', true],
			['<table style="border-collapse: collapse;"><tbody><tr><td style="border: 2pt groove windowtext;">Text</td></tr></tbody></table>', false],
			['<table style="border-collapse: collapse;"><tbody><tr><td style="border: 2pt ridge WRONG_COLOR;">Text</td></tr></tbody></table>', true],
			['<table style="border: 2pt ridge WRONG_COLOR;"><tbody><tr><td>Text</td></tr></tbody></table>', false],
			['<table style="border-collapse: collapse; border: 2pt groove transparent;"><tbody><tr><td>Text</td></tr></tbody></table>', true],
		];
	}

}
