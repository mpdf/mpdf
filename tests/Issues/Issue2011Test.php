<?php

namespace Issues;

class Issue2011Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider nestedTableHtmlProvider
	 */
	public function testNestedTableInTfoot($html)
	{
		$this->mpdf->WriteHTML($html);

		$this->assertStringStartsWith('%PDF-', $this->mpdf->OutputBinaryData());
	}

	public function nestedTableHtmlProvider()
	{
		return [
			['<table><tfoot><tr><td><table><tr><td></td></tr></table></td></tr></tfoot></table>'],
			[
				'<table><thead><tr><td><table><tr><td>head</td></tr></table></td></tr></thead>'
				. '<tfoot><tr><td><table><tr><td>foot</td></tr></table></td></tr></tfoot>'
				. '<tbody><tr><td>body</td></tr><tr><td><table><tr><td>body</td></tr></table></td></tr></tbody></table>'
			],
		];
	}

}
