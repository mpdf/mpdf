<?php

namespace Issues;

class Issue2159Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testTableOfContentsDoesNotCoverLastPageBackground()
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->WriteHTML('<body style="background-color: gray"><tocpagebreak>'
			. '<tocentry content="Section"><div style="background-color: red">Section</div></body>');
		$mpdf->OutputBinaryData();

		$page = end($mpdf->pages);
		$this->assertSame(1, substr_count($page, '1.000 0.000 0.000 rg'));
		$this->assertSame(1, substr_count($page, '0.502 0.502 0.502 rg'));
	}

}
