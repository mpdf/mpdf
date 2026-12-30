<?php

namespace Mpdf;

class AttributeParsingTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testQuoteInsideAValueDoesNotStartAnAttribute()
	{
		$mpdf = new Mpdf();
		$mpdf->WriteHTML('<bookmark content="Real" title="x content=\'" lang="Injected\'" />Body');

		$this->assertSame('Real', $mpdf->BMoutlines[0]['t']);
	}

	public function testSingleQuotedValueKeepsDoubleQuotes()
	{
		$mpdf = new Mpdf();
		$mpdf->WriteHTML('<bookmark content=\'Say "hi"\' />Body');

		$this->assertSame('Say "hi"', $mpdf->BMoutlines[0]['t']);
	}

}
