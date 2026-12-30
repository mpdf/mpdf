<?php

namespace Mpdf\Css;

use Mpdf\Mpdf;

class StylesheetPerformanceTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	/**
	 * @dataProvider dataProviderBlocks
	 */
	public function testManyStyleBlocksAreReadInLinearTime($block, $count)
	{
		$mpdf = new Mpdf();

		$start = microtime(true);
		$mpdf->WriteHTML(str_repeat($block, $count) . '<p>x</p>');

		$this->assertLessThan(3, microtime(true) - $start);
	}

	public function dataProviderBlocks()
	{
		return [
			['<style>/*c*/</style>', 40000],
			['<style>.unused{background:url(http://example.com/a.png)}</style>', 12000],
			['<style>.unused{background:url("http://example.com/a.png")}</style>', 12000],
		];
	}

}
