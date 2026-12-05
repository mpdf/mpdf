<?php

namespace Issues;

class Issue2262Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testCompactArcFlagsMatchSeparatedForm()
	{
		$compact = 'M5 5 a10 10 0 0110 5 10 10 0 0110 5 10 10 0 0110 5';
		$spaced = 'M5 5 a10 10 0 0 1 10 5 10 10 0 0 1 10 5 10 10 0 0 1 10 5';

		$this->assertSame($this->svgPathOperators($spaced), $this->svgPathOperators($compact));
	}

	public function testSvgSpecificationCompactArcExample()
	{
		// SVG: "a25,25 -30 0,1 50,-25" is equivalent to "a25 25 -30 0150-25"
		$compact = 'M0 0 a25 25 -30 0150-25';
		$spaced = 'M0 0 a25 25 -30 0 1 50 -25';

		$this->assertSame($this->svgPathOperators($spaced), $this->svgPathOperators($compact));
	}

	public function testSeparatedArcArgumentsStillParse()
	{
		$plain = 'M0 0 a10 10 0 0 1 10 5';

		$this->assertSame($this->svgPathOperators($plain), $this->svgPathOperators('M0 0 a10,10,0,0,1,10,5'));
		$this->assertSame($this->svgPathOperators($plain), $this->svgPathOperators('M0 0 a1e1 1e1 0 0 1 10 5'));
		$this->assertSame($this->svgPathOperators('M0 0 a10 10 0 0 1 10.5 .5'), $this->svgPathOperators('M0 0 a10 10 0 0 1 10.5.5'));
		$this->assertSame($this->svgPathOperators('M0 0 A10 10 0 0 1 10 5'), $this->svgPathOperators('M0 0 A10 10 0 0110 5'));
	}

	public function testIncompleteArcArgumentsAreOmitted()
	{
		$moveto = 'M0 0';
		$complete = 'M0 0 a10 10 0 0 1 10 5';

		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 a10 10'));
		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 a10 10 0 0 1'));
		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 A10 10 0'));
		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 a0 10'));
		$this->assertSame($this->svgPathOperators($complete), $this->svgPathOperators('M0 0 a10 10 0 0 1 10 5 10 10 0'));
		$this->assertSame($this->svgPathOperators($complete), $this->svgPathOperators('M0 0 a10 10 0 0 1 10 5 8 9 0 0 1'));
		$this->assertSame($this->svgPathOperators($complete), $this->svgPathOperators('M0 0 a10 10 0 0 1 10 5 a0 10'));
	}

	public function testInvalidArcFlagDropsOnlyThatSegment()
	{
		$moveto = 'M0 0';
		$complete = 'M0 0 a10 10 0 0 1 10 5';

		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 a10 10 0 2 1 10 5'));
		$this->assertSame($this->svgPathOperators($moveto), $this->svgPathOperators('M0 0 a10 10 0 0.0 1 10 5'));
		$this->assertSame($this->svgPathOperators($complete), $this->svgPathOperators('M0 0 a10 10 0 0 1 10 5 10 10 0 2 1 30 5'));
		$this->assertSame($this->svgPathOperators($complete), $this->svgPathOperators('M0 0 a10 10 0 0110 5 12 8 0 5 0 4 4'));
	}

	private function svgPathOperators($d)
	{
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><path d="' . $d . '"/></svg>';

		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML('<img src="data:image/svg+xml;base64,' . base64_encode($svg) . '">');
		$pdf = $mpdf->OutputBinaryData();

		$this->assertStringStartsWith('%PDF-', $pdf);

		if (!preg_match('/\n( q .*?)\nendstream/s', $pdf, $matches)) {
			$this->fail('SVG path operators were not written for: ' . $d);
		}

		return $matches[1];
	}

}
