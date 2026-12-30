<?php

namespace Mpdf;

use Mpdf\Fonts\FontCache;

class OtlTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testTrimLeftReindexesGlyphsAndPositions()
	{
		$otl = new Otl($this->createMock(Mpdf::class), $this->createMock(FontCache::class));
		$data = [
			'group' => 'SSCS',
			'char_data' => [['uni' => 32], ['uni' => 12288], ['uni' => 65], ['uni' => 32]],
			'GPOSinfo' => [0 => ['XPlacement' => 1], 2 => ['XPlacement' => 2]],
		];

		$otl->trimOTLdata($data, true, false);

		$this->assertSame('CS', $data['group']);
		$this->assertSame([['uni' => 65], ['uni' => 32]], $data['char_data']);
		$this->assertSame([0 => ['XPlacement' => 2]], $data['GPOSinfo']);
	}

}
